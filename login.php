<?php
// login.php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный e-mail.';
    }

    if ($password === '') {
        $errors[] = 'Укажите пароль.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, telephon, email, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Неверный e-mail или пароль.';
        } else {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'name'     => $user['name'],
                'telephon' => $user['telephon'],
                'email'    => $user['email'],
            ];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
<div class="demo-banner" role="note">Учебный проект. Используйте только вымышленные данные; юридические услуги не оказываются.</div>
<header class="header">
    <div class="header-container">
        <div class="logo">
            <i class="fas fa-balance-scale logo-icon"></i>
            <div class="logo-text">Гестион - Юридическая компания</div>
        </div>
    </div>
</header>

<nav class="nav-menu">
    <div class="nav-container">
        <a href="index.php" class="nav-item">Главная</a>
        <a href="about.php" class="nav-item">О компании</a>
        <a href="catalog.php" class="nav-item">Каталог</a>
        <a href="practice-areas.php" class="nav-item">Области практики</a>
        <a href="team.php" class="nav-item">Сотрудники</a>
        <a href="contacts.php" class="nav-item">Контакты</a>
        <a href="guestbook.php" class="nav-item">Отзывы</a>
    </div>
</nav>

<div class="main-container">
    <main class="content">
        <h1>Вход</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <?php foreach ($errors as $err): ?>
                    <div><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>

            <label class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" required>

            <button type="submit" class="primary-button">Войти</button>

            <div class="auth-links">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
            </div>
        </form>
    </main>
</div>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
    <p>
        <a href="#" onclick="openPrivacy(); return false;">Политика конфиденциальности</a>
        &nbsp;|&nbsp;
        <a href="privacy-policy.txt" download>Скачать политику</a>
    </p>
</footer>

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
