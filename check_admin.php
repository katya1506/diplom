<?php
require_once 'config.php';

$email = 'admin@smart.ru';

$result = $conn->query("SELECT * FROM users WHERE email = '$email'");

if ($result && $row = $result->fetch_assoc()) {
    echo "✅ Админ найден в базе!<br>";
    echo "ID: " . $row['id'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Имя: " . $row['full_name'] . "<br>";
    echo "Роль: " . $row['role'] . "<br>";
    echo "Хеш пароля: " . $row['password'] . "<br>";
    echo "<br>Длина хеша: " . strlen($row['password']) . " символов<br>";
    
    // Проверяем пароль прямо здесь
    $test_password = 'Admin';
    if (password_verify($test_password, $row['password'])) {
        echo "<br>✅ Пароль 'Admin' ВЕРНЫЙ! Вход должен работать.";
    } else {
        echo "<br>❌ Пароль 'Admin' НЕВЕРНЫЙ! Хеш не совпадает.";
    }
} else {
    echo "❌ Админ с email $email НЕ НАЙДЕН в базе!";
}
?>