<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentUserId = null;
if (isset($_SESSION['user_id'])) {
    $currentUserId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $currentUserId = (int)$_SESSION['user']['id'];
}
$isLogged = $currentUserId !== null;

if (!$isLogged) {
    header("Location: login.php?msg=login_required");
    exit;
}

$userId = $currentUserId;

$sqlUser = "SELECT id, name, email, telephon, created_at FROM users WHERE id = {$userId} LIMIT 1";
$resUser = mysqli_query($conn, $sqlUser);
$user    = $resUser ? mysqli_fetch_assoc($resUser) : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-logged="1">
    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="main-container">
            <section class="content">
                <h1 class="content-title">Личный кабинет</h1>

                <?php if (!$user): ?>
                    <p>Не удалось загрузить данные пользователя.</p>
                <?php else: ?>
                    <div class="info-box" style="background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;">
                        <h3 style="margin-bottom:10px;">Ваши данные</h3>
                        <p><b>ID:</b> <?php echo $user['id']; ?></p>
                        <p><b>Имя:</b> <?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><b>E-mail:</b> <?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><b>Телефон:</b> <?php echo htmlspecialchars($user['telephon'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php if (!empty($user['created_at'])): ?>
                            <p><b>Дата регистрации:</b> <?php echo htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <a href="cart.php" class="btn-primary">Моя корзина</a>
                        <a href="catalog.php" class="btn-secondary">Каталог услуг</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
        <p>
            <a href="#" onclick="openPrivacy(); return false;">Политика конфиденциальности</a>
            &nbsp;|&nbsp;
            <a href="privacy-policy.txt" download>Скачать политику</a>
        </p>
    </footer>

    <script src="cart.js"></script>
    <script>
        function openPrivacy() {
            window.open(
                'privacy-policy.php',
                'privacy_window',
                'width=900,height=600,resizable=1,scrollbars=1'
            );
        }
    </script>
</body>
</html>
