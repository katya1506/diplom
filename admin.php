<?php
require_once 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('index.php');
}

// Обработка обновления статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = (int)$_POST['request_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE requests SET status = '$new_status' WHERE id = $request_id");
    redirect('admin.php');
}

// Удаление отзыва
if (isset($_GET['delete_testimonial'])) {
    $id = (int)$_GET['delete_testimonial'];
    $conn->query("DELETE FROM testimonials WHERE id = $id");
    redirect('admin.php');
}

// Получение заявок
$requests = [];
$result = $conn->query("SELECT * FROM requests ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

// Получение пользователей
$users = [];
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

// Получение отзывов
$testimonials = [];
$result = $conn->query("SELECT * FROM testimonials ORDER BY date DESC");
while ($row = $result->fetch_assoc()) {
    $testimonials[] = $row;
}

// Статистика
$totalRequests = $conn->query("SELECT COUNT(*) as cnt FROM requests")->fetch_assoc()['cnt'];
$totalUsers = $conn->query("SELECT COUNT(*) as cnt FROM users WHERE role = 'user'")->fetch_assoc()['cnt'];
$totalTestimonials = $conn->query("SELECT COUNT(*) as cnt FROM testimonials")->fetch_assoc()['cnt'];

function getStatusText($status) {
    $statuses = ['new' => 'Новая', 'processing' => 'В обработке', 'completed' => 'Выполнена', 'cancelled' => 'Отменена'];
    return $statuses[$status] ?? $status;
}

function getStatusClass($status) {
    $classes = ['new' => 'warning', 'processing' => 'info', 'completed' => 'success', 'cancelled' => 'danger'];
    return $classes[$status] ?? 'secondary';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - SmartService</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f7fa;
            padding-top: 76px;
        }
        .navbar {
            background-color: rgba(42, 92, 157, 0.95);
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #FF6B00;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .table-card-header {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
        }
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom th {
            background: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .btn-orange {
            background-color: #FF6B00;
            color: white;
            border-radius: 30px;
            padding: 5px 15px;
            transition: all 0.3s;
        }
        .btn-orange:hover {
            background-color: #e05d00;
            color: white;
        }
        .status-select {
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 30px 0 20px;
            margin-top: 50px;
        }
    
        * {
            cursor: default;
        }

        /* Возвращаем пальчик на кликабельные элементы */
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
                <li class="nav-item"><a class="nav-link" href="index.php">На главную</a></li>
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Личный кабинет</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php" style="color:#FF6B00 !important;">Выйти</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h1 class="mb-4" style="color: #2A5C9D;">Панель администратора</h1>
    
    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-clipboard-list fa-3x mb-3" style="color: #FF6B00;"></i>
                <div class="stats-number"><?= $totalRequests ?></div>
                <div class="text-muted">Заявок</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-users fa-3x mb-3" style="color: #2A5C9D;"></i>
                <div class="stats-number"><?= $totalUsers ?></div>
                <div class="text-muted">Пользователей</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-star fa-3x mb-3" style="color: #FFD700;"></i>
                <div class="stats-number"><?= $totalTestimonials ?></div>
                <div class="text-muted">Отзывов</div>
            </div>
        </div>
    </div>

    <!-- Заявки -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fas fa-tasks me-2"></i> Заявки
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>ID</th><th>Клиент</th><th>Телефон</th><th>Проблема</th><th>Статус</th><th>Дата</th><th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                    <tr>
                        <td>#<?= $req['id'] ?></td>
                        <td><?= h($req['name']) ?></td>
                        <td><?= h($req['phone']) ?></td>
                        <td><?= h($req['problem']) ?></td>
                        <td><span class="badge bg-<?= getStatusClass($req['status']) ?>"><?= getStatusText($req['status']) ?></span></td>
                        <td><?= date('d.m.Y H:i', strtotime($req['created_at'])) ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                <select name="status" class="status-select form-select form-select-sm w-auto">
                                    <option value="new" <?= $req['status'] == 'new' ? 'selected' : '' ?>>Новая</option>
                                    <option value="processing" <?= $req['status'] == 'processing' ? 'selected' : '' ?>>В обработке</option>
                                    <option value="completed" <?= $req['status'] == 'completed' ? 'selected' : '' ?>>Выполнена</option>
                                    <option value="cancelled" <?= $req['status'] == 'cancelled' ? 'selected' : '' ?>>Отменена</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-orange btn-sm">Обновить</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Пользователи -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fas fa-users me-2"></i> Пользователи
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr><th>ID</th><th>Email</th><th>ФИО</th><th>Роль</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>#<?= $user['id'] ?></td>
                        <td><?= h($user['email']) ?></td>
                        <td><?= h($user['full_name'] ?? '-') ?></td>
                        <td><span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'secondary' ?>"><?= $user['role'] == 'admin' ? 'Админ' : 'Пользователь' ?></span></td>
                        <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Отзывы -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fas fa-star me-2"></i> Отзывы
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr><th>ID</th><th>Имя</th><th>Отзыв</th><th>Оценка</th><th>Дата</th><th>Действие</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $t): ?>
                    <tr>
                        <td>#<?= $t['id'] ?></td>
                        <td><?= h($t['name']) ?></td>
                        <td style="max-width: 300px;"><?= h(mb_substr($t['text'], 0, 50)) ?>...</td>
                        <td><span class="stars"><?= str_repeat('★', $t['rating']) ?></span></td>
                        <td><?= date('d.m.Y', strtotime($t['date'])) ?></td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $t['id'] ?>">
                                <i class="fas fa-trash"></i> Удалить
                            </button>

                            <!-- <a href="?delete_testimonial=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить отзыв?')">
                                <i class="fas fa-trash"></i> Удалить
                            </a> -->
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Модальное окно подтверждения удаления -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #dc3545; color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Подтверждение удаления
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash-alt fa-4x mb-3" style="color: #dc3545;"></i>
                <h4>Вы уверены?</h4>
                <p class="text-muted">Это действие невозможно отменить. Отзыв будет навсегда удалён из базы данных.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Отмена
                </button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i>Да, удалить
                </a>
            </div>
        </div>
    </div>
</div>
<footer>
    <div class="container text-center">
        <p class="mb-0">© 2026 SmartService. Все права защищены.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> 
    // Передаём ID отзыва в модальное окно
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // кнопка, которая открыла модалку
            const id = button.getAttribute('data-id'); // получаем ID отзыва
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            if (confirmBtn) {
                confirmBtn.href = '?delete_testimonial=' + id;
            }
        });
    }

</script>
</body>
</html>