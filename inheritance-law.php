<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Наследственное право - Гестион</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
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
            <div class="specialization-header">
                <div>
                    <h2 class="content-title">Наследственное право</h2>
                    <p class="content-text">
                        Профессиональное оформление наследства и решение наследственных споров.
                        Мы помогаем правильно оформить наследственные права, избежать юридических
                        ошибок и защитить ваши интересы в спорах о наследстве.
                    </p>
                    <div class="action-buttons">
                        <a href="appointment.php" class="btn-primary">Консультация по наследству</a>
                        <a href="services.php" class="btn-secondary">Все услуги</a>
                    </div>
                </div>
                <img src="assets/illustrations/inheritance.webp"
                     alt="Наследственное право" class="specialization-image">
            </div>

            <hr style="margin: 20px 0; border: none; border-top: 2px solid #e0e0e0;">

            <!-- Важное предупреждение -->
            <div class="deadline-warning">
                <div class="warning-header">
                    <i class="fas fa-exclamation-triangle warning-icon"></i>
                    <h3 class="content-title">Внимание! Сроки принятия наследства</h3>
                </div>
                <p class="content-text">
                    <span class="highlight">Общий срок принятия наследства - 6 месяцев</span> со дня смерти наследодателя.<br>
                    Пропуск срока может привести к утрате права на наследство. Если вы пропустили срок -
                    срочно обратитесь к нам для восстановления ваших прав!
                </p>
            </div>

            <!-- Статистика -->
            <div class="stats-section">
                <h3 class="content-title">Наш опыт в наследственных делах</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">92%</div>
                        <div>Дела оформлены в установленные сроки</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">300+</div>
                        <div>Восстановленных пропущенных сроков</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div>Наследственных споров решены в пользу клиентов</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">12</div>
                        <div>Лет специализации в наследственном праве</div>
                    </div>
                </div>
            </div>

            <h3 class="content-title">Услуги в сфере наследственного права</h3>

            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-file-signature service-icon"></i>
                    <h4 class="service-title">Принятие наследства</h4>
                    <ul class="service-list">
                        <li>Оформление наследства у нотариуса</li>
                        <li>Фактическое принятие наследства</li>
                        <li>Наследование по закону и завещанию</li>
                        <li>Международное наследство</li>
                    </ul>
                </div>

                <div class="service-card">
                    <i class="fas fa-gavel service-icon"></i>
                    <h4 class="service-title">Наследственные споры</h4>
                    <ul class="service-list">
                        <li>Оспаривание завещания</li>
                        <li>Признание наследника недостойным</li>
                        <li>Раздел наследственного имущества</li>
                        <li>Установление фактов для наследства</li>
                    </ul>
                </div>

                <div class="service-card">
                    <i class="fas fa-user-clock service-icon"></i>
                    <h4 class="service-title">Восстановление сроков</h4>
                    <ul class="service-list">
                        <li>Восстановление пропущенного срока</li>
                        <li>Согласительный порядок принятия</li>
                        <li>Судебное восстановление прав</li>
                        <li>Признание фактического принятия</li>
                    </ul>
                </div>

                <div class="service-card">
                    <i class="fas fa-home service-icon"></i>
                    <h4 class="service-title">Недвижимость в наследстве</h4>
                    <ul class="service-list">
                        <li>Оформление права собственности</li>
                        <li>Регистрация в Росреестре</li>
                        <li>Наследование доли в недвижимости</li>
                        <li>Споры о разделе имущества</li>
                    </ul>
                </div>

                <div class="service-card">
                    <i class="fas fa-industry service-icon"></i>
                    <h4 class="service-title">Бизнес и активы</h4>
                    <ul class="service-list">
                        <li>Наследование бизнеса и долей</li>
                        <li>Интеллектуальная собственность</li>
                        <li>Банковские вклады и ценные бумаги</li>
                        <li>Наследование долгов</li>
                    </ul>
                </div>

                <div class="service-card">
                    <i class="fas fa-globe service-icon"></i>
                    <h4 class="service-title">Международное наследство</h4>
                    <ul class="service-list">
                        <li>Наследство за границей</li>
                        <li>Иностранные наследники</li>
                        <li>Легализация документов</li>
                        <li>Международные споры</li>
                    </ul>
                </div>
            </div>

            <!-- Процесс оформления наследства -->
            <div class="inheritance-process">
                <h3 class="content-title">Процесс оформления наследства</h3>
                <div class="process-timeline">
                    <div class="process-step">
                        <div class="step-circle">1</div>
                        <h4>Консультация</h4>
                        <p>Анализ документов и определение стратегии</p>
                    </div>
                    <div class="process-step">
                        <div class="step-circle">2</div>
                        <h4>Сбор документов</h4>
                        <p>Подготовка необходимых документов и справок</p>
                    </div>
                    <div class="process-step">
                        <div class="step-circle">3</div>
                        <h4>Обращение к нотариусу</h4>
                        <p>Подача заявления о принятии наследства</p>
                    </div>
                    <div class="process-step">
                        <div class="step-circle">4</div>
                        <h4>Получение свидетельства</h4>
                        <p>Получение свидетельства о праве на наследство</p>
                    </div>
                    <div class="process-step">
                        <div class="step-circle">5</div>
                        <h4>Регистрация прав</h4>
                        <p>Регистрация права собственности в Росреестре</p>
                    </div>
                </div>
            </div>

            <!-- Очередность наследования -->
            <h3 class="content-title">Очередность наследования по закону</h3>
            <table class="inheritance-table">
                <thead>
                    <tr>
                        <th>Очередь</th>
                        <th>Наследники</th>
                        <th>Доля</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Первая</td>
                        <td>Дети, супруг, родители</td>
                        <td>В равных долях</td>
                    </tr>
                    <tr>
                        <td>Вторая</td>
                        <td>Братья, сестры, дедушки, бабушки</td>
                        <td>В равных долях</td>
                    </tr>
                    <tr>
                        <td>Третья</td>
                        <td>Дяди, тети</td>
                        <td>В равных долях</td>
                    </tr>
                    <tr>
                        <td>Последующие</td>
                        <td>Дальние родственники</td>
                        <td>В равных долях</td>
                    </tr>
                </tbody>
            </table>

            <!-- Частые вопросы -->
            <div class="faq-section">
                <h3 class="content-title">Частые вопросы по наследственному праву</h3>

                <div class="faq-item">
                    <div class="faq-question">
                        Что делать, если пропущен 6-месячный срок?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        Если срок пропущен, можно восстановить его через суд при наличии уважительных причин
                        (болезнь, командировка, незнание о смерти наследодателя). Также возможно принятие
                        наследства с согласия других наследников без обращения в суд.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Как оспорить завещание?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        Завещание можно оспорить через суд по основаниям: недееспособность завещателя,
                        нарушение формы завещания, давление на завещателя, подлог. Срок исковой давности -
                        1 год с момента, когда истец узнал о нарушении прав.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Облагается ли наследство налогом?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        Наследство не облагается налогом на доходы физических лиц. Однако при получении
                        наследства уплачивается госпошлина за выдачу свидетельства о праве на наследство
                        (0,3% для близких родственников, 0,6% для других наследников).
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Что такое обязательная доля в наследстве?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        Обязательная доля - часть наследства, которая полагается нетрудоспособным детям,
                        супругу, родителям наследодателя, независимо от содержания завещания. Размер -
                        не менее половины доли, которая причиталась бы при наследовании по закону.
                    </div>
                </div>
            </div>

            <div class="content-text">
                <p><span class="highlight">Профессиональный подход:</span> Мы учитываем все нюансы
                наследственного дела - от правильного определения круга наследников до оформления
                прав на специфические активы.</p>

                <p><span class="highlight">Срочная помощь:</span> Особое внимание уделяем делам с
                пропущенными сроками - мы имеем успешный опыт восстановления прав в самых сложных ситуациях.</p>

                <p><span class="highlight">Комплексное сопровождение:</span> От консультации до
                полного оформления прав собственности - мы сопровождаем весь процесс.</p>

                <p><span class="highlight">Защита интересов:</span> Особое внимание уделяем защите
                прав несовершеннолетних и нетрудоспособных наследников.</p>
            </div>

            <div class="action-buttons">
                <a href="contacts.php" class="btn-primary">Бесплатная консультация</a>
                <a href="appointment.php" class="btn-primary">Срочная помощь по наследству</a>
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

    <!-- Скрипт для FAQ + active -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ accordion
            document.querySelectorAll('.faq-question').forEach(question => {
                question.addEventListener('click', () => {
                    const item = question.parentElement;
                    item.classList.toggle('active');
                });
            });

            // active в меню и сайдбаре
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';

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

    <!-- Скрипт логина в хедере -->

<script>
    function openPrivacy() {
        window.open(
            'privacy-policy.php',
            'privacy_window',
            'width=900,height=600,resizable=1,scrollbars=1'
        );
    }
</script>
<script src="cart.js"></script>
</body>
</html>
