<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
requireAdmin($pdo);
require_once 'Server.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_products.php');
    exit;
}

checkToken();
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$categoryId = (int)($_POST['category_id'] ?? 0);

if ($name === '' || $description === '' || $price <= 0 || $categoryId <= 0) {
    die('Ошибка: заполните все поля формы.');
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    die('Ошибка: изображение не было загружено.');
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$originalName = $_FILES['image']['name'];
$tmpPath = $_FILES['image']['tmp_name'];
$fileSize = $_FILES['image']['size'];

$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions, true)) {
    die('Ошибка: допустимые форматы изображения — jpg, jpeg, png, webp.');
}

if ($fileSize > 5 * 1024 * 1024) {
    die('Ошибка: размер изображения не должен превышать 5 МБ.');
}

$newFileName = uniqid('product_', true) . '.' . $extension;
$uploadDir = '../assets/product_images/';
$uploadPath = $uploadDir . $newFileName;

if (!move_uploaded_file($tmpPath, $uploadPath)) {
    die('Ошибка: не удалось сохранить изображение.');
}

$server = new Server($pdo);
$server->addProduct($categoryId, $name, $description, $price, $newFileName);

echo 'Товар успешно добавлен в базу данных.';
