<?php
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — SoundWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a class="logo" href="index.html">
        <span>Sound</span>Wave
    </a>

    <nav class="nav">
        <a class="nav__link" href="index.html">Главная</a>
        <a class="nav__link nav__link--active" href="registration.php">Регистрация</a>
    </nav>
</header>

<main>
    <section class="section contact-section">
        <h1 class="section-title">Регистрация</h1>

        <div class="contact-info">
            <form class="feedback-form" action="server/register_user.php" method="post">
                <input type="tel" name="phone" placeholder="Номер телефона" required>

                <input type="password" name="password" placeholder="Пароль" required>

                <input type="password" name="password_repeat" placeholder="Повторите пароль" required>

                <button type="submit">Зарегистрироваться</button>
            </form>
        </div>
    </section>
</main>

</body>
</html>