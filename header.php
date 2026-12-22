<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUser = $_SESSION['user'] ?? null;
?>

<header class="header">
    <div class="header-container">
        <div class="logo">
            <i class="fas fa-balance-scale logo-icon"></i>
            <div class="logo-text">Гестион</div>
        </div>

        <div class="login-form">
            <?php if ($currentUser): ?>
                <div class="login-row">
                    <span style="color:#fff;font-size:14px;">
                        Вы вошли как: <?php echo htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <div class="login-buttons">
                    <a class="login-button" href="account.php">Личный кабинет</a>
                    <form method="post" action="logout.php">
                        <button type="submit" class="login-button">Выйти</button>
                    </form>
                </div>
            <?php else: ?>
                <form method="post" action="login.php" style="display:flex; gap:5px; align-items:center;">
                    <input type="email"
                           name="email"
                           class="login-input"
                           placeholder="E-mail">
                    <input type="password"
                           name="password"
                           class="login-input"
                           placeholder="Пароль">
                    <div class="login-buttons">
                        <button type="submit"
                                class="login-button">
                            Войти
                        </button>
                        <button type="button"
                                class="register-button"
                                onclick="window.location.href='register.php'">
                            Регистрация
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="demo-banner" role="note">
    Учебный проект. Все сведения вымышлены. Юридические услуги не оказываются. Не вводите персональные данные.
</div>

<nav class="nav-menu">
    <div class="nav-container">
        <a href="index.php" class="nav-item">Главная</a>
        <a href="about.php" class="nav-item">О компании</a>
        <a href="catalog.php" class="nav-item">Каталог</a>
        <a href="practice-areas.php" class="nav-item">Области практики</a>
        <a href="team.php" class="nav-item">Сотрудники</a>
        <a href="contacts.php" class="nav-item">Контакты</a>
        <a href="guestbook.php" class="nav-item">Отзывы</a>

        <div class="nav-search">
            <form name="searchForm" method="get" action="search.php" style="display: flex; gap: 5px;">
                <input type="search" name="q" class="nav-search-input" placeholder="Поиск услуг...">
                <button type="submit" class="nav-search-button">Найти</button>
            </form>
        </div>
    </div>
</nav>
