<?php
require __DIR__.'/server/shop.php';
$count = $user ? array_sum(array_column(basket(), 'count')) : 0;
$category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$products = queryShop('SELECT id_product, name, image, price FROM products WHERE price>0'
    .($category ? ' AND id_category=?' : '').' ORDER BY id_product', $category ? [$category] : []);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoundWave — магазин музыкальных инструментов</title>
    <link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/shop.css">
</head>
<body>

<header class="header">
    <a class="logo" href="index.php">
        <span>Sound</span>Wave
    </a>

    <form class="search" action="#" method="get">
        <input type="text" id="searchInput" placeholder="Поиск товаров...">
        <button type="submit" aria-label="Поиск">🔍</button>
    </form>

    <nav class="nav">
        <a class="nav__link nav__link--active" href="index.php">Главная</a>
        <a class="nav__link" href="index.php#catalog">Каталог</a>
        <a class="nav__link" href="#promotions">Акции</a>
        <a class="nav__link" href="#news">Новости</a>
        <a class="nav__link" href="contact.html">Контакты</a>
        <a class="nav__link" href="account.php">Кабинет</a>
    </nav>

    <a class="buy" id="cartButton" href="cart.php">Корзина (<?= $count ?>)</a>
</header>

<main>
    <h1 class="visually-hidden">SoundWave — магазин музыкальных инструментов</h1>

    <div class="hero">
        <button class="slider-btn slider-btn--left" type="button">&lt;</button>

        <div class="hero-card hero-card--side">
            <img src="assets/images/banner-keys.png" alt="Новая коллекция клавишных инструментов">
        </div>

        <div class="hero-card hero-card--main">
            <img src="assets/images/hero-main.png" alt="Музыкальные инструменты для каждого">
        </div>

        <div class="hero-card hero-card--side">
            <img src="assets/images/banner-guitar.png" alt="Скидки на электрогитары">
        </div>

        <button class="slider-btn slider-btn--right" type="button">&gt;</button>
    </div>

    <section class="section bestsellers" id="catalog">
        <h2 class="section-title">Каталог</h2>
        <?php if ($category): ?><p><a href="index.php#catalog">← Все товары</a></p><?php endif ?>
        <div class="product-strip">
        <?php foreach ($products as $product):
            $file = basename($product['image'] ?? '');
            $path = is_file(__DIR__.'/assets/product_images/'.$file) ? 'assets/product_images/' : 'assets/images/';
        ?>
            <article class="product-card">
                <button class="favorite-btn" type="button" aria-label="В избранное">♡</button>
                <?php if ($file && is_file(__DIR__.'/'.$path.$file)): ?>
                    <img loading="lazy" src="<?= $path.rawurlencode($file) ?>" alt="<?= escape($product['name']) ?>">
                <?php endif ?>
                <h3><?= escape($product['name']) ?></h3>
                <strong><?= money($product['price']) ?></strong>
                <?php if ($user): ?>
                    <form method="post" action="cart.php">
                        <?php tokenInput(); ?>
                        <input type="hidden" name="product" value="<?= $product['id_product'] ?>">
                        <button class="buy" name="action" value="add">В корзину</button>
                    </form>
                <?php else: ?>
                    <a class="buy" href="login.php">Войти для покупки</a>
                <?php endif ?>
            </article>
        <?php endforeach ?>
        </div>
    </section>
    <section class="section catalog" id="categories">
        <h2 class="section-title">Категории</h2>

        <div class="category-list">
            <?php
            $images = [1=>'category-guitar', 2=>'category-piano', 3=>'category-drums', 6=>'product-sticks'];
            $categories = queryShop('SELECT DISTINCT c.id_category, c.name FROM categories c
                JOIN products p USING(id_category) WHERE p.price > 0 ORDER BY c.id_category');
            foreach ($categories as $row):
                $categoryId = (int)$row['id_category'];
            ?>
            <a class="category-card" href="?category=<?= $categoryId ?>#catalog">
                <?php if (isset($images[$categoryId])): ?>
                <img loading="lazy" src="assets/images/<?= $images[$categoryId] ?>.png" alt="">
                <?php endif ?>
                <h3><?= escape($row['name']) ?></h3>
            </a>
            <?php endforeach ?>
        </div>
    </section>

    <section class="section promotions" id="promotions">
        <h2 class="section-title">Акции</h2>

        <div class="promo-grid">
            <a class="promo-card" href="#">
                <img src="assets/images/promo-1.png" alt="Скидка на чехлы для гитар">
            </a>

            <a class="promo-card" href="#">
                <img src="assets/images/promo-2.png" alt="Скидки на хиты">
            </a>

            <a class="promo-card" href="#">
                <img src="assets/images/promo-3.png" alt="Летняя распродажа">
            </a>

            <a class="promo-card" href="#">
                <img src="assets/images/promo-2.png" alt="Скидки на музыкальные инструменты">
            </a>

            <a class="promo-card" href="#">
                <img src="assets/images/promo-3.png" alt="Большая распродажа">
            </a>

            <a class="promo-card" href="#">
                <img src="assets/images/promo-1.png" alt="Скидка на аксессуары">
            </a>
        </div>
    </section>

    <section class="section news" id="news">
        <h2 class="section-title">Новости</h2>

        <div class="news-grid">
            <article class="news-card">
                <img src="assets/images/news-1.png" alt="Музыкальный онлайн-курс">
                <div class="news-card__body">
                    <h3>Новый онлайн-курс «Пишем песни при помощи нейросетей»</h3>
                    <time datetime="2025-03-06">06.03.2025</time>
                </div>
            </article>

            <article class="news-card">
                <img src="assets/images/news-2.png" alt="Музыкальные контроллеры">
                <div class="news-card__body">
                    <h3>Контроллеры AKAI, KORG, Novation, Nektar и M-Audio</h3>
                    <time datetime="2025-03-04">04.03.2025</time>
                </div>
            </article>

            <article class="news-card">
                <img src="assets/images/news-3.png" alt="Новые электрогитары">
                <div class="news-card__body">
                    <h3>Новые электрогитары ROCKDALE — более 20 новинок</h3>
                    <time datetime="2025-03-01">01.03.2025</time>
                </div>
            </article>
        </div>
    </section>
</main>

<footer class="footer">
    <a class="logo footer__logo" href="index.php">
        <span>Sound</span>Wave
    </a>

    <nav class="footer-nav">
        <a href="index.php">Главная</a>
        <a href="index.php#catalog">Каталог</a>
        <a href="#promotions">Акции</a>
        <a href="#news">Новости</a>
        <a href="contact.html">Контакты</a>
    </nav>

    <p>© 2026 SoundWave. Магазин музыкальных инструментов.</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
