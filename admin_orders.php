<?php
require __DIR__.'/server/shop.php';
requireAdmin($pdo);
function ordersUrl(int $page, string $filter): string
{
    return 'admin_orders.php?'.http_build_query(array_filter(['status'=>$filter, 'page'=>$page]));
}
$filter = $_GET['status'] ?? '';
if (!is_string($filter) || !isset(STATUSES[$filter])) {
    $filter = '';
}
$page = max(1, (int)filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT));
$returnUrl = ordersUrl($page, $filter);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $status = field('status');
    $id = filter_var(field('order'), FILTER_VALIDATE_INT);
    if (!$id || !isset(STATUSES[$status])) {
        redirectShop($returnUrl, 'Проверьте номер и статус заказа.');
    }
    $result = queryShop('UPDATE orders SET order_status=? WHERE id_order=?', [$status,$id]);
    redirectShop($returnUrl, $result->rowCount() ? "Статус заказа №$id обновлён." : 'Изменений нет.');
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
<nav class="filters" aria-label="Статус заказа">
<?php foreach ([''=>'Все'] + STATUSES as $key=>$label): ?>
    <a href="<?= $key ? '?status='.$key : 'admin_orders.php' ?>" <?= $filter===$key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach ?>
</nav>
<?php $adminView = true; require __DIR__.'/server/orders_view.php'; ?>
<?php if ($pages > 1): ?>
<nav class="pages" aria-label="Страницы заказов">
    <?php if ($page > 1): ?><a href="<?= escape(ordersUrl($page-1,$filter)) ?>">← Назад</a><?php endif ?>
    <span>Страница <?= $page ?> из <?= $pages ?></span>
    <?php if ($page < $pages): ?><a href="<?= escape(ordersUrl($page+1,$filter)) ?>">Далее →</a><?php endif ?>
</nav>
<?php endif ?>
</main>
<script>
const message = document.querySelector('.shop-message');
if (message) {
    message.classList.add('toast');
    const close = document.createElement('button');
    close.textContent = '×';
    close.setAttribute('aria-label', 'Закрыть уведомление');
    close.onclick = () => message.remove();
    message.append(close);
    const timer = setTimeout(() => message.remove(), 6000);
    message.addEventListener('focusin', () => clearTimeout(timer));
    message.addEventListener('mouseenter', () => clearTimeout(timer));
}
</script>
</body></html>
