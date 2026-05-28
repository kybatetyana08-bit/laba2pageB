<?php
header("Content-Type: application/json; charset=UTF-8");

$inputData = json_decode(file_get_contents("php://input"), true);

$name = isset($inputData['name']) ? trim($inputData['name']) : '';
$email = isset($inputData['email']) ? trim($inputData['email']) : '';

if (empty($name) || empty($email)) {
    echo json_encode(["success" => false, "message" => "Сервер: Всі поля мають бути заповнені!"], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Сервер: Некоректний формат email!"], JSON_UNESCAPED_UNICODE);
    exit;
}


$dir = 'storage';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$file = $dir . '/subscriptions.json';

$currentData = [];
if (file_exists($file)) {
    $fileContent = file_get_contents($file);
    $currentData = json_decode($fileContent, true) ?? [];
}


$currentData[] = [
    'name' => $name,
    'email' => $email,
    'date' => date('Y-m-d H:i:s'),
    'user_ip' => $_SERVER['REMOTE_ADDR']
];


if (file_put_contents($file, json_encode($currentData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(["success" => true, "message" => "Дякуємо! Ви успішно підписалися."], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["success" => false, "message" => "Помилка запису файлу на сервері."], JSON_UNESCAPED_UNICODE);
}
exit;