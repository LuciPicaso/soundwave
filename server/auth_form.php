<?php
if (!isset($register)) {
    http_response_code(404);
    exit;
}
$title = $register ? 'Регистрация' : 'Вход';
$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['old'], $_SESSION['errors'], $_SESSION['notice']);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> — SoundWave</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
<main class="auth">
    <a class="logo" href="index.html"><span>Sound</span>Wave</a>
    <h1><?= $title ?></h1>
    <?php if ($notice): ?><p role="status"><?= escape($notice) ?></p><?php endif ?>
    <?php foreach ($errors as $error): ?><p role="alert"><?= escape($error) ?></p><?php endforeach ?>
    <form class="feedback-form" method="post" action="<?= $register ? 'server/register_user.php' : 'login.php' ?>">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <label>Логин
            <input name="login" autocomplete="username" required minlength="3" pattern="[A-Za-z0-9_.\-]{3,32}" maxlength="32" value="<?= escape($old['login'] ?? '') ?>">
        </label>
        <?php if ($register): ?>
            <small>3–32 символа. Латинские буквы, цифры, точка, дефис или подчёркивание.</small>
            <label>ФИО
                <input name="full_name" autocomplete="name" required maxlength="150" value="<?= escape($old['full_name'] ?? '') ?>">
            </label>
            <label>Телефон
                <input name="phone" type="tel" autocomplete="tel" required maxlength="30" value="<?= escape($old['phone'] ?? '') ?>">
            </label>
            <label>Электронная почта
                <input type="email" name="email" autocomplete="email" required maxlength="254" value="<?= escape($old['email'] ?? '') ?>">
            </label>
        <?php endif ?>
        <label>Пароль<?= $register ? ' (от 8 символов)' : '' ?>
            <input type="password" name="password" required <?= $register ? 'minlength="8" autocomplete="new-password"' : 'autocomplete="current-password"' ?>>
        </label>
        <?php if ($register): ?>
            <label>Повторите пароль
                <input type="password" name="password_repeat" required minlength="8" autocomplete="new-password">
            </label>
        <?php endif ?>
        <button type="submit"><?= $register ? 'Зарегистрироваться' : 'Войти' ?></button>
    </form>
    <a href="<?= $register ? 'login.php' : 'registration.php' ?>"><?= $register ? 'Уже есть аккаунт? Войти' : 'Создать аккаунт' ?></a>
</main>
</body>
</html>
