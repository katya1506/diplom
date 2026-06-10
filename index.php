<?php
require_once 'config.php';

$isLoggedIn = isLoggedIn();
$userName = $_SESSION['user_name'] ?? '';
$isAdminUser = isAdmin();

// Получаем 3 последних отзыва для главной
$recentTestimonials = [];
$result = $conn->query("SELECT * FROM testimonials ORDER BY date DESC LIMIT 3");
if ($result) {
    $recentTestimonials = $result->fetch_all(MYSQLI_ASSOC);
}

// Получаем параметр услуги из URL (если перешли со страницы услуг)
$selected_service = isset($_GET['service']) ? $_GET['service'] : '';

// Массив соответствия параметров и названий услуг (ДОЛЖЕН БЫТЬ ПОЛНЫМ!)
$service_names = [
    // Основные услуги
    'diagnostics' => 'Диагностика',
    'cleaning' => 'Чистка от пыли',
    'components' => 'Замена комплектующих',
    'os' => 'Установка ОС',
    'other' => 'Другое',
    // Дополнительные услуги со страницы услуг
    'data_recovery' => 'Восстановление данных',
    'network' => 'Настройка Wi-Fi и сети'
];
$selected_service_name = $service_names[$selected_service] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartService - Ремонт компьютеров</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            padding-top: 0px;
             background-color: #f0f2f5 !important;
        }
        h1, h2, h3, h4, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
        }
        .navbar {
            background-color: rgba(42, 92, 157, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }
        .navbar.scrolled {
            padding: 0.5rem 0;
            background-color: rgba(42, 92, 157, 1);
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .navbar-brand i {
            color: #FF6B00;
            margin-right: 10px;
        }
        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: all 0.3s;
        }
        .nav-link:hover {
            color: #FF6B00 !important;
        }
        .btn-orange {
            background-color: #FF6B00;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-orange:hover {
            background-color: #e05d00;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
            color: white;
        }
        .btn-outline-orange {
            border: 2px solid #FF6B00;
            color: #FF6B00;
            background: transparent;
            border-radius: 30px;
            padding: 8px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-outline-orange:hover {
            background-color: #FF6B00;
            color: white;
        }
        .hero-slider {
            height: 100vh;
            min-height: 600px;
            position: relative;
            overflow: hidden;
        }
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
        }
        .slide.active {
            opacity: 1;
        }
        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(42, 92, 157, 0.7);
        }
        .slide-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .slide-content h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease;
        }
        .slide-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        .slide-content .btn {
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .slider-nav {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 2;
        }
        .slider-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            margin: 0 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .slider-dot.active {
            background-color: #FF6B00;
            transform: scale(1.2);
        }
        .service-card {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #eee;
        }
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.12);
            border-color: #FF6B00;
        }
        .service-card i {
            font-size: 3rem;
            color: #FF6B00;
            margin-bottom: 20px;
        }
        .service-card h3 {
            color: #2A5C9D;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        /* Блок преимуществ */
        .benefits-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }
        .benefits-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.05"><path fill="%232A5C9D" d="M50,0 L61.8,19 L83.1,23.8 L70,38 L72.7,60 L50,50 L27.3,60 L30,38 L16.9,23.8 L38.2,19 L50,0 Z"/></svg>') repeat;
            opacity: 0.1;
        }
        .benefit-card {
            background: white;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
            z-index: 1;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(255, 107, 0, 0.1);
        }
        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(255, 107, 0, 0.15);
            border-color: #FF6B00;
        }
        .benefit-icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #FF6B00, #FF8F3C);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s;
        }
        .benefit-card:hover .benefit-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 25px rgba(255, 107, 0, 0.3);
        }
        .benefit-icon-wrapper i {
            font-size: 2.5rem;
            color: white;
        }
        .benefit-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #2A5C9D;
        }
        .benefit-card p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }
        .benefit-number {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 3rem;
            font-weight: bold;
            color: rgba(42, 92, 157, 0.05);
            font-family: 'Montserrat', sans-serif;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2A5C9D;
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #FF6B00, #FF8F3C);
            border-radius: 2px;
        }
        .testimonial-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            height: 100%;
            transition: all 0.3s;
        }
        .testimonial-card:hover {
            transform: translateY(-5px);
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
        
        /* Сообщение о выбранной услуге */
        .service-selected-message {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 16px;
            animation: fadeInMsg 0.5s ease-out;
        }
        .service-selected-message.fade-out {
            opacity: 0;
            transform: translateY(-10px);
            margin-bottom: 0;
            padding: 0;
            height: 0;
            overflow: hidden;
        }
        .service-selected-message i {
            margin-right: 10px;
        }
        @keyframes fadeInMsg {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-message {
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeInMsg 0.5s ease;
        }
        .form-message.success {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
        }
        .form-message.error {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #c62828;
        }
        
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 50px 0 20px;
        }
        footer h5 {
            color: #FF6B00;
            margin-bottom: 20px;
        }
        footer a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        footer a:hover {
            color: #FF6B00;
        }
        .social-links a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.3rem;
        }
        /* Плавающая кнопка */
        .floating-iq-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            cursor: pointer;
            animation: slideInRight 0.5s ease-out;
        }

        .floating-iq-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50px;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            border: none;
        }

        .floating-iq-content:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        }

        .floating-iq-content i:first-child {
            font-size: 1.2rem;
            animation: pulseBrain 1.5s ease-in-out infinite;
        }

        .floating-iq-content i:last-child {
            transition: transform 0.3s ease;
        }

        .floating-iq-content:hover i:last-child {
            transform: translateX(5px);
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

        @keyframes pulseBrain {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Адаптив для мобильных */
        @media (max-width: 768px) {
            .floating-iq-content {
                padding: 10px 18px;
                font-size: 0.85rem;
                gap: 8px;
            }
            .floating-iq-btn {
                bottom: 20px;
                right: 20px;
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
        /* .iq-test-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 60px;
            padding: 3px;
            cursor: pointer;
            transition: all 0.3s;
            max-width: 500px;
            margin: 0 auto;
        }
        .iq-test-section:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .iq-toggle-content {
            background: linear-gradient(135deg, #5a67d8, #6b46a0);
            border-radius: 60px;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            color: white;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .slide-content h1 { font-size: 2rem; }
            .hero-slider { min-height: 500px; }
            .section-title { font-size: 2rem; }
            .benefit-card { padding: 25px 20px; }
        } */
    </style>
</head>
<body data-logged-in="<?= isLoggedIn() ? 'true' : 'false' ?>">

<!-- Навигация -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand text-white" href="index.php">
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

<!-- Слайдер -->
<section class="hero-slider">
    <div class="slide active" style="background-image: url('img/Снимок\ экрана\ 2025-04-07\ 230357.png');">
        <div class="slide-content">
            <h1>Профессиональный ремонт компьютеров</h1>
            <p>Оставьте заявку и получите бесплатную диагностику!</p>
            <a href="#form" class="btn btn-orange">Вызвать мастера</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('img/in-out-pc-clean-form-inside-shutterstock_2306932401_copy.jpg');">
        <div class="slide-content">
            <h1>Чистка и обслуживание</h1>
            <p>Продлите жизнь вашему компьютеру</p>
            <a href="#form" class="btn btn-orange">Заказать чистку</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('img/мужик\ стол.png');">
        <div class="slide-content">
            <h1>Установка программ и ОС</h1>
            <p>Настроим компьютер для максимальной производительности</p>
            <a href="#form" class="btn btn-orange">Заказать установку</a>
        </div>
    </div>
    <div class="slider-nav">
        <div class="slider-dot active" data-slide="0"></div>
        <div class="slider-dot" data-slide="1"></div>
        <div class="slider-dot" data-slide="2"></div>
    </div>
</section>

<!-- Услуги -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Наши услуги</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="text-center">
                        <i class="fas fa-microchip"></i>
                        <h3 class="mt-3">Замена комплектующих</h3>
                        <p class="text-muted flex-grow-1">Профессиональная замена любых компонентов</p>
                    </div>
                    <div class="mt-auto text-center">
                        <a href="services.php" class="btn btn-outline-orange mt-3">Подробнее</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="text-center">
                        <i class="fas fa-broom"></i>
                        <h3 class="mt-3">Чистка от пыли</h3>
                        <p class="text-muted flex-grow-1">Полная чистка системного блока и ноутбука с заменой термопасты</p>
                    </div>
                    <div class="mt-auto text-center">
                        <a href="services.php" class="btn btn-outline-orange mt-3">Подробнее</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="text-center">
                        <i class="fas fa-laptop-code"></i>
                        <h3 class="mt-3">Установка ОС</h3>
                        <p class="text-muted flex-grow-1">Установка Windows/Linux и необходимого ПО</p>
                    </div>
                    <div class="mt-auto text-center">
                        <a href="services.php" class="btn btn-outline-orange mt-3">Подробнее</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="text-center">
                        <i class="fas fa-stethoscope"></i>
                        <h3 class="mt-3">Диагностика</h3>
                        <p class="text-muted flex-grow-1">Бесплатная диагностика неисправностей компьютера</p>
                    </div>
                    <div class="mt-auto text-center">
                        <a href="services.php" class="btn btn-outline-orange mt-3">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="services.php" class="btn btn-orange btn-lg">Все услуги →</a>
        </div>
    </div>
</section>

<!-- Блок преимуществ -->
<section class="benefits-section py-5">
    <div class="container py-4">
        <div class="text-center">
            <h2 class="section-title">Почему выбирают нас</h2>
            <p class="text-muted mb-5" style="font-size: 1.1rem;">Мы ценим каждого клиента и гарантируем качество</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">01</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h3>Бесплатная диагностика</h3>
                    <p>Точное определение проблемы без обязательного ремонта. Платите только за работу!</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">02</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-truck-fast"></i>
                    </div>
                    <h3>Выезд в день обращения</h3>
                    <p>Мастер приедет в течение 2 часов. Работаем без выходных и праздников.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">03</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-ruble-sign"></i>
                    </div>
                    <h3>Фиксированные цены</h3>
                    <p>Прозрачная стоимость без скрытых платежей. Цена известна до начала работ.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">04</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Гарантия 1 год</h3>
                    <p>Бесплатное устранение проблем в течение года. Работаем с 2010 года.</p>
                </div>
            </div>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-4 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">05</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3>Опытные мастера</h3>
                    <p>Сертифицированные специалисты с опытом работы от 5 лет.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">06</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Срочный ремонт</h3>
                    <p>Выполним работы от 1 часа. Вернём технику в строй максимально быстро.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="benefit-card">
                    <div class="benefit-number">07</div>
                    <div class="benefit-icon-wrapper">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Индивидуальный подход</h3>
                    <p>Учитываем все пожелания клиента и подбираем оптимальное решение.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Форма заявки -->
<section id="form" class="py-5">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Оставьте заявку</h2>
            <p class="text-muted mb-5">Заполните форму и мы свяжемся с вами в ближайшее время</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div id="formMessageContainer"></div>
                
                <?php if ($isLoggedIn): ?>
                <form id="repairForm" action="submit.php" method="POST" class="bg-white p-4 rounded-4 shadow-sm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Ваше имя</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= h($userName) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="8-911-467-12-34" required>
                    </div>
                    <div class="mb-3">
                        <label for="problem" class="form-label">Тип проблемы</label>
                        <select class="form-select" id="problem" name="problem">
                            <option value="diagnostics">Диагностика</option>
                            <option value="cleaning">Чистка от пыли</option>
                            <option value="components">Замена комплектующих</option>
                            <option value="os">Установка ОС</option>
                            <option value="data_recovery">Восстановление данных</option>
                            <option value="network">Настройка Wi-Fi и сети</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-orange w-100">Отправить заявку</button>
                </form>
                <?php else: ?>
                <div class="text-center p-5 bg-light rounded-4">
                    <i class="fas fa-lock fa-3x mb-3" style="color: #FF6B00;"></i>
                    <h4 class="mb-3">Для отправки заявки необходимо войти в аккаунт</h4>
                    <p class="mb-4">Войдите или зарегистрируйтесь, чтобы оставить заявку на ремонт</p>
                    <a href="login.php" class="btn btn-orange me-2">Войти</a>
                    <a href="register.php" class="btn btn-outline-orange">Зарегистрироваться</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- IQ тест
<div class="container py-4">
    <div class="iq-test-section" id="openIqModalBtn">
        <div class="iq-toggle-content">
            <i class="fas fa-brain"></i>
            <span>Проверить свой IQ и получить скидку</span>
            <i class="fas fa-arrow-right"></i>
        </div>
    </div>
</div> -->

<!-- Модальное окно IQ теста -->

<!-- <div class="modal fade" id="iqModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                <h5 class="modal-title"><i class="fas fa-brain me-2"></i> IQ-тест на скидку</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="badge bg-warning text-dark px-3 py-2 mb-2">IQ ТЕСТ</div>
                    <p class="text-muted">Ответьте на 5 вопросов и получите скидку до 30%</p>
                </div>
                
                <!-- Прогресс-бар 
                <div class="progress mb-4" style="height: 8px;">
                    <div id="testProgress" class="progress-bar" style="width: 0%; background: linear-gradient(90deg, #FF6B00, #FF8F3C);"></div>
                </div>
                
                <!-- Счетчик вопросов 
                <div class="text-center mb-3">
                    <span id="questionCounter" class="badge bg-secondary">Вопрос 1 из 5</span>
                </div>
                
                <!-- Контейнер для вопросов 
                <div id="questionsContainer">
                    <div id="question1" class="question-item">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="2">
                            <div class="fw-bold mb-3">1️⃣ Сколько бит в 1 байте?</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="1" data-question="1">4</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="2" data-question="1">8</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="3" data-question="1">16</div>
                        </div>
                    </div>
                    <div id="question2" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="3">
                            <div class="fw-bold mb-3">2️⃣ Какой компонент отвечает за охлаждение процессора?</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="1" data-question="2">Видеокарта</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="2" data-question="2">Блок питания</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="3" data-question="2">Кулер</div>
                        </div>
                    </div>
                    <div id="question3" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="2">
                            <div class="fw-bold mb-3">3️⃣ Если 5 компьютеров чинятся за 5 часов, сколько нужно времени для 10 компьютеров?</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="1" data-question="3">10 часов</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="2" data-question="3">5 часов</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="3" data-question="3">2.5 часа</div>
                        </div>
                    </div>
                    <div id="question4" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="1">
                            <div class="fw-bold mb-3">4️⃣ Какая клавиша открывает «Диспетчер задач»?</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="1" data-question="4">Ctrl + Alt + Del</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="2" data-question="4">Win + R</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="3" data-question="4">Shift + Esc</div>
                        </div>
                    </div>
                    <div id="question5" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="3">
                            <div class="fw-bold mb-3">5️⃣ Какой формат файла является образом диска?</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="1" data-question="5">.TXT</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="2" data-question="5">.EXE</div>
                            <div class="iq-option p-2 rounded-2 mb-2" data-value="3" data-question="5">.ISO</div>
                        </div>
                    </div>
                </div>
                
                <!-- Кнопка показа результатов (появляется после последнего вопроса) 
                <button class="btn btn-orange w-100 mt-3" id="showResultBtn" style="display: none;">Узнать результат</button>
                
                <!-- Результат 
                <div id="testResultModal" style="display: none;" class="mt-3 text-center p-3 bg-success bg-opacity-10 rounded-3">
                    <h5>Ваш результат:</h5>
                    <h2 class="text-orange" id="discountValueModal">0%</h2>
                    <p id="resultDescriptionModal"></p>
                    <p class="small text-muted">Назовите этот результат менеджеру при заказе!</p>
                </div>
                <div class="small text-muted text-center mt-3">* Скидка действует 3 дня. Не суммируется с другими акциями.</div>
            </div>
        </div>
    </div>
</div> -->

<!-- Футер -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-tools me-2"></i> Smart Service</h5>
                <p>Профессиональный ремонт компьютеров и ноутбуков с 2010 года</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-vk fa-lg"></i></a>
                    <a href="#"><i class="fab fa-odnoklassniki"></i></a>
                    <a href="#"><i class="fab fa-telegram fa-lg"></i></a>
                    
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Контакты</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i> г. Калининград, ул. Техническая, 15</p>
                <p><i class="fas fa-phone me-2"></i> +7 (495) 123-45-67</p>
                <p><i class="fas fa-envelope me-2"></i> info@smartservice.ru</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Режим работы</h5>
                <p><i class="fas fa-clock me-2"></i> Пн-Пт: 10:00 - 18:30</p>
                <p><i class="fas fa-clock me-2"></i> Сб: 10:00 - 16:00</p>
                <p><i class="fas fa-clock me-2"></i> Вс: выходной</p>
            </div>
        </div>
        <div class="text-center pt-3 mt-3 border-top border-secondary">
            <p class="mb-0">© 2026 SmartService. Все права защищены.</p>
        </div>
    </div>
</footer>


<div id="floatingIqBtn" class="floating-iq-btn" style="display: none;">
    <div class="floating-iq-content">
        <i class="fas fa-brain fa-fw"></i>
        <span>Получи скидку до 30%!</span>
        <i class="fas fa-arrow-right fa-fw"></i>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const isLoggedIn = <?= json_encode($isLoggedIn) ?>;
    const selectedService = '<?= $selected_service ?>';
    const selectedServiceName = '<?= $selected_service_name ?>';
    
    // Слайдер
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    
    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    if (slides.length) {
        let interval = setInterval(nextSlide, 5000);
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                clearInterval(interval);
                showSlide(i);
                interval = setInterval(nextSlide, 5000);
            });
        });
    }
    
    // Навигация при скролле
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // ===== СОЗДАЕМ ЗЕЛЕНОЕ СООБЩЕНИЕ О ВЫБРАННОЙ УСЛУГЕ =====
    const formMessageContainer = document.getElementById('formMessageContainer');
    let selectedServiceMessage = null;
    
    if (selectedServiceName && isLoggedIn) {
        selectedServiceMessage = document.createElement('div');
        selectedServiceMessage.className = 'service-selected-message';
        selectedServiceMessage.innerHTML = '<i class="fas fa-check-circle"></i> Вы выбрали услугу: <strong>' + selectedServiceName + '</strong>';
        if (formMessageContainer) {
            formMessageContainer.appendChild(selectedServiceMessage);
        }
    }
    
    // Функция для показа успешного сообщения
    function showSuccessMessageAndReplace(message) {
        if (selectedServiceMessage) {
            selectedServiceMessage.classList.add('fade-out');
            setTimeout(() => {
                if (selectedServiceMessage && selectedServiceMessage.remove) {
                    selectedServiceMessage.remove();
                    selectedServiceMessage = null;
                }
            }, 300);
        }
        
        const successDiv = document.createElement('div');
        successDiv.className = 'form-message success';
        successDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
        
        if (formMessageContainer) {
            formMessageContainer.appendChild(successDiv);
            setTimeout(() => {
                successDiv.classList.add('fade-out');
                setTimeout(() => successDiv.remove(), 300);
            }, 4000);
        }
    }
    
    function showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-message error';
        errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
        
        if (formMessageContainer) {
            formMessageContainer.appendChild(errorDiv);
            setTimeout(() => {
                errorDiv.classList.add('fade-out');
                setTimeout(() => errorDiv.remove(), 300);
            }, 4000);
        }
    }
    
    // Форма
    const form = document.getElementById('repairForm');
    
    if (form && isLoggedIn) {
        // Устанавливаем выбранную услугу в select, если она есть
        if (selectedService) {
            const problemSelect = document.getElementById('problem');
            if (problemSelect) {
                // Маппинг параметров услуги на значения в select
                const serviceMap = {
                    'diagnostics': 'diagnostics',
                    'cleaning': 'cleaning',
                    'components': 'components',
                    'os': 'os',
                    'data_recovery': 'data_recovery',
                    'network': 'network',
                    'other': 'other'
                };
                
                const mappedValue = serviceMap[selectedService] || selectedService;
                if (problemSelect.querySelector(`option[value="${mappedValue}"]`)) {
                    problemSelect.value = mappedValue;
                    // Визуальная подсветка
                    problemSelect.style.border = '2px solid #4caf50';
                    problemSelect.style.backgroundColor = '#f1f8e9';
                    setTimeout(() => {
                        problemSelect.style.border = '';
                        problemSelect.style.backgroundColor = '';
                    }, 2000);
                }
            }
        }
        
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Отправка...';
            btn.disabled = true;
            
            try {
                const response = await fetch('submit.php', { method: 'POST', body: formData });
                const data = await response.json();
                if (data.success) {
                    showSuccessMessageAndReplace(data.message);
                    form.reset();
                    document.getElementById('name').value = '<?= h($userName) ?>';
                    // Восстанавливаем выбранную услугу если была
                    if (selectedService) {
                        const problemSelect = document.getElementById('problem');
                        const serviceMap = {
                            'diagnostics': 'diagnostics',
                            'cleaning': 'cleaning',
                            'components': 'components',
                            'os': 'os',
                            'data_recovery': 'data_recovery',
                            'network': 'network',
                            'other': 'other'
                        };
                        const mappedValue = serviceMap[selectedService] || selectedService;
                        if (problemSelect && problemSelect.querySelector(`option[value="${mappedValue}"]`)) {
                            problemSelect.value = mappedValue;
                        }
                    }
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Ошибка соединения');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    }
    
       // ===== IQ ТЕСТ ПОШАГОВЫЙ =====
    // Плавающая кнопка для IQ теста
(function() {
    const floatingBtn = document.getElementById('floatingIqBtn');
    if (!floatingBtn) return;
    
    let isLoggedIn = document.body.dataset.loggedIn === 'true';
    let btnShown = false;
    let scrollTimeout;
    
    // Проверяем, авторизован ли пользователь
    function checkAndShowButton() {
        // Если не авторизован - не показываем кнопку
        if (!isLoggedIn) {
            floatingBtn.style.display = 'none';
            return;
        }
        
        const scrollPosition = window.scrollY;
        const windowHeight = window.innerHeight;
        
        // Показываем кнопку после прокрутки 300px
        if (scrollPosition > 300 && !btnShown) {
            floatingBtn.style.display = 'block';
            btnShown = true;
        } 
        // Скрываем если вернулись вверх
        else if (scrollPosition <= 100 && btnShown) {
            floatingBtn.style.display = 'none';
            btnShown = false;
        }
    }
    
    // Обработка скролла с debounce для производительности
    window.addEventListener('scroll', function() {
        if (scrollTimeout) clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(checkAndShowButton, 50);
    });
    
    // Проверяем при загрузке
    setTimeout(checkAndShowButton, 500);
    
    // Клик по кнопке - перенаправляем в личный кабинет на блок с IQ тестом
    floatingBtn.addEventListener('click', function() {
        // Анимация клика
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 200);
        
        // Перенаправляем в личный кабинет
        window.location.href = 'dashboard.php#iq-test';
    });
})();
    
    // Автоматический скролл к форме если есть параметр service
    if (window.location.search.includes('service') || window.location.hash === '#form') {
        const formSection = document.getElementById('form');
        if (formSection) {
            setTimeout(() => {
                formSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 300);
        }
    }
});
</script>

</body>
</html>