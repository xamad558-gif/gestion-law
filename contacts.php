<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
   <?php include 'header.php'; ?>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Left Sidebar -->
        <aside class="sidebar">
            <nav class="sidebar-menu">

                <a href="practice-areas.php" class="sidebar-item">Области практики</a>
                <a href="team.php" class="sidebar-item">Наша команда</a>
                <a href="history.php" class="sidebar-item">История компании</a>
                <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
                <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="content">
            <h2 class="content-title">Обратная связь</h2>

            <div class="contact-section" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0;">
                <!-- Форма обратной связи -->
                <div class="contact-form">
                    <p class="demo-banner">Учебная форма: сообщение не отправляется. Не вводите реальные данные.</p>
                    <form onsubmit="event.preventDefault(); alert('Учебный макет: сообщение не отправлено.');">
                        <div class="form-group">
                            <label class="form-label">Имя *</label>
                            <input type="text" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Тема обращения *</label>
                            <select class="form-input" required>
                                <option value="">Выберите тему</option>
                                <option value="civil">Гражданское право</option>
                                <option value="corporate">Корпоративное право</option>
                                <option value="criminal">Уголовное право</option>
                                <option value="realestate">Недвижимость</option>
                                <option value="intellectual">Интеллектуальная собственность</option>
                                <option value="other">Другое</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Сообщение *</label>
                            <textarea class="form-textarea" required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <input type="checkbox" required>
                                Я использую вымышленные данные
                            </label>
                        </div>

                        <button type="submit" class="submit-button" style="background-color: #3498db; color: white; padding: 12px 30px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; transition: background-color 0.3s ease;">Проверить форму</button>
                    </form>
                </div>

                <aside class="contact-info">
                    <h3 class="content-title">Полезные ссылки</h3>
                    <p class="content-text"><a href="faq.php">Частые вопросы</a></p>
                    <p class="content-text"><a href="catalog.php">Каталог услуг</a></p>
                    <p class="content-text"><a href="privacy-policy.php">Обработка данных</a></p>
                </aside>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
    <p>
        <a href="#" onclick="openPrivacy(); return false;">Политика конфиденциальности</a>
        &nbsp;|&nbsp;
        <a href="privacy-policy.txt" download>Скачать политику</a>
    </p>
</footer>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Карта инициализирована');

            const currentPage = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                }
            });
            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                }
            });
        });
    </script>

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
