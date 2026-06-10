<?php
require_once 'config.php';
$isLoggedIn = isLoggedIn();
$userName = $_SESSION['user_name'] ?? '';
$isAdminUser = isAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - SmartService</title>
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
        .page-hero {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            padding: 80px 0;
            margin-top: -30px;
        }
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            text-align: center;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .contact-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #FF6B00, #e05d00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .contact-icon i {
            font-size: 2rem;
            color: white;
        }
        .direction-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        .direction-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .direction-card i {
            font-size: 2.5rem;
            color: #FF6B00;
            margin-bottom: 15px;
        }
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
        .social-links a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.5rem;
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
        <h1 class="display-4">Контакты</h1>
        <p class="lead">Свяжитесь с нами любым удобным способом</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Адрес</h4>
                    <p>г. Калининград, ул. Техническая, 15</p>
                    <small class="text-muted">(офис 5, вход со двора)</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4>Телефон</h4>
                    <p>+7 (495) 123-45-67</p>
                    <p>+7 (495) 987-65-43</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email</h4>
                    <p>info@smartservice.ru</p>
                    <p>support@smartservice.ru</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="contact-card text-start">
                    <h3 class="mb-4" style="color: #2A5C9D;"><i class="fas fa-clock me-2"></i>Режим работы</h3>
                    <div class="mb-3">
                        <strong>Пн-Пт:</strong> 10:00 - 18:30
                    </div>
                    <div class="mb-3">
                        <strong>Сб:</strong> 10:00 - 16:00
                    </div>
                    <div class="mb-3">
                        <strong>Вс:</strong> Выходной
                    </div>
                    <hr>
                    <div class="mt-3">
                        <h5 class="mb-3">Мы в соцсетях:</h5>
                        <div class="social-links">
                            <a href="#" class="btn btn-outline-orange me-2"><i class="fab fa-vk"></i></a>
                            <a href="#" class="btn btn-outline-orange me-2"><i class="fab fa-odnoklassniki"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="map-container">
                    <iframe 
                        src="https://yandex.ru/map-widget/v1/?ll=20.509465,54.727567&z=17&l=map"
                        width="100%" 
                        height="400" 
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                </div>
                <p class="mt-2 text-muted text-center">
                    <i class="fas fa-location-dot" style="color: #FF6B00;"></i> 
                    <strong>г. Калининград, ул. Техническая, 15</strong> — остановка "Техническая улица", 5 минут пешком
                </p>
            </div>
        </div>
    </div>
</section>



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