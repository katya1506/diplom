<?php
require_once 'config.php';

// Новый пароль (введи тот, который хочешь)
$new_password = 'admin123';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

// Обновляем для админа
$email = 'admin@smart.ru';
$conn->query("UPDATE users SET password = '$hashed' WHERE email = '$email'");

// Проверяем сразу
$result = $conn->query("SELECT password FROM users WHERE email = '$email'");
$row = $result->fetch_assoc();

echo "Новый хеш: " . $row['password'] . "<br><br>";

if (password_verify($new_password, $row['password'])) {
    echo "✅ Пароль '$new_password' успешно установлен! Теперь попробуй войти.";
} else {
    echo "❌ Что-то пошло не так, хеш не совпадает.";
}
?>