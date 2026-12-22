<?php
// upload_image.php
if (getenv('GESTION_LAW_ENABLE_ADMIN') !== '1') {
    http_response_code(403);
    exit('Image upload is disabled in the educational demo.');
}
require_once __DIR__ . '/db.php';
session_start();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message   = '';

if ($productId <= 0) {
    die('Неверный ID услуги.');
}

$sql  = "SELECT id, name FROM product WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $productId);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    die('Услуга не найдена.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Ошибка загрузки файла.';
    } else {
        $tmpPath = $_FILES['image_file']['tmp_name'];
        $size    = $_FILES['image_file']['size'];
        $type    = $_FILES['image_file']['type'];

        if ($size > 5 * 1024 * 1024) {
            $message = 'Файл слишком большой (максимум 5 МБ).';
        } else {

            // if (!in_array($type, ['image/jpeg','image/png','image/gif'])) { ... }

            $imgData = file_get_contents($tmpPath);

            $sql  = "UPDATE product
                     SET image_blob = ?, image = NULL
                     WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                $message = 'Ошибка подготовки запроса.';
            } else {

                mysqli_stmt_bind_param($stmt, "si", $imgData, $productId);
                if (mysqli_stmt_execute($stmt)) {
                    $message = 'Изображение успешно обновлено.';
                } else {
                    $message = 'Ошибка при сохранении изображения в БД.';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Загрузка изображения для услуги</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-page">
<?php include 'header.php'; ?>

<main class="main-content">
    <div class="main-container">
        <section class="content">
            <h1 class="content-title">
                Загрузка изображения для услуги:
                «<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>»
            </h1>

            <?php if ($message): ?>
                <div class="<?php echo (mb_strpos($message, 'успешно') !== false) ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="auth-form">
                <label class="form-label">Выберите файл изображения (JPEG/PNG):</label>
                <input type="file" name="image_file" class="form-control" required>

                <button type="submit" class="primary-button">
                    Загрузить
                </button>
            </form>

            <p style="margin-top:15px;">
                <a href="catalog.php" class="service-link">Вернуться в каталог</a>
            </p>
        </section>
    </div>
</main>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
</footer>

</body>
</html>
