<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Наша команда - Гестион</title>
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
                <!-- каталог теперь PHP -->

                <a href="practice-areas.php" class="sidebar-item">Области практики</a>
                <a href="team.php" class="sidebar-item">Наша команда</a>
                <a href="history.php" class="sidebar-item">История компании</a>
                <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
                <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="content">
            <h2 class="content-title">Команда</h2>

            <p class="content-text">
                Выберите специализацию, чтобы посмотреть профили сотрудников вымышленной компании.
            </p>

            <!-- Фильтры команды -->
            <div class="team-filters"
                 style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;">
                <button class="filter-btn active"
                        data-filter="all"
                        style="padding: 10px 20px; background-color: #3498db; color: white; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Все специалисты
                </button>
                <button class="filter-btn"
                        data-filter="civil"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Гражданское право
                </button>
                <button class="filter-btn"
                        data-filter="corporate"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Корпоративное право
                </button>
                <button class="filter-btn"
                        data-filter="criminal"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Уголовное право
                </button>
                <button class="filter-btn"
                        data-filter="family"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Семейное право
                </button>
            </div>

            <!-- Сетка команды -->
            <div class="team-grid">
                <!-- Член команды 1 -->
                <div class="team-member" data-category="corporate">
                    <img src="assets/illustrations/company.webp"
                         alt="Иллюстрация корпоративного права" class="member-photo">
                    <h3 class="member-name">Корпоративное право</h3>
                    <div class="member-position">Управляющий партнер</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Корпоративное право
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            M&A
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Налоговое право
                        </span>
                    </div>
                    <p class="content-text">Специализируется на сложных корпоративных сделках и международном праве.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Член команды 2 -->
                <div class="team-member" data-category="civil">
                    <img src="assets/illustrations/civil.webp"
                         alt="Иллюстрация гражданского права" class="member-photo">
                    <h3 class="member-name">Гражданское право</h3>
                    <div class="member-position">Старший юрист</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Гражданское право
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Недвижимость
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Наследственное право
                        </span>
                    </div>
                    <p class="content-text">Эксперт в области гражданского права и сделок с недвижимостью.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Член команды 3 -->
                <div class="team-member" data-category="criminal">
                    <img src="assets/illustrations/court.webp"
                         alt="Иллюстрация судебной практики" class="member-photo">
                    <h3 class="member-name">Судебная практика</h3>
                    <div class="member-position">Адвокат</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Уголовное право
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Экономические преступления
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            ДТП
                        </span>
                    </div>
                    <p class="content-text">Специализируется на защите по уголовным делам любой сложности.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Член команды 4 -->
                <div class="team-member" data-category="corporate">
                    <img src="assets/illustrations/familylaw.webp"
                         alt="Иллюстрация семейного права" class="member-photo">
                    <h3 class="member-name">Семейное право</h3>
                    <div class="member-position">Юрист</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Интеллектуальная собственность
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Товарные знаки
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Авторское право
                        </span>
                    </div>
                    <p class="content-text">Эксперт в области защиты интеллектуальной собственности.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Член команды 5 -->
                <div class="team-member" data-category="family">
                    <img src="assets/illustrations/tax.webp"
                         alt="Иллюстрация налогового права" class="member-photo">
                    <h3 class="member-name">Налоговое право</h3>
                    <div class="member-position">Семейный юрист</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Семейное право
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Разводы
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Раздел имущества
                        </span>
                    </div>
                    <p class="content-text">Специализируется на семейных спорах и брачных договорах.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Член команды 6 -->
                <div class="team-member" data-category="civil">
                    <img src="assets/illustrations/international.webp"
                         alt="Иллюстрация международного права" class="member-photo">
                    <h3 class="member-name">Международное право</h3>
                    <div class="member-position">Юрист</div>
                    <div class="member-skills"
                         style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 15px;">
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Трудовое право
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Защита прав потребителей
                        </span>
                        <span class="skill-tag"
                              style="background-color: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 12px;">
                            Страховые споры
                        </span>
                    </div>
                    <p class="content-text">Эксперт в области трудового права и защиты прав потребителей.</p>
                    <div class="member-contact"
                         style="display: flex; justify-content: center; gap: 15px; margin-top: 15px;">
                        <a href="#" class="contact-icon"><i class="fas fa-envelope"></i></a>
                        <a href="#" class="contact-icon"><i class="fas fa-phone"></i></a>
                        <a href="#" class="contact-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <div class="action-buttons"
                 style="display: flex; gap: 15px; margin-top: 30px; justify-content: center;">
                <a href="contacts.php" class="btn-primary">Связаться с нами</a>
                <a href="appointment.php" class="btn-secondary">Записаться на консультацию</a>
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
        // Фильтр команды + active + login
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
                    const teamMembers = document.querySelectorAll('.team-member');

                    teamMembers.forEach(member => {
                        if (filter === 'all' || member.dataset.category === filter) {
                            member.style.display = 'block';
                        } else {
                            member.style.display = 'none';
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

</body>
</html>
