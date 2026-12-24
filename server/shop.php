<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
$user = currentUser($pdo);
$uid = $user['id_users'] ?? null;
const STATUSES = ['new'=>'Новый', 'processing'=>'В обработке', 'completed'=>'Выполнен', 'cancelled'=>'Отменён'];
const DELIVERY = ['pickup'=>'Самовывоз', 'courier'=>'Курьер'];
const PAYMENT = ['cash'=>'Наличными при получении', 'card'=>'Картой при получении'];

function queryShop(string $sql, array $params = []): PDOStatement
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function money($amount): string
{
    return number_format($amount, 2, ',', ' ') . ' ₽';
}

function tokenInput(): void
{
    echo '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}

function redirectShop(string $path, string $message = ''): never
{
    if ($message !== '') {
        $_SESSION['shop_message'] = $message;
    }
    header('Location: '.$path, true, 303);
    exit;
}

function showMessage(): void
{
    if (isset($_SESSION['shop_message'])) {
        echo '<p class="shop-message" role="status">'.escape($_SESSION['shop_message']).'</p>';
        unset($_SESSION['shop_message']);
    }
}

function basket(bool $lock = false): array
{
    global $uid;
    return queryShop('SELECT c.id_product, c.count, p.name, p.archived_at, p.price, p.price*c.count AS subtotal
        FROM shopping_cart c JOIN products p USING(id_product)
        WHERE c.id_users=? ORDER BY c.id_product'.($lock ? ' FOR UPDATE' : ''), [$uid])->fetchAll(PDO::FETCH_ASSOC);
}
