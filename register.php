<?php
// register.php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && getenv('GESTION_LAW_ENABLE_WRITES') !== '1') {
    http_response_code(403);
    exit('Учебный макет: регистрация отключена. Не вводите реальные данные.');
}
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name             = trim($_POST['name'] ?? '');
    $telephon         = trim($_POST['telephon'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $agree_processing = isset($_POST['agree_processing']);
    $agree_policy     = isset($_POST['agree_policy']);

    if ($telephon === '') {
        $errors[] = 'Пожалуйста, укажите телефонный номер.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный e-mail.';
    }

    if ($password === '') {
        $errors[] = 'Пожалуйста, укажите пароль.';
    } elseif ($password !== $password_confirm) {
        $errors[] = 'Пароль и подтверждение не совпадают.';
    }

    if (!$agree_processing) {
        $errors[] = 'Необходимо согласиться на обработку персональных данных.';
    }

    if (!$agree_policy) {
        $errors[] = 'Необходимо согласиться с политикой обработки персональных данных.';
    }

    if (empty($errors)) {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = 'Пользователь с таким e-mail уже зарегистрирован.';
        } else {
            $stmt->close();

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (name, telephon, email, password_hash)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("ssss", $name, $telephon, $email, $password_hash);

            if ($stmt->execute()) {
                $success = 'Регистрация выполнена успешно! Теперь вы можете войти.';
            } else {
                $errors[] = 'Ошибка при сохранении данных. Попробуйте позже.';
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-page .auth-form {
            max-width: 400px;
        }
        .auth-page .auth-form .form-control {
            width: 100%;
            margin-bottom: 10px;
            padding: 6px 8px;
            box-sizing: border-box;
        }
        .auth-page .form-label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        .auth-page .primary-button {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        .auth-page .auth-links {
            margin-top: 10px;
            font-size: 14px;
        }
        .auth-page .alert-error,
        .auth-page .alert-success {
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 4px;
            font-size: 14px;
        }
        .auth-page .alert-error {
            background-color: #ffe6e6;
            border: 1px solid #ff7b7b;
        }
        .auth-page .alert-success {
            background-color: #e6ffe6;
            border: 1px solid #66cc66;
        }
        .auth-page .form-checkbox {
            margin-top: 8px;
            font-size: 14px;
        }
        .auth-page .form-checkbox label {
            cursor: pointer;
        }
        .auth-page .form-checkbox input[type="checkbox"] {
            margin-right: 6px;
        }
    </style>
</head>
<body class="auth-page">
<div class="demo-banner" role="note">Учебный проект. Используйте только вымышленные данные; юридические услуги не оказываются.</div>
<header class="header">
    <div class="header-container">
        <div class="logo">
            <i class="fas fa-balance-scale logo-icon"></i>
            <div class="logo-text">Гестион - Юридическая компания</div>
        </div>
        <div class="login-form">
            <?php if (!empty($_SESSION['user'])): ?>
                <div style="color:#fff;font-size:14px;">
                    Вы вошли как: <?php echo htmlspecialchars($_SESSION['user']['email'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php else: ?>
                <div id="authStatus" style="font-size: 14px; color: #fff;">
                    Вы не авторизованы
                </div>
            <?php endif; ?>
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

        <div class="nav-search">
            <form name="searchForm" method="get" action="search.php" style="display: flex; gap: 5px;">
                <input type="search"
                       name="q"
                       class="nav-search-input"
                       placeholder="Поиск услуг...">
                <button type="submit" class="nav-search-button">Найти</button>
            </form>
        </div>
    </div>
</nav>

<div class="main-container">
    <aside class="sidebar">
        <nav class="sidebar-menu">
            <a href="catalog.php" class="sidebar-item">Каталог услуг</a>
            <a href="practice-areas.php" class="sidebar-item">Области практики</a>
            <a href="team.php" class="sidebar-item">Наша команда</a>
            <a href="history.php" class="sidebar-item">История компании</a>
            <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
            <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Регистрация</h1>
        <p>Пожалуйста, заполните форму для регистрации на сайте.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <?php foreach ($errors as $err): ?>
                    <div><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-success">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" class="auth-form" method="post" action="register.php">
            <label class="form-label">Имя</label>
            <input type="text" name="name" class="form-control" placeholder="Ваше имя"
                   value="<?php echo htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8'); ?>">

            <label class="form-label">Телефон *</label>
            <input type="tel" name="telephon" class="form-control" placeholder="+7 - 000 - 111- 222"
                   required value="<?php echo htmlspecialchars($telephon ?? '', ENT_QUOTES, 'UTF-8'); ?>">

            <label class="form-label">E-mail *</label>
            <input type="email" name="email" class="form-control" placeholder="example@mail.ru"
                   required value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>">

            <label class="form-label">Пароль *</label>
            <input type="password" name="password" class="form-control" required>

            <label class="form-label">Подтверждение пароля *</label>
            <input type="password" name="password_confirm" class="form-control" required>

            <div class="form-checkbox">
                <label>
                    <input type="checkbox" name="agree_processing" <?php if (!empty($agree_processing)) echo 'checked'; ?>>
                    Согласен на обработку персональных данных.
                </label>
            </div>

            <div class="form-checkbox">
                <label>
                    <input type="checkbox" name="agree_policy" <?php if (!empty($agree_policy)) echo 'checked'; ?>>
                    Согласен с
                    <a href="privacy-policy.php" target="_blank">
                        политикой обработки персональных данных
                    </a>.
                </label>
            </div>

            <button type="submit" class="primary-button">Зарегистрироваться</button>

            <div class="auth-links">
                Уже есть аккаунт? <a href="login.php">Войти</a>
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
