<?php
// Detail page for the educational cards stored in services.json.
$catalog = json_decode(file_get_contents(__DIR__ . '/services.json'), true);
$service = null;
foreach (($catalog['services'] ?? []) as $candidate) {
    if (($candidate['id'] ?? '') === $requestedId) {
        $service = $candidate;
        break;
    }
}

if ($service === null) {
    http_response_code(404);
}

function demo_detail_text($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$categoryPages = [
    'Гражданские дела' => 'civil-law.php',
    'Корпоративные услуги' => 'corporate-law.php',
    'Уголовные дела' => 'criminal-law.php',
    'Семейное право' => 'family-law.php',
    'Наследственное право' => 'inheritance-law.php',
    'Специализированные услуги' => 'practice-areas.php',
];
$backPage = $categoryPages[$service['category'] ?? ''] ?? 'catalog.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo demo_detail_text($service['title'] ?? 'Услуга не найдена'); ?> — учебный проект «Гестион»</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="main-container">
    <aside class="sidebar">
        <nav class="sidebar-menu">
            <a href="catalog.php" class="sidebar-item">Каталог</a>
            <a href="civil-law.php" class="sidebar-item">Гражданское право</a>
            <a href="corporate-law.php" class="sidebar-item">Корпоративное право</a>
            <a href="criminal-law.php" class="sidebar-item">Уголовное право</a>
            <a href="family-law.php" class="sidebar-item">Семейное право</a>
        </nav>
    </aside>
    <main class="content">
        <?php if ($service === null): ?>
            <h1 class="content-title">Услуга не найдена</h1>
            <p class="content-text">Такой карточки нет в учебном каталоге.</p>
            <a href="catalog.php" class="btn-primary">Вернуться в каталог</a>
        <?php else: ?>
            <h1 class="content-title"><?php echo demo_detail_text($service['title']); ?></h1>
            <div class="service-detail">
                <div class="service-image-container">
                    <img src="<?php echo demo_detail_text($service['image'] ?? 'assets/illustrations/legal-library.webp'); ?>"
                         alt="<?php echo demo_detail_text($service['title']); ?>" class="service-detail-image">
                </div>
                <div class="service-info">
                    <p class="service-price-tag"><?php echo demo_detail_text($service['price'] ?? ''); ?></p>
                    <p class="content-text"><?php echo demo_detail_text($service['description'] ?? ''); ?></p>
                    <?php if (!empty($service['fullDescription'])): ?>
                        <p class="service-full-description"><?php echo demo_detail_text($service['fullDescription']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($service['duration'])): ?>
                        <p class="content-text"><strong>Примерный срок:</strong> <?php echo demo_detail_text($service['duration']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php foreach (['whatsIncluded' => 'Состав услуги', 'features' => 'Варианты'] as $field => $heading): ?>
                <?php if (!empty($service[$field]) && is_array($service[$field])): ?>
                    <section class="list-column">
                        <h2 class="content-title"><?php echo demo_detail_text($heading); ?></h2>
                        <ul>
                            <?php foreach ($service[$field] as $item): ?>
                                <li><?php echo demo_detail_text($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>
            <p class="content-text"><a href="<?php echo demo_detail_text($backPage); ?>" class="btn-primary">Вернуться к разделу</a></p>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
