<?php
require_once 'config.php';

$isLoggedIn = isLoggedIn();
$userName = $_SESSION['user_name'] ?? '';
$isAdminUser = isAdmin();

// Обработка добавления отзыва (без alert, с защитой от дублей)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_testimonial'])) {
    // Защита от повторной отправки через токен
    if (!isset($_POST['form_token']) || $_POST['form_token'] !== ($_SESSION['form_token'] ?? '')) {
        $_SESSION['toast_message'] = 'Отзыв уже был отправлен';
        $_SESSION['toast_type'] = 'warning';
        header('Location: testimonials.php');
        exit();
    }
    
    unset($_SESSION['form_token']);
    
    $name = trim($_POST['name']);
    $text = trim($_POST['text']);
    $avatar = trim($_POST['avatar'] ?? '');
    $rating = (int)$_POST['rating'];
    $date = date('Y-m-d H:i:s');
    
    // Валидация
    if (empty($name) || empty($text) || $rating < 1 || $rating > 5) {
        $_SESSION['toast_message'] = 'Заполните все поля корректно';
        $_SESSION['toast_type'] = 'error';
        header('Location: testimonials.php');
        exit();
    }
    
    // Случайная аватарка если не указана
    if (empty($avatar)) {
        $gender = rand(0, 1) ? 'men' : 'women';
        $avatar = "https://randomuser.me/api/portraits/{$gender}/".rand(1, 99).".jpg";
    }
    
    $stmt = $conn->prepare("INSERT INTO testimonials (name, text, avatar, rating, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $name, $text, $avatar, $rating, $date);
    
    if ($stmt->execute()) {
        $_SESSION['toast_message'] = 'Отзыв успешно добавлен!';
        $_SESSION['toast_type'] = 'success';
    } else {
        $_SESSION['toast_message'] = 'Ошибка при добавлении отзыва';
        $_SESSION['toast_type'] = 'error';
    }
    $stmt->close();
    
    header('Location: testimonials.php');
    exit();
}

// Генерируем новый токен для формы
$_SESSION['form_token'] = bin2hex(random_bytes(32));

// Получаем все отзывы
$testimonials = [];
$result = $conn->query("SELECT * FROM testimonials ORDER BY date DESC");
if ($result) {
    $testimonials = $result->fetch_all(MYSQLI_ASSOC);
}

// Статистика
$avgRating = 0;
$totalReviews = 0;
$result = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM testimonials");
if ($result && $row = $result->fetch_assoc()) {
    $avgRating = round($row['avg_rating'], 1);
    $totalReviews = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы - SmartService</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            padding-top: 76px;
            background-color: #f0f2f5 !important;
        }
        .navbar {
            background-color: rgba(42, 92, 157, 0.95);
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .btn-orange {
            background-color: #FF6B00;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            transition: all 0.3s;
        }
        .btn-orange:hover {
            background-color: #e05d00;
            transform: translateY(-2px);
            color: white;
        }
        .btn-outline-orange {
            border: 2px solid #FF6B00;
            color: #FF6B00;
            background: transparent;
            border-radius: 30px;
            padding: 8px 25px;
            transition: all 0.3s;
        }
        .btn-outline-orange:hover {
            background-color: #FF6B00;
            color: white;
        }
        .page-hero {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            padding: 80px 0;
            margin-top: -30px;
        }
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            position: relative;
        }
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .quote-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 3rem;
            color: #f0f0f0;
            z-index: 0;
        }
        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #FF6B00;
        }
        .stars {
            color: #FFD700;
        }
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }
        .modal-header {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            border: none;
        }
        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }
        .rating-stars input {
            display: none;
        }
        .rating-stars label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
        }
        .rating-stars input:checked ~ label {
            color: #FFD700;
        }
        .rating-stars label:hover, .rating-stars label:hover ~ label {
            color: #FFD700;
        }
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
        footer h5 {
            color: #FF6B00;
        }
        footer a {
            color: white;
            text-decoration: none;
        }
        footer a:hover {
            color: #FF6B00;
        }

        /* Стили для toast-уведомления */
        .custom-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideInRight 0.3s ease-out;
        }
        .custom-toast-content {
            background: white;
            border-radius: 12px;
            padding: 16px 20px;
            min-width: 300px;
            max-width: 450px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: 1px solid #e0e0e0;
        }
        .custom-toast-icon i {
            font-size: 24px;
        }
        .custom-toast-message {
            flex: 1;
            font-size: 14px;
            color: #333;
            line-height: 1.4;
        }
        .custom-toast-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }
        .custom-toast-close:hover {
            background: #f0f0f0;
            color: #333;
        }
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        .custom-toast.hide {
            animation: slideOutRight 0.3s ease-out forwards;
        }
        @media (max-width: 576px) {
            .custom-toast {
                left: 20px;
                right: 20px;
            }
            .custom-toast-content {
                min-width: auto;
                width: 100%;
            }
        }
        * {
            cursor: default;
        }

        
        a, button, .btn, select, .nav-link, .navbar-brand, 
        input[type="submit"], input[type="button"], input[type="reset"],
        [role="button"], .slider-dot, .iq-option, .floating-iq-content,
        [data-bs-toggle="modal"], .modal .btn-close {
            cursor: pointer !important;
        }

        /* Поля ввода — палочка для текста (это правильно) */
        input:not([type="submit"]):not([type="button"]):not([type="reset"]), 
        textarea {
            cursor: text !important;
        }
        .service-card,
        .benefit-card,
        .testimonial-card,
        .contact-card,
        .stats-card,
        .direction-card,
        .table-card,
        .welcome-card,
        .iq-block,
        .card,
        .pricing-card,
        .price-table {
            background: white !important;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.30) !important;
            border: none !important;
        }


        .service-card:hover,
        .benefit-card:hover,
        .testimonial-card:hover,
        .contact-card:hover,
        .stats-card:hover,
        .table-card:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25) !important;
            transform: translateY(-5px);
        }


        .table-custom {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }


        form, .modal-content, .auth-card {
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

<!-- Показываем toast-уведомление если есть -->
<?php if (isset($_SESSION['toast_message'])): ?>
<div id="customToast" class="custom-toast">
    <div class="custom-toast-content" style="border-left: 4px solid <?= $_SESSION['toast_type'] == 'success' ? '#28a745' : ($_SESSION['toast_type'] == 'error' ? '#dc3545' : '#ffc107') ?>;">
        <div class="custom-toast-icon" style="color: <?= $_SESSION['toast_type'] == 'success' ? '#28a745' : ($_SESSION['toast_type'] == 'error' ? '#dc3545' : '#ffc107') ?>;">
            <i class="fas fa-<?= $_SESSION['toast_type'] == 'success' ? 'check-circle' : ($_SESSION['toast_type'] == 'error' ? 'exclamation-circle' : 'exclamation-triangle') ?>"></i>
        </div>
        <div class="custom-toast-message"><?= htmlspecialchars($_SESSION['toast_message']) ?></div>
        <button class="custom-toast-close" onclick="closeToast()">×</button>
    </div>
</div>
<script>
    function closeToast() {
        const toast = document.getElementById("customToast");
        toast.classList.add("hide");
        setTimeout(() => {
            if (toast && toast.remove) toast.remove();
        }, 300);
    }
    setTimeout(() => {
        const toast = document.getElementById("customToast");
        if (toast) {
            toast.classList.add("hide");
            setTimeout(() => {
                if (toast && toast.remove) toast.remove();
            }, 300);
        }
    }, 4000);
</script>
<?php 
    unset($_SESSION['toast_message']);
    unset($_SESSION['toast_type']);
endif; 
?>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-tools"></i> SmartService
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Главная</a></li>
            <li class="nav-item"><a class="nav-link" href="services.php">Услуги</a></li>
            <li class="nav-item"><a class="nav-link" href="testimonials.php">Отзывы</a></li>
            <li class="nav-item"><a class="nav-link" href="contacts.php">Контакты</a></li>
            <?php if ($isLoggedIn): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold bg-primary bg-opacity-25 rounded-3 px-3 mx-1" href="dashboard.php">
                        <i class="fas fa-user-circle me-1"></i><?= h($userName) ?>
                    </a>
                </li>
                <?php if ($isAdminUser): ?>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-white px-3 mx-2" href="admin.php">Админ</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="logout.php" style="color:#FF6B00 !important;">Выйти</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link btn-orange px-3" href="login.php">Войти</a></li>
            <?php endif; ?>
        </ul>
        </div>
    </div>
</nav>

<section class="page-hero">
    <div class="container text-center">
        <h1 class="display-4">Отзывы клиентов</h1>
        <p class="lead">Что говорят о нас люди, которым мы помогли</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-comments fa-3x mb-3" style="color: #FF6B00;"></i>
                    <h2 class="mb-0"><?= $totalReviews ?></h2>
                    <p class="text-muted">отзывов</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-star fa-3x mb-3" style="color: #FFD700;"></i>
                    <h2 class="mb-0"><?= $avgRating ?></h2>
                    <p class="text-muted">средний рейтинг</p>
                    <div class="stars"><?= str_repeat('★', round($avgRating)) . str_repeat('☆', 5 - round($avgRating)) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-calendar-alt fa-3x mb-3" style="color: #2A5C9D;"></i>
                    <h2 class="mb-0">2010</h2>
                    <p class="text-muted">год основания</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($testimonials as $review): ?>
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= h($review['avatar']) ?>" alt="avatar" class="testimonial-avatar me-3">
                        <div>
                            <h5 class="mb-0"><?= h($review['name']) ?></h5>
                            <div class="stars">
                                <?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?>
                            </div>
                            <small class="text-muted"><?= date('d.m.Y', strtotime($review['date'])) ?></small>
                        </div>
                    </div>
                    <p class="mb-0">"<?= h($review['text']) ?>"</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <button class="btn btn-orange btn-lg" data-bs-toggle="modal" data-bs-target="#testimonialModal">
                <i class="fas fa-pen me-2"></i>Оставить свой отзыв
            </button>
        </div>
    </div>
</section>

<!-- Модальное окно для отзыва -->
<div class="modal fade" id="testimonialModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-star me-2"></i> Оставить отзыв</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="form_token" value="<?= $_SESSION['form_token'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Ваше имя</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ссылка на аватар (необязательно)</label>
                        <input type="url" name="avatar" class="form-control" placeholder="https://example.com/avatar.jpg">
                        <small class="text-muted">Оставьте пустым — будет случайная аватарка</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Текст отзыва</label>
                        <textarea name="text" rows="4" class="form-control" required placeholder="Поделитесь впечатлениями о нашей работе..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Оценка</label>
                        <div class="rating-stars">
                            <input type="radio" id="star5" name="rating" value="5" checked><label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                        </div>
                    </div>
                    <button type="submit" name="submit_testimonial" class="btn btn-orange w-100">Отправить отзыв</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>Smart Service</h5>
                <p>Профессиональный ремонт компьютеров и ноутбуков с 2010 года</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Контакты</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i> г. Калининград, ул. Техническая, 15</p>
                <p><i class="fas fa-phone me-2"></i> +7 (495) 123-45-67</p>
                <p><i class="fas fa-envelope me-2"></i> info@smartservice.ru</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Режим работы</h5>
                <p>Пн-Пт: 10:00 - 18:30</p>
                <p>Сб: 10:00 - 16:00</p>
                <p>Вс: выходной</p>
            </div>
        </div>
        <div class="text-center pt-3 mt-3 border-top border-secondary">
            <p class="mb-0">© 2026 SmartService. Все права защищены.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>