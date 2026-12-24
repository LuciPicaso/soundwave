<?php
require_once __DIR__ . '/server/auth.php';
require_once __DIR__ . '/server/db.php';
requireAdmin($pdo);

$categoriesQuery = $pdo->query("SELECT id_category, name FROM categories");
$categories = $categoriesQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Добавление товара — SoundWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a class="logo" href="index.html">
        <span>Sound</span>Wave
    </a>

    <nav class="nav">
        <a class="nav__link" href="account.php">Кабинет</a>
        <a class="nav__link" href="index.html">Главная</a>
        <a class="nav__link nav__link--active" href="admin_products.php">Добавить товар</a>
    </nav>
</header>

<main>
    <section class="section contact-section">
        <h1 class="section-title">Добавление товара</h1>

        <div class="contact-info">
            <form class="feedback-form" action="server/upload_product.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <input type="text" name="name" aria-label="Название товара" placeholder="Название товара" required>

                <textarea name="description" aria-label="Описание товара" placeholder="Описание товара" required></textarea>

                <input type="number" name="price" aria-label="Цена товара" placeholder="Цена товара" step="0.01" required>

                <select aria-label="Категория" name="category_id" required>
                    <option value="">Выберите категорию</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id_category']; ?>">
                            <?= htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="file" aria-label="Фото товара" name="image" accept=".jpg,.jpeg,.png,.webp" required>

                <button type="submit">Добавить товар</button>
            </form>
        </div>
    </section>
</main>

</body>
</html>
