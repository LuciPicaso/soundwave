<?php
require __DIR__.'/server/shop.php';
requireAdmin($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $status = field('status');
    $id = filter_var(field('order'), FILTER_VALIDATE_INT);
    if (!$id || !isset(STATUSES[$status])) {
        redirectShop('admin_orders.php', 'Проверьте номер и статус заказа.');
    }
    $result = queryShop('UPDATE orders SET order_status=? WHERE id_order=?', [$status,$id]);
    redirectShop('admin_orders.php', $result->rowCount() ? "Статус заказа №$id обновлён." : 'Изменений нет.');
}
?>
<!doctype html>
<html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Все заказы — SoundWave</title>
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/shop.css">
</head><body>
<main class="shop">
<nav><a href="account.php">← Кабинет</a> · <a href="admin_products.php">Товары</a></nav>
<h1>Все заказы</h1>
<nav><a href="admin_orders.php">Все</a>
<?php foreach (STATUSES as $key=>$label): ?>
 · <a href="?status=<?= $key ?>"><?= $label ?></a>
<?php endforeach ?>
</nav>
<?php $adminView = true; require __DIR__.'/server/orders_view.php'; ?>
</main></body></html>
