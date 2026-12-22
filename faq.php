<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вопросы и ответы - Гестион</title>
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
            <h2 class="content-title">Часто задаваемые вопросы</h2>

            <p class="content-text">
                Здесь мы собрали ответы на наиболее частые вопросы наших клиентов.
                Если вы не нашли ответ на свой вопрос, задайте его через форму ниже.
            </p>

            <div class="faq-categories" style="display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap;">
                <button class="category-btn active" data-category="all"
                        style="padding: 10px 20px; background-color: #3498db; color: white; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Все вопросы
                </button>
                <button class="category-btn" data-category="general"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Общие вопросы
                </button>
                <button class="category-btn" data-category="civil"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Гражданское право
                </button>
                <button class="category-btn" data-category="corporate"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Корпоративное право
                </button>
                <button class="category-btn" data-category="criminal"
                        style="padding: 10px 20px; background-color: #f8f9fa; border: 2px solid #3498db; border-radius: 25px; cursor: pointer; transition: all 0.3s ease;">
                    Уголовное право
                </button>
            </div>

            <div class="faq-list" style="display: flex; flex-direction: column; gap: 15px;">
                <!-- Вопрос 1 -->
                <div class="faq-item active" data-category="general">
                    <div class="faq-question"
                         style="padding: 20px; background-color: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-weight: bold;">
                        Как записаться на консультацию?
                        <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-answer"
                         style="padding: 20px; max-height: 500px; overflow: hidden; transition: all 0.3s ease;">
                        Вы можете записаться на консультацию по телефону +7 (495) 123-45-67,
                        через форму на нашем сайте или посетив наш офис. Первичная консультация
                        длится 30 минут и проводится бесплатно.
                    </div>
                </div>

                <!-- Вопрос 2 -->
                <div class="faq-item" data-category="civil">
                    <div class="faq-question"
                         style="padding: 20px; background-color: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-weight: bold;">
                        Сколько стоит составление договора?
                        <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-answer"
                         style="padding: 0 20px; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        Стоимость составления договора зависит от его сложности и объема.
                        Простые договоры стоят от 5 000 рублей, сложные - от 15 000 рублей.
                        Точную стоимость можно узнать после ознакомления с вашей ситуацией.
                    </div>
                </div>

            </div>

            <div class="ask-question"
                 style="background-color: #f8f9fa; padding: 30px; border-radius: 8px; margin-top: 40px;">
                <h3 class="service-detail-title">Задать свой вопрос</h3>
                <form>
                    <div class="form-group">
                        <input type="text" class="form-input" placeholder="Ваше имя" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-input" placeholder="Ваш email" required>
                    </div>
                    <div class="form-group">
                        <select class="form-input" required>
                            <option value="">Выберите категорию вопроса</option>
                            <option value="general">Общие вопросы</option>
                            <option value="civil">Гражданское право</option>
                            <option value="corporate">Корпоративное право</option>
                            <option value="criminal">Уголовное право</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea class="form-textarea" placeholder="Ваш вопрос" required></textarea>
                    </div>
                    <button type="submit"
                            class="submit-button"
                            style="background-color: #3498db; color: white; padding: 12px 30px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; transition: background-color 0.3s ease;">
                        Отправить вопрос
                    </button>
                </form>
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
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item   = question.parentElement;
                const answer = item.querySelector('.faq-answer');
                const icon   = question.querySelector('.faq-icon');

                const isActive = item.classList.contains('active');

                // Close all
                document.querySelectorAll('.faq-item').forEach(f => {
                    f.classList.remove('active');
                    const a = f.querySelector('.faq-answer');
                    const i = f.querySelector('.faq-icon');
                    if (a) {
                        a.style.padding   = '0 20px';
                        a.style.maxHeight = '0';
                    }
                    if (i) {
                        i.style.transform = 'rotate(0deg)';
                    }
                });

                if (!isActive) {
                    item.classList.add('active');
                    answer.style.padding   = '20px';
                    answer.style.maxHeight = '500px';
                    if (icon) {
                        icon.style.transform = 'rotate(180deg)';
                    }
                }
            });
        });

        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                // buttons style
                document.querySelectorAll('.category-btn').forEach(b => {
                    b.classList.remove('active');
                    b.style.backgroundColor = '#f8f9fa';
                    b.style.color = '#333';
                });

                btn.classList.add('active');
                btn.style.backgroundColor = '#3498db';
                btn.style.color = 'white';

                const category = btn.dataset.category;
                const faqItems = document.querySelectorAll('.faq-item');

                faqItems.forEach(item => {
                    if (category === 'all' || item.dataset.category === category) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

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
