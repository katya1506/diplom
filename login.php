<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $stmt = $conn->prepare("SELECT id, email, password, full_name, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            redirect('index.php');
        } else {
            $error = 'Неверный email или пароль';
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
    <title>Вход - SmartService</title>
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
            margin: 100px auto;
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
            <i class="fas fa-tools fa-3x mb-3"></i>
            <h2 class="mb-0">Добро пожаловать!</h2>
            <p class="mb-0 opacity-75">Войдите в свой аккаунт</p>
        </div>
        <div class="auth-body">
            <div id="customError"></div>
            <?php if ($error): ?>
                <div class="custom-error">
                    <i class="fas fa-exclamation-circle"></i> <?= h($error) ?>
                </div>
            <?php endif; ?>
            <form id="loginForm" method="POST">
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
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" autocomplete="off">
                    </div>
                    <div class="field-error" id="passwordError" style="display: none;"></div>
                </div>
                <button type="submit" class="btn btn-orange w-100">Войти</button>
            </form>
            <div class="text-center mt-3">
                <a href="register.php" class="text-decoration-none">Нет аккаунта? Зарегистрироваться</a>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        // Предотвращаем стандартную отправку
        e.preventDefault();
        
        // Очищаем предыдущие ошибки
        document.getElementById('emailError').style.display = 'none';
        document.getElementById('passwordError').style.display = 'none';
        document.getElementById('customError').innerHTML = '';
        document.getElementById('email').style.borderColor = '';
        document.getElementById('password').style.borderColor = '';
        
        let hasError = false;
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        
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
        }
        
        // Если есть ошибки - не отправляем
        if (hasError) {
            return false;
        }
        
        // Отправляем форму через AJAX
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Вход...';
        btn.disabled = true;
        
        const formData = new FormData(this);
        
        fetch('login_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'index.php';
            } else {
                document.getElementById('customError').innerHTML = '<div class="custom-error"><i class="fas fa-exclamation-circle"></i> ' + data.message + '</div>';
            }
        })
        .catch(error => {
            document.getElementById('customError').innerHTML = '<div class="custom-error"><i class="fas fa-exclamation-circle"></i> Ошибка соединения</div>';
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
        
        return false;
    });
    
    // Убираем ошибки при вводе
    document.getElementById('email').addEventListener('input', function() {
        this.style.borderColor = '';
        document.getElementById('emailError').style.display = 'none';
    });
    document.getElementById('password').addEventListener('input', function() {
        this.style.borderColor = '';
        document.getElementById('passwordError').style.display = 'none';
    });
    </script>
</body>
</html>