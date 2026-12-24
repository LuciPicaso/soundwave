<?php
require __DIR__.'/server/shop.php';
requireAdmin($pdo);
$categories = queryShop('SELECT id_category, name FROM categories ORDER BY name')->fetchAll();
$id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$product = $id ? queryShop('SELECT * FROM products WHERE id_product=?', [$id])->fetch() : null;
if ($id && !$product) {
    redirectShop('admin_products.php', 'Товар не найден.');
}
$archive = isset($_GET['archive']);
$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$where = $archive ? 'p.archived_at IS NOT NULL' : 'p.archived_at IS NULL';
$params = [];
if ($category) {
    $where .= ' AND p.id_category=?';
    $params[] = $category;
}
if ($search !== '') {
    $where .= ' AND LOCATE(?, p.name)>0';
    $params[] = $search;
}
$products = queryShop("SELECT p.*, c.name AS category FROM products p JOIN categories c USING(id_category)
    WHERE $where ORDER BY id_product DESC", $params)->fetchAll();
?>
<!doctype html>
<html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Управление товарами — SoundWave</title>
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/shop.css">
<script src="js/toast.js" defer></script>
</head><body>
<main class="shop">
<nav><a href="account.php">← Кабинет</a> · <a href="admin_orders.php">Заказы</a> · <a href="index.php#catalog">На сайт</a></nav>
<h1>Товары</h1>
<?php showMessage(); ?>
<details class="shop-box" <?= $product ? 'open' : '' ?>>
<summary><?= $product ? 'Изменить товар' : 'Добавить товар' ?></summary>
<form method="post" class="editor" enctype="multipart/form-data" action="server/upload_product.php">
    <?php tokenInput(); ?>
    <input type="hidden" name="action" value="<?= $product ? 'edit' : 'create' ?>">
    <input type="hidden" name="product" value="<?= (int)$id ?>">
    <label>Название <input name="name" maxlength="150" value="<?= escape($product['name'] ?? '') ?>" required></label>
    <label>Категория <select name="category_id" required>
        <option value="">Выберите категорию</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id_category'] ?>" <?= ($product['id_category'] ?? null)==$c['id_category'] ? 'selected' : '' ?>><?= escape($c['name']) ?></option>
        <?php endforeach ?>
    </select></label>
    <label>Цена, ₽ <input name="price" type="number" step="0.01" min="0.01" max="99999999.99" value="<?= escape($product['price'] ?? '') ?>" required></label>
    <label>Описание <textarea name="description" rows="3" maxlength="4000"><?= escape($product['description'] ?? '') ?></textarea></label>
    <label>Фото · JPG, PNG или WebP до 5 МБ
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $product ? '' : 'required' ?>>
    </label>
    <button>Сохранить товар</button> <a href="admin_products.php">Отмена</a>
</form>
</details>
<nav class="filters">
    <a href="admin_products.php" <?= !$archive ? 'aria-current="page"' : '' ?>>В продаже</a>
    <a href="?archive=1" <?= $archive ? 'aria-current="page"' : '' ?>>Архив</a>
</nav>
<form method="get" class="shop-box">
    <?php if ($archive): ?><input type="hidden" name="archive" value="1"><?php endif ?>
    <label>Поиск <input type="search" name="q" value="<?= escape($search) ?>"></label>
    <label>Категория <select name="category">
        <option value="">Все категории</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id_category'] ?>" <?= $category==$c['id_category'] ? 'selected' : '' ?>><?= escape($c['name']) ?></option>
        <?php endforeach ?>
    </select></label>
    <button>Показать</button>
</form>
<p>Найдено товаров — <?= count($products) ?></p>
<?php foreach ($products as $item): ?>
<article class="shop-box">
    <h2><?= escape($item['name']) ?></h2>
    <p><?= escape($item['category']) ?> · <?= money($item['price']) ?></p>
    <form method="post" action="server/upload_product.php">
        <?php tokenInput(); ?>
        <input type="hidden" name="product" value="<?= $item['id_product'] ?>">
        <button name="action" value="<?= $archive ? 'restore' : 'archive' ?>"><?= $archive ? 'Вернуть в продажу' : 'В архив' ?></button>
        <a href="?edit=<?= $item['id_product'] ?>">Изменить</a>
    </form>
</article>
<?php endforeach ?>
</main></body></html>
