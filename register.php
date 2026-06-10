<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    
    if (empty($email) || empty($password) || empty($full_name)) {
        $error = 'Заполните все поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен быть не менее 4 символов';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = 'Пользователь с таким email уже существует';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (email, password, full_name, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $email, $hashed_password, $full_name);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $full_name;
                $_SESSION['role'] = 'user';
                redirect('index.php');
            } else {
                $error = 'Ошибка регистрации';
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - SmartService</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 0;
        }
        .auth-card {
            max-width: 450px;
            margin: 80px auto;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .auth-body {
            padding: 40px;
            background: white;
        }
        .btn-orange {
            background-color: #FF6B00;
            color: white;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            border: none;
        }
        .btn-orange:hover {
            background-color: #e05d00;
            color: white;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #FF6B00;
        }
        .input-icon input {
            padding-left: 45px;
        }
        .form-control:focus {
            border-color: #FF6B00;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 0, 0.25);
        }
        .field-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        .field-error i {
            margin-right: 5px;
        }
        .custom-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }
        .custom-error i {
            margin-right: 8px;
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
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-user-plus fa-3x mb-3"></i>
            <h2 class="mb-0">Создать аккаунт</h2>
            <p class="mb-0 opacity-75">Зарегистрируйтесь в SmartService</p>
        </div>
        <div class="auth-body">
            <div id="customError"></div>
            <?php if ($error): ?>
                <div class="custom-error">
                    <i class="fas fa-exclamation-circle"></i> <?= h($error) ?>
                </div>
            <?php endif; ?>
            <form id="registerForm" method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">ФИО</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Иванов Иван Иванович" autocomplete="off">
                    </div>
                    <div class="field-error" id="nameError" style="display: none;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="ivan@example.ru" autocomplete="off">
                    </div>
                    <div class="field-error" id="emailError" style="display: none;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="минимум 4 символа" autocomplete="off">
                    </div>
                    <div class="field-error" id="passwordError" style="display: none;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Подтверждение пароля</label>
                    <div class="input-icon">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="повторите пароль" autocomplete="off">
                    </div>
                    <div class="field-error" id="confirmError" style="display: none;"></div>
                </div>
                <button type="submit" class="btn btn-orange w-100">Зарегистрироваться</button>
            </form>
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">Уже есть аккаунт? Войти</a>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Очищаем ошибки
        document.querySelectorAll('.field-error').forEach(el => el.style.display = 'none');
        document.querySelectorAll('input').forEach(el => el.style.borderColor = '');
        document.getElementById('customError').innerHTML = '';
        
        let hasError = false;
        const fullName = document.getElementById('full_name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        // Проверка ФИО
        if (!fullName) {
            hasError = true;
            document.getElementById('full_name').style.borderColor = '#dc3545';
            document.getElementById('nameError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Пожалуйста, введите ваше имя';
            document.getElementById('nameError').style.display = 'block';
        }
        
        // Проверка email
        if (!email) {
            hasError = true;
            document.getElementById('email').style.borderColor = '#dc3545';
            document.getElementById('emailError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Пожалуйста, введите email';
            document.getElementById('emailError').style.display = 'block';
        } else if (!/^\S+@\S+\.\S+$/.test(email)) {
            hasError = true;
            document.getElementById('email').style.borderColor = '#dc3545';
            document.getElementById('emailError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Введите корректный email адрес';
            document.getElementById('emailError').style.display = 'block';
        }
        
        // Проверка пароля
        if (!password) {
            hasError = true;
            document.getElementById('password').style.borderColor = '#dc3545';
            document.getElementById('passwordError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Пожалуйста, введите пароль';
            document.getElementById('passwordError').style.display = 'block';
        } else if (password.length < 4) {
            hasError = true;
            document.getElementById('password').style.borderColor = '#dc3545';
            document.getElementById('passwordError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Пароль должен быть не менее 4 символов';
            document.getElementById('passwordError').style.display = 'block';
        }
        
        // Проверка подтверждения пароля
        if (password !== confirmPassword) {
            hasError = true;
            document.getElementById('confirm_password').style.borderColor = '#dc3545';
            document.getElementById('confirmError').innerHTML = '<i class="fas fa-exclamation-circle"></i> Пароли не совпадают';
            document.getElementById('confirmError').style.display = 'block';
        }
        
        if (hasError) {
            return false;
        }
        
        // Отправляем форму
        this.submit();
    });
    
    // Убираем ошибки при вводе
    const inputs = ['full_name', 'email', 'password', 'confirm_password'];
    inputs.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', function() {
                this.style.borderColor = '';
                const errorId = id === 'full_name' ? 'nameError' : (id === 'confirm_password' ? 'confirmError' : id + 'Error');
                const errorEl = document.getElementById(errorId);
                if (errorEl) errorEl.style.display = 'none';
            });
        }
    });
    </script>
</body>
</html>