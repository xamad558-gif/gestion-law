<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>История компании - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <div class="history-header">
                <div>
                    <h2 class="content-title">История компании "Гестион"</h2>
                    <p class="content-text">
                        Это вымышленная история компании для учебного макета. Даты, офисы, награды и результаты ниже не описывают реальные события.
                    </p>
                    <div class="action-buttons">
                        <a href="about.php" class="btn-primary">О компании</a>
                        <a href="team.php" class="btn-primary">Наша команда</a>
                    </div>
                </div>
                <img src="assets/illustrations/history.webp"
                     alt="История компании" class="history-image">
            </div>

            <!-- Основные вехи -->
            <div class="milestones-section">
                <h3 class="content-title">Вымышленные вехи развития</h3>

                <div class="timeline">
                    <!-- Веха 1 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2005</div>
                        <div class="timeline-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Основание компании</h4>
                            <p>Создание юридической компании "Гестион". Начало работы с корпоративными клиентами и первые успешные дела в сфере гражданского права.</p>
                        </div>
                    </div>

                    <!-- Веха 2 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2008</div>
                        <div class="timeline-icon">
                            <i class="fas fa-expand"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Расширение практики</h4>
                            <p>Открытие нового офиса в центре Москвы. Расширение команды до 10 юристов. Начало работы в сфере уголовного права.</p>
                        </div>
                    </div>

                    <!-- Веха 3 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2012</div>
                        <div class="timeline-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Международное признание</h4>
                            <p>Выход на международный уровень. Начало работы с иностранными клиентами. Участие в международных юридических конференциях.</p>
                        </div>
                    </div>

                    <!-- Веха 4 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2016</div>
                        <div class="timeline-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Профессиональные награды</h4>
                            <p>Получение премии "Юридическая компания года" в номинации "Корпоративное право". Рост команды до 20 специалистов.</p>
                        </div>
                    </div>

                    <!-- Веха 5 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2020</div>
                        <div class="timeline-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Цифровая трансформация</h4>
                            <p>Внедрение цифровых технологий. Запуск онлайн-консультаций. Разработка собственной CRM-системы для клиентов.</p>
                        </div>
                    </div>

                    <!-- Веха 6 -->
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <div class="timeline-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Новые горизонты</h4>
                            <p>Команда из 25+ профессиональных юристов. Более 5000 успешных дел. Планы по открытию филиалов в других регионах.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ценности -->
            <div class="values-section">
                <h3 class="content-title">Наши ценности</h3>
                <div class="values-grid">
                    <div class="value-card">
                        <i class="fas fa-gem value-icon"></i>
                        <h4>Профессионализм</h4>
                        <p>Высокая квалификация и постоянное совершенствование знаний каждого члена нашей команды</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-user-shield value-icon"></i>
                        <h4>Конфиденциальность</h4>
                        <p>Полная защита информации клиентов и соблюдение адвокатской тайны</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-heart value-icon"></i>
                        <h4>Преданность клиентам</h4>
                        <p>Индивидуальный подход и максимальная защита интересов каждого клиента</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-lightbulb value-icon"></i>
                        <h4>Инновации</h4>
                        <p>Использование современных технологий и передовых методов работы</p>
                    </div>
                </div>
            </div>

            <div class="content-text">
                <p><span class="highlight">Наше видение:</span> Быть ведущей юридической компанией,
                которая устанавливает стандарты качества в юридических услугах и является надежным
                партнером для клиентов в решении любых правовых вопросов.</p>

                <p><span class="highlight">Наша миссия:</span> Предоставлять высококачественные
                юридические услуги, которые помогают клиентам достигать их целей и защищать
                их права в любой правовой ситуации.</p>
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
    document.addEventListener('DOMContentLoaded', function () {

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
