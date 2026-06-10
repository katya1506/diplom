<?php
// config.php
session_start();

$host = 'localhost';
$dbname = 'my_database';
$username = 'root';
$password = 'root';

// Создаем подключение
$conn = new mysqli($host, $username, $password, $dbname);

// Проверяем подключение
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Устанавливаем кодировку
$conn->set_charset("utf8mb4");

// Функция для проверки авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Функция для проверки администратора
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Функция для перенаправления
function redirect($url) {
    header("Location: $url");
    exit();
}

// Функция для защиты от XSS
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Создание таблиц, если их нет
function initDatabase() {
    global $conn;
    
    // Таблица users с полем full_name и role
    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Таблица requests с полем status и user_id
    $conn->query("CREATE TABLE IF NOT EXISTS requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        problem VARCHAR(50) NOT NULL,
        status ENUM('new', 'processing', 'completed', 'cancelled') DEFAULT 'new',
        user_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Таблица testimonials
    $conn->query("CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        text TEXT NOT NULL,
        avatar VARCHAR(255),
        rating INT NOT NULL,
        date DATETIME NOT NULL
    )");
    
    // Таблица iq_results
    $conn->query("CREATE TABLE IF NOT EXISTS iq_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        score INT NOT NULL,
        discount INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Проверяем, есть ли админ, если нет - создаем
    $result = $conn->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    if ($result->num_rows == 0) {
        $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (email, password, full_name, role) VALUES ('admin@smartservice.ru', '$admin_pass', 'Администратор', 'admin')");
    }
}

initDatabase();
?>