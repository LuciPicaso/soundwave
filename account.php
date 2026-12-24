<?php
require __DIR__.'/server/shop.php';
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Личный кабинет — SoundWave</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/shop.css">
</head>
<body>
<main class="auth shop">
    <a class="logo" href="index.php"><span>Sound</span>Wave</a>
    <nav><a href="index.php#catalog">Каталог</a> · <a href="cart.php">Корзина</a></nav>
    <h1>Личный кабинет</h1>
    <p>Вы вошли как <?= escape($user['login']) ?></p>
    <?php if ($user['role'] === 'ADMIN'): ?>
        <a href="admin_orders.php">Все заказы</a>
        <a href="admin_products.php">Управление товарами</a>
    <?php endif ?>
    <form class="feedback-form" action="logout.php" method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <button type="submit">Выйти</button>
    </form>
    <section>
        <h2>Мои заказы</h2>
        <?php $adminView = false; require __DIR__.'/server/orders_view.php'; ?>
    </section>
</main>
</body>
</html>
