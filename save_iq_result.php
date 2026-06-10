<?php
require_once 'config.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$score = (int)($data['score'] ?? 0);
$discount = (int)($data['discount'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

// Удаляем старый результат
$conn->query("DELETE FROM iq_results WHERE user_id = $user_id");

// Сохраняем новый
$conn->query("INSERT INTO iq_results (user_id, score, discount) VALUES ($user_id, $score, $discount)");

echo json_encode(['success' => true]);
?>