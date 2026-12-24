<?php
require __DIR__.'/server/shop.php';
if (!$user) {
    redirectShop('login.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $action = field('action');
    $id = (int)field('product');
    try {
        $pdo->beginTransaction();
        queryShop('SELECT id_users FROM users WHERE id_users=? FOR UPDATE', [$uid]);
        if ($action === 'checkout') {
            $delivery = field('delivery');
            $payment = field('payment');
            $address = $delivery === 'courier' ? trim(field('address')) : null;
            if (!isset(DELIVERY[$delivery], PAYMENT[$payment])) {
                throw new DomainException('Выберите способ получения и оплаты.');
            }
            if ($address !== null && ($address === '' || mb_strlen($address) > 255)) {
                throw new DomainException('Укажите адрес доставки до 255 символов.');
            }
            $items = basket(true);
            if (array_filter($items, fn($item) => $item['archived_at'] !== null)) {
                throw new DomainException('Удалите недоступные товары перед оформлением.');
            }
            if (!$items) {
                throw new DomainException('Корзина пуста.');
            }
            queryShop('INSERT INTO orders (id_users,delivery,payment,delivery_address) VALUES (?,?,?,?)',
                [$uid,$delivery,$payment,$address]);
            $order = $pdo->lastInsertId();
            foreach ($items as $item) {
                queryShop('INSERT INTO order_items (id_order,id_product,product_name,quantity,unit_price)
                    VALUES (?,?,?,?,?)', [$order,$item['id_product'],$item['name'],$item['count'],$item['price']]);
            }
            queryShop('DELETE FROM shopping_cart WHERE id_users=?', [$uid]);
            $pdo->commit();
            redirectShop('account.php', "Заказ №$order оформлен.");
        }
        if ($action === 'add') {
            $added = queryShop('INSERT INTO shopping_cart (id_users,id_product,count)
                SELECT ?,id_product,1 FROM products WHERE id_product=? AND archived_at IS NULL AND price>0
                ON DUPLICATE KEY UPDATE count=LEAST(count+1,99)', [$uid,$id]);
            if (!$added->rowCount()) {
                throw new DomainException('Товар недоступен или достигнут лимит в 99 штук.');
            }
        } elseif ($action === 'update') {
            $qty = filter_var(field('quantity'), FILTER_VALIDATE_INT);
            if ($qty < 1 || $qty > 99) {
                throw new DomainException('Количество должно быть от 1 до 99.');
            }
            queryShop('UPDATE shopping_cart SET count=? WHERE id_users=? AND id_product=?', [$qty,$uid,$id]);
        } elseif ($action === 'remove') {
            queryShop('DELETE FROM shopping_cart WHERE id_users=? AND id_product=?', [$uid,$id]);
        } else {
            throw new DomainException('Неизвестное действие.');
        }
        $pdo->commit();
        redirectShop('cart.php', 'Корзина обновлена.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if (!$e instanceof DomainException) {
            error_log('Cart error: '.$e->getCode());
        }
        redirectShop('cart.php', $e instanceof DomainException ? $e->getMessage() : 'Не удалось сохранить изменения.');
    }
}
$items = basket();
$available = array_filter($items, fn($item) => $item['archived_at'] === null);
$blocked = count($items) !== count($available);
?>
<!doctype html>
<html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Корзина — SoundWave</title>
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/shop.css">
</head><body>
<main class="shop">
<nav><a href="index.php#catalog">← Каталог</a> · <a href="account.php">Кабинет</a></nav>
<h1>Корзина</h1>
<?php showMessage(); ?>
<?php if (!$items): ?><p>В корзине пока нет товаров.</p>
<?php else: ?>
<?php foreach ($items as $item): ?>
<form method="post" class="shop-box">
    <?php tokenInput(); ?>
    <input type="hidden" name="product" value="<?= $item['id_product'] ?>">
    <strong><?= escape($item['name']) ?></strong>
    <?php if ($item['archived_at']): ?>
        <p>Товар снят с продажи. Удалите его, чтобы оформить заказ.</p>
    <?php else: ?>
    <p><?= money($item['price']) ?> за шт. · Сумма <?= money($item['subtotal']) ?></p>
    <label>Количество <input type="number" name="quantity" required min="1" max="99" value="<?= $item['count'] ?>"></label>
    <button name="action" value="update">Обновить</button>
    <?php endif ?>
    <button name="action" value="remove" formnovalidate>Удалить</button>
</form>
<?php endforeach ?>
<h2>Итого <?= money(array_sum(array_column($available,'subtotal'))) ?></h2>
<form method="post" class="shop-box">
    <?php tokenInput(); ?>
    <label>Получение
        <select name="delivery"><?php foreach (DELIVERY as $k=>$label): ?><option value="<?= $k ?>"><?= $label ?></option><?php endforeach ?></select>
    </label>
    <label>Адрес для курьера <input name="address" maxlength="255" autocomplete="street-address"></label>
    <label>Оплата
        <select name="payment"><?php foreach (PAYMENT as $k=>$label): ?><option value="<?= $k ?>"><?= $label ?></option><?php endforeach ?></select>
    </label>
    <button name="action" value="checkout" <?= $blocked ? 'disabled' : '' ?>>Оформить заказ</button>
</form>
<?php endif ?>
</main>
<script>
const delivery = document.querySelector('[name=delivery]');
if (delivery) {
    const address = document.querySelector('[name=address]');
    function syncAddress() {
        address.required = delivery.value === 'courier';
        address.parentElement.hidden = !address.required;
    }
    delivery.addEventListener('change', syncAddress);
    syncAddress();
}
</script>
</body></html>
