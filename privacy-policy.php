<?php
$notice = file_get_contents(__DIR__ . '/privacy-policy.txt');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Данные учебного проекта — Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .privacy-container { max-width: 860px; margin: 32px auto; padding: 28px; background: #fff; border-radius: 8px; }
        .privacy-container pre { white-space: pre-wrap; font: 16px/1.6 Arial, sans-serif; }
    </style>
</head>
<body>
    <main class="privacy-container">
        <pre><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></pre>
        <p><a href="privacy-policy.txt" download>Скачать текст</a> · <a href="index.php">На главную</a></p>
    </main>
</body>
</html>
