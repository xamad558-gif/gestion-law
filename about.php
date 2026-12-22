<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О компании - Гестион</title>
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
            <h2 class="content-title">О компании "Гестион"</h2>

            <div class="content-image">
                <img src="assets/illustrations/office.webp"
                     alt="Офис компании">
            </div>

            <p class="content-text">
                «Гестион» — вымышленная юридическая компания. В <a href="catalog.php">каталоге</a> представлены услуги для граждан и бизнеса, от подготовки договора до представительства в суде.
            </p>

            <!-- История компании -->
            <div class="history-section">
                <h3 class="service-detail-title">История компании</h3>
                <div class="history-timeline"
                     style="display: flex; flex-direction: column; gap: 20px; margin-top: 20px;">
                    <div class="timeline-item"
                         style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="timeline-year"
                             style="background-color: #3498db; color: white; padding: 10px 15px; border-radius: 5px; font-weight: bold; min-width: 80px; text-align: center;">
                            2005
                        </div>
                        <div class="timeline-content"
                             style="flex: 1; padding: 15px; background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #3498db;">
                            Основание компании "Гестион". Начало работы с корпоративными клиентами.
                        </div>
                    </div>
                    <div class="timeline-item"
                         style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="timeline-year"
                             style="background-color: #3498db; color: white; padding: 10px 15px; border-radius: 5px; font-weight: bold; min-width: 80px; text-align: center;">
                            2010
                        </div>
                        <div class="timeline-content"
                             style="flex: 1; padding: 15px; background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #3498db;">
                            Расширение практики. Открытие нового офиса в центре Москвы.
                        </div>
                    </div>
                    <div class="timeline-item"
                         style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="timeline-year"
                             style="background-color: #3498db; color: white; padding: 10px 15px; border-radius: 5px; font-weight: bold; min-width: 80px; text-align: center;">
                            2015
                        </div>
                        <div class="timeline-content"
                             style="flex: 1; padding: 15px; background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #3498db;">
                            Выход на международный уровень. Начало работы с иностранными клиентами.
                        </div>
                    </div>
                    <div class="timeline-item"
                         style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="timeline-year"
                             style="background-color: #3498db; color: white; padding: 10px 15px; border-radius: 5px; font-weight: bold; min-width: 80px; text-align: center;">
                            2020
                        </div>
                        <div class="timeline-content"
                             style="flex: 1; padding: 15px; background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #3498db;">
                            Внедрение цифровых технологий. Запуск онлайн-консультаций.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Команда -->
            <div class="team-section">
                <h3 class="service-detail-title">Наша команда</h3>
                <div class="team-grid"
                     style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div class="team-member"
                         style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img src="assets/illustrations/company.webp"
                             alt="Иллюстрация корпоративного права" class="team-photo">
                        <h4>Корпоративное право</h4>
                        <p>Регистрация и реорганизация компаний</p>
                    </div>
                    <div class="team-member"
                         style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img src="assets/illustrations/civil.webp"
                             alt="Иллюстрация гражданского права" class="team-photo">
                        <h4>Гражданское право</h4>
                        <p>Договоры и сделки с недвижимостью</p>
                    </div>
                    <div class="team-member"
                         style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img src="assets/illustrations/court.webp"
                             alt="Иллюстрация судебной практики" class="team-photo">
                        <h4>Судебная практика</h4>
                        <p>Подготовка исков и представительство в суде</p>
                    </div>
                </div>
            </div>

            <div class="action-buttons"
                 style="display: flex; gap: 15px; margin-top: 30px;">
                <a href="team.php" class="btn-primary">Вся команда</a>
                <a href="contacts.php" class="btn-secondary">Связаться с нами</a>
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

    <!-- === Скрипт активации active === -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.nav-item');

            navItems.forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                }
            });

            // Also set active sidebar item if exists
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
</html>
