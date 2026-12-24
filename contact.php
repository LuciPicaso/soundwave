<?php require __DIR__.'/server/shop.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — SoundWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a class="logo" href="index.php">
        <span>Sound</span>Wave
    </a>

    <nav class="nav">
        <a class="nav__link" href="index.php">Главная</a>
        <a class="nav__link" href="index.php#catalog">Каталог</a>
        <a class="nav__link" href="index.php#promotions">Акции</a>
        <a class="nav__link" href="index.php#news">Новости</a>
        <a class="nav__link nav__link--active" href="contact.html">Контакты</a>
        <a class="nav__link" href="account.php">Кабинет</a>
    </nav>

    <a class="nav__link" href="cart.php">Корзина</a>
</header>

<main>
    <section class="section contact-section">
        <h1 class="section-title">Контакты</h1>

        <div class="contact-layout">
            <div class="contact-map">
                <iframe
                    src="https://yandex.ru/map-widget/v1/?ll=37.617700%2C55.755800&z=11"
                    title="Карта расположения магазина SoundWave"
                    loading="lazy">
                </iframe>
            </div>

            <div class="contact-info">
                <h2>SoundWave</h2>
                <p><strong>Адрес:</strong> г. Москва, ул. Музыкальная, д. 12</p>
                <p><strong>Телефон:</strong> +7 (999) 123-45-67</p>
                <p><strong>Email:</strong> info@soundwave.ru</p>
                <p><strong>График работы:</strong> Пн–Вс: 10:00–22:00</p>

                <?php showMessage(); ?>
                <form class="feedback-form" id="feedbackForm" action="server/save_feedback.php" method="post">
                    <?php tokenInput(); ?>
                    <input type="text" name="name" minlength="2" maxlength="100" aria-label="Ваше имя" placeholder="Ваше имя" required>
                    <input type="tel" name="phone" maxlength="30" aria-label="Номер телефона" placeholder="Номер телефона" required>
                    <textarea name="message" minlength="5" maxlength="4000" aria-label="Сообщение" placeholder="Сообщение" required></textarea>
                    <button type="submit">Отправить</button>
                </form>
            </div>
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
        <a href="index.php#promotions">Акции</a>
        <a href="index.php#news">Новости</a>
        <a href="contact.html">Контакты</a>
    </nav>

    <p>© 2026 SoundWave. Магазин музыкальных инструментов.</p>
</footer>

<script src="js/toast.js"></script>
</body>
</html>
