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
    <title>Услуги - SmartService</title>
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
            border: none;
            display: inline-block;
            width: auto;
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
            padding: 8px 20px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-orange:hover {
            background-color: #FF6B00;
            color: white;
        }
        
        /* ===== КАРТОЧКИ УСЛУГ - ОДИНАКОВАЯ ВЫСОТА ===== */
        .service-card {
            background: white;
            border-radius: 20px;
            padding: 30px 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        .service-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .service-icon i {
            font-size: 2rem;
            color: white;
        }
        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #2A5C9D;
            min-height: 50px;
        }
        .service-description {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 20px;
            flex-grow: 1;
        }
        .service-features {
            list-style: none;
            padding-left: 0;
            margin-bottom: 25px;
        }
        .service-features li {
            padding: 5px 0;
            color: #555;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .service-features li i {
            color: #FF6B00;
            font-size: 0.8rem;
        }
        .service-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        .service-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #FF6B00;
        }
        .service-card .btn-orange {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
        
        .price-table {
            background: #f8f9fa;
            border-radius: 16px;
            overflow: hidden;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 25px;
            border-bottom: 1px solid #dee2e6;
        }
        .price-row:last-child {
            border-bottom: none;
        }
        .price-value {
            font-weight: bold;
            color: #FF6B00;
        }
        .page-hero {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            padding: 80px 0;
            margin-top: -30px;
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
            font-size: 1.3rem;
        }
        
        @media (max-width: 768px) {
            .service-footer {
                flex-direction: column;
                align-items: flex-start;
            }
            .service-card .btn-orange {
                width: 100%;
                text-align: center;
            }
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

        /* Усиленная тень при наведении */
        .service-card:hover,
        .benefit-card:hover,
        .testimonial-card:hover,
        .contact-card:hover,
        .stats-card:hover,
        .table-card:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25) !important;
            transform: translateY(-5px);
        }

        /* Таблицы - делаем их тоже карточками */
        .table-custom {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        /* Формы и модальные окна */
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
        <h1 class="display-4">Наши услуги</h1>
        <p class="lead">Профессиональный ремонт и обслуживание компьютеров любой сложности</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Услуга 1: Замена комплектующих -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-microchip"></i></div>
                    <h3>Замена комплектующих</h3>
                    <p class="service-description">Профессиональная замена любых компонентов компьютера с гарантией качества.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Замена процессора, материнской платы</li>
                        <li><i class="fas fa-check-circle"></i> Замена видеокарты, оперативной памяти</li>
                        <li><i class="fas fa-check-circle"></i> Замена жесткого диска на SSD</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">от 500 ₽</div>
                        <a href="index.php?service=components#form" class="btn btn-orange">Заказать</a>
                    </div>
                </div>
            </div>
            
            <!-- Услуга 2: Чистка от пыли -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-broom"></i></div>
                    <h3>Чистка от пыли</h3>
                    <p class="service-description">Полная чистка системы охлаждения с заменой термопасты для продления срока службы.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Чистка всех компонентов от пыли</li>
                        <li><i class="fas fa-check-circle"></i> Замена термопасты</li>
                        <li><i class="fas fa-check-circle"></i> Диагностика температурного режима</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">от 1000 ₽</div>
                        <a href="index.php?service=cleaning#form" class="btn btn-orange">Заказать</a>
                    </div>
                </div>
            </div>
            
            <!-- Услуга 3: Установка ОС -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3>Установка ОС и программ</h3>
                    <p class="service-description">Настройка Windows/Linux и необходимого программного обеспечения.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Установка Windows 10/11, Linux</li>
                        <li><i class="fas fa-check-circle"></i> Установка драйверов</li>
                        <li><i class="fas fa-check-circle"></i> Настройка антивируса</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">от 800 ₽</div>
                        <a href="index.php?service=os#form" class="btn btn-orange">Заказать</a>
                    </div>
                </div>
            </div>
            
            <!-- Услуга 4: Диагностика -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-stethoscope"></i></div>
                    <h3>Диагностика</h3>
                    <p class="service-description">Бесплатная диагностика неисправностей вашего компьютера.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Полная проверка компонентов</li>
                        <li><i class="fas fa-check-circle"></i> Выявление причины неисправности</li>
                        <li><i class="fas fa-check-circle"></i> Составление плана ремонта</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">Бесплатно</div>
                        <a href="index.php?service=diagnostics#form" class="btn btn-orange">Записаться</a>
                    </div>
                </div>
            </div>
            
            <!-- Услуга 5: Восстановление данных -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-database"></i></div>
                    <h3>Восстановление данных</h3>
                    <p class="service-description">Вернем утерянные файлы с любых носителей.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Восстановление после форматирования</li>
                        <li><i class="fas fa-check-circle"></i> Ремонт файловой системы</li>
                        <li><i class="fas fa-check-circle"></i> Извлечение данных с нерабочих дисков</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">от 1500 ₽</div>
                        <a href="index.php?service=data_recovery#form" class="btn btn-orange">Заказать</a>
                    </div>
                </div>
            </div>
            
            <!-- Услуга 6: Настройка Wi-Fi -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-wifi"></i></div>
                    <h3>Настройка Wi-Fi и сети</h3>
                    <p class="service-description">Настроим домашнюю или офисную сеть, Wi-Fi роутер.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Настройка роутера (Wi-Fi)</li>
                        <li><i class="fas fa-check-circle"></i> Настройка локальной сети</li>
                        <li><i class="fas fa-check-circle"></i> Устранение проблем с интернетом</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">от 700 ₽</div>
                        <a href="index.php?service=network#form" class="btn btn-orange">Заказать</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5" style="color: #2A5C9D;">Прайс-лист</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="price-table">
                    <div class="price-row"><span>Диагностика компьютера</span><span class="price-value">Бесплатно</span></div>
                    <div class="price-row"><span>Чистка от пыли (системный блок)</span><span class="price-value">1000 ₽</span></div>
                    <div class="price-row"><span>Чистка от пыли (ноутбук)</span><span class="price-value">1500 ₽</span></div>
                    <div class="price-row"><span>Установка Windows</span><span class="price-value">800 ₽</span></div>
                    <div class="price-row"><span>Замена термопасты</span><span class="price-value">500 ₽</span></div>
                    <div class="price-row"><span>Замена жесткого диска</span><span class="price-value">600 ₽</span></div>
                    <div class="price-row"><span>Установка SSD</span><span class="price-value">700 ₽</span></div>
                    <div class="price-row"><span>Замена оперативной памяти</span><span class="price-value">400 ₽</span></div>
                    <div class="price-row"><span>Восстановление данных</span><span class="price-value">от 1500 ₽</span></div>
                    <div class="price-row"><span>Настройка Wi-Fi роутера</span><span class="price-value">700 ₽</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-tools me-2"></i> Smart Service</h5>
                <p>Профессиональный ремонт компьютеров и ноутбуков с 2010 года</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-vk"></i></a>
                    <a href="#"><i class="fab fa-odnoklassniki"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>