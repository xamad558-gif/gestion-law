<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учебные примеры дел - Гестион</title>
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
                <a href="won-cases.php" class="sidebar-item">Выигранные дела</a>
                <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
                <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="content">
            <h2 class="content-title">Учебные примеры дел</h2>

            <p class="content-text">
                Ниже приведены вымышленные ситуации для демонстрации интерфейса. Они не описывают реальных клиентов, судебные дела или результаты работы.
            </p>

            <!-- Фильтры дел -->
            <div class="cases-filters"
                 style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;">
                <button class="filter-btn active"
                        data-filter="all"
                        style="padding: 10px 20px; background-color: #3498db; color: white; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Все дела
                </button>
                <button class="filter-btn"
                        data-filter="corporate"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Корпоративные споры
                </button>
                <button class="filter-btn"
                        data-filter="criminal"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Уголовные дела
                </button>
            </div>

            <!-- Сетка дел -->
            <div class="cases-grid">
                <!-- Дело 1 -->
                <div class="case-card" data-category="corporate">
                    <div class="case-header"
                         style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <span class="case-category"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Корпоративное право
                        </span>
                        <span class="case-result"
                              style="background-color: #27ae60; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Полная победа
                        </span>
                    </div>
                    <h3 class="case-title"
                        style="color: #2c3e50; margin-bottom: 10px; font-size: 18px;">
                        Защита интересов миноритарного акционера
                    </h3>
                    <div class="case-client"
                         style="color: #666; margin-bottom: 15px; font-style: italic;">
                        Клиент: Частный инвестор
                    </div>
                    <div class="case-description" style="margin-bottom: 15px;">
                        Крупный конфликт между миноритарными и мажоритарными акционерами
                        производственного предприятия.
                    </div>
                    <div class="case-challenge"
                         style="background-color: #f9ebea; padding: 15px; border-radius: 5px; margin-bottom: 15px; border-left: 3px solid #e74c3c;">
                        <strong>Проблема:</strong> Попытка вытеснения миноритарного акционера
                        из бизнеса через корпоративный шантаж и рейдерский захват.
                    </div>
                    <div class="case-solution"
                         style="background-color: #e8f6f3; padding: 15px; border-radius: 5px; margin-bottom: 15px; border-left: 3px solid #27ae60;">
                        <strong>Решение:</strong> Разработана комплексная стратегия защиты,
                        включающая корпоративные процедуры, судебные иски и переговорный процесс.
                    </div>
                    <div class="case-result-details"
                         style="background-color: #e8f4fc; padding: 15px; border-radius: 5px; border-left: 3px solid #3498db;">
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Результат:</span>
                            <span class="result-value"
                                  style="color: #27ae60; font-weight: bold;">25 млн руб.</span>
                        </div>
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Срок:</span>
                            <span>8 месяцев</span>
                        </div>
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Юрист:</span>
                            <span>Вымышленный специалист</span>
                        </div>
                    </div>
                </div>

                <!-- Дело 2 -->
                <div class="case-card" data-category="criminal">
                    <div class="case-header"
                         style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <span class="case-category"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Уголовное право
                        </span>
                        <span class="case-result"
                              style="background-color: #27ae60; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Оправдательный приговор
                        </span>
                    </div>
                    <h3 class="case-title"
                        style="color: #2c3e50; margin-bottom: 10px; font-size: 18px;">
                        Защита по делу о мошенничестве в крупном размере
                    </h3>
                    <div class="case-client"
                         style="color: #666; margin-bottom: 15px; font-style: italic;">
                        Клиент: Руководитель строительной компании
                    </div>
                    <div class="case-description" style="margin-bottom: 15px;">
                        Обвинение в мошенничестве на сумму 50 миллионов рублей при
                        реализации инвестиционного проекта.
                    </div>
                    <div class="case-challenge"
                         style="background-color: #f9ebea; padding: 15px; border-radius: 5px; margin-bottom: 15px; border-left: 3px solid #e74c3c;">
                        <strong>Проблема:</strong> Клиенту грозило до 10 лет лишения свободы,
                        обвинение строилось на показаниях одного свидетеля.
                    </div>
                    <div class="case-solution"
                         style="background-color: #e8f6f3; padding: 15px; border-radius: 5px; margin-bottom: 15px; border-left: 3px solid #27ae60;">
                        <strong>Решение:</strong> Проведена независимая финансово-экономическая
                        экспертиза, собраны доказательства добросовестности действий клиента.
                    </div>
                    <div class="case-result-details"
                         style="background-color: #e8f4fc; padding: 15px; border-radius: 5px; border-left: 3px solid #3498db;">
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Результат:</span>
                            <span class="result-value"
                                  style="color: #27ae60; font-weight: bold;">Оправдание</span>
                        </div>
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Срок:</span>
                            <span>14 месяцев</span>
                        </div>
                        <div class="result-item"
                             style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span class="result-label" style="font-weight: bold;">Адвокат:</span>
                            <span>Вымышленный специалист</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="action-buttons"
                 style="display: flex; gap: 15px; margin-top: 30px; justify-content: center;">
                <a href="practice-areas.php" class="btn-primary">Наши специализации</a>
                <a href="contacts.php" class="btn-primary">Обсудить ваше дело</a>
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

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active');
                        b.style.backgroundColor = '#f8f9fa';
                        b.style.color = '#333';
                    });

                    btn.classList.add('active');
                    btn.style.backgroundColor = '#3498db';
                    btn.style.color = 'white';

                    const filter = btn.dataset.filter;
                    const caseCards = document.querySelectorAll('.case-card');

                    caseCards.forEach(card => {
                        if (filter === 'all' || card.dataset.category === filter) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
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
<script src="cart.js"></script>
</body>
</html>
