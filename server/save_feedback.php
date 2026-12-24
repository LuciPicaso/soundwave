<?php
require __DIR__.'/shop.php';
require_once __DIR__.'/Server.php';
checkToken();
$name = trim(field('name'));
$phone = trim(field('phone'));
$message = trim(field('message'));
$target = '../contact.php#feedbackForm';
if (mb_strlen($name) < 2 || mb_strlen($name) > 100 ||
    mb_strlen($message) < 5 || mb_strlen($message) > 4000) {
    redirectShop($target, 'Проверьте имя и текст сообщения.');
}
if (mb_strlen($phone) > 30 || !preg_match('/^[+]?[0-9]{10,15}$/D', preg_replace('/[ ()-]/', '', $phone))) {
    redirectShop($target, 'Укажите телефон с 10–15 цифрами.');
}
try {
    (new Server($pdo))->saveFeedback($name, $phone, $message);
    redirectShop($target, 'Спасибо! Сообщение сохранено.');
} catch (PDOException $error) {
    error_log('Feedback: '.$error->getCode());
    redirectShop($target, 'Не удалось сохранить сообщение. Попробуйте позже.');
}
