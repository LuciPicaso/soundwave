<?php
if (!isset($user, $pdo, $adminView)) {
    http_response_code(404);
    exit;
}
if ($adminView) {
    requireAdmin($pdo);
}
$where = $adminView ? '' : ' WHERE o.id_users=?';
$params = $adminView ? [] : [$user['id_users']];
$limit = '';
if ($adminView) {
    if ($filter !== '') {
        $where = ' WHERE o.order_status=?';
        $params[] = $filter;
    }
    $perPage = 4;
    $total = (int)queryShop('SELECT COUNT(*) FROM orders o'.$where, $params)->fetchColumn();
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min($pages, $page);
    $offset = ($page - 1) * $perPage;
    $limit = " LIMIT $perPage OFFSET $offset";
}
$orders = queryShop('SELECT o.*, u.login FROM orders o JOIN users u USING(id_users)'
    .$where.' ORDER BY o.id_order DESC'.$limit, $params)->fetchAll(PDO::FETCH_ASSOC);
$itemsByOrder = [];
if ($orders) {
    $ids = array_column($orders, 'id_order');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $items = queryShop("SELECT id_order, product_name, quantity, unit_price, quantity*unit_price AS subtotal
        FROM order_items WHERE id_order IN ($placeholders) ORDER BY id_order, id_product", $ids);
    foreach ($items as $item) {
        $itemsByOrder[$item['id_order']][] = $item;
    }
}
showMessage();
if (!$orders) {
    echo '<p>Заказов пока нет.</p>';
}
foreach ($orders as $order):
    $id = $order['id_order'];
    $lines = $itemsByOrder[$id] ?? [];
?>
<article class="shop-box">
    <h3>Заказ №<?= $id ?> · <?= STATUSES[$order['order_status']] ?></h3>
    <p><?= escape($order['created_at']) ?> <?= $adminView ? ' · '.escape($order['login'] ?? '') : '' ?></p>
    <?php foreach ($lines as $line): ?>
        <p><?= escape($line['product_name']) ?> · <?= $line['quantity'] ?> × <?= money($line['unit_price']) ?></p>
    <?php endforeach ?>
    <strong>Итого <?= money(array_sum(array_column($lines,'subtotal'))) ?></strong>
    <p><?= DELIVERY[$order['delivery']] ?> <?= escape($order['delivery_address'] ?? '') ?></p>
    <p><?= PAYMENT[$order['payment']] ?></p>
    <?php if ($adminView): ?>
    <form method="post">
        <?php tokenInput(); ?>
        <input type="hidden" name="order" value="<?= $id ?>">
        <label>Статус <select name="status">
            <?php foreach (STATUSES as $key=>$label): ?>
                <option value="<?= $key ?>" <?= $order['order_status']===$key ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach ?>
        </select></label>
        <button>Сохранить</button>
    </form>
    <?php endif ?>
</article>
<?php endforeach ?>
