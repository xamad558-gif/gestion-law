<?php
require_once 'db.php';

$sql = "SELECT id, name, email, service_type, rating, recommend, visit_date, message, created_at
        FROM guestbook_entries
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="main-container">
    <aside class="sidebar">
        <nav class="sidebar-menu">

            <a href="practice-areas.php" class="sidebar-item">Области практики</a>
            <a href="team.php" class="sidebar-item">Наша команда</a>
            <a href="history.php" class="sidebar-item">История компании</a>
            <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
            <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
        </nav>
    </aside>

    <main class="content">
        <h1>Гостевая книга</h1>
        <p>Оставьте, пожалуйста, ваш отзыв о работе нашей юридической компании.</p>

        <div id="alert-container">
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="alert-success">Спасибо! Ваш отзыв успешно отправлен.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 1): ?>
                <div class="alert-error">Пожалуйста, заполните обязательные поля: имя и отзыв.</div>
            <?php endif; ?>
        </div>

        <form id="guestbookForm" class="guestbook-form" action="guestbook_save.php" method="post">
            <label class="form-label">Имя *</label>
            <input type="text" name="name" class="form-control" required>

            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control">

            <label class="form-label">Тип услуги</label>
            <select name="service_type" class="form-control">
                <option value="">Выберите услугу</option>
                <option value="Гражданские дела">Гражданские дела</option>
                <option value="Семейные споры">Семейные споры</option>
                <option value="Корпоративное право">Корпоративное право</option>
                <option value="Уголовные дела">Уголовные дела</option>
            </select>

            <label class="form-label">Оценка обслуживания</label>
            <div class="rating-group">
                <label class="rating-label">
                    <input type="radio" name="rating" value="1"> 1
                </label>
                <label class="rating-label">
                    <input type="radio" name="rating" value="2"> 2
                </label>
                <label class="rating-label">
                    <input type="radio" name="rating" value="3"> 3
                </label>
                <label class="rating-label">
                    <input type="radio" name="rating" value="4"> 4
                </label>
                <label class="rating-label">
                    <input type="radio" name="rating" value="5"> 5
                </label>
            </div>

            <label class="form-label">
                <input type="checkbox" name="recommend">
                Порекомендовали бы вы нас друзьям?
            </label>

            <label class="form-label">Дата обращения</label>
            <input type="date" name="visit_date" class="form-control">

            <label class="form-label">Ваш отзыв *</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>

            <button type="submit" class="primary-button" style="margin-top: 15px;">Отправить</button>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Отзывы клиентов</h2>
        <div id="guestbookList" class="guestbook-list">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="guestbook-item">
                        <div class="guestbook-header">
                            <strong><?php echo htmlspecialchars($row['name']); ?></strong>

                            <?php if (!empty($row['service_type'])): ?>
                                <span class="guestbook-tag">
                                    <?php echo htmlspecialchars($row['service_type']); ?>
                                </span>
                            <?php endif; ?>

                            <?php if (!is_null($row['rating'])): ?>
                                <span class="guestbook-rating">
                                    Оценка: <?php echo (int)$row['rating']; ?>/5
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="guestbook-meta">
                            <?php if (!empty($row['visit_date'])): ?>
                                <span>Дата обращения: <?php echo htmlspecialchars($row['visit_date']); ?></span>
                            <?php endif; ?>

                            <?php if (!empty($row['created_at'])): ?>
                                <span>Отзыв оставлен: <?php echo htmlspecialchars($row['created_at']); ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="guestbook-message">
                            <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                        </p>

                        <?php if (!is_null($row['recommend'])): ?>
                            <div class="guestbook-recommend">
                                Рекомендация: <?php echo $row['recommend'] ? 'Да' : 'Нет'; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Пока нет отзывов. Вы можете стать первым!</p>
            <?php endif; ?>
        </div>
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
document.addEventListener('DOMContentLoaded', function () {
    // Active nav / sidebar
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';

    document.querySelectorAll('.nav-item').forEach(item => {
        if (item.getAttribute('href') === currentPage) {
            item.classList.add('active');
        }
    });

    document.querySelectorAll('.sidebar-item').forEach(item => {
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
</html>
