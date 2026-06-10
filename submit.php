<?php
require_once 'config.php';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$problem = $_POST['problem'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit();
}

$name = $conn->real_escape_string($name);
$phone = $conn->real_escape_string($phone);
$problem = $conn->real_escape_string($problem);

$sql = "INSERT INTO requests (name, phone, problem, user_id, status) 
        VALUES ('$name', '$phone', '$problem', " . ($user_id ? $user_id : "NULL") . ", 'new')";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Заявка успешно отправлена!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка: ' . $conn->error]);
}

$conn->close();
?>