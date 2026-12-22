<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запись на консультацию - Гестион</title>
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
            <h2 class="content-title">Запись на юридическую консультацию</h2>

            <p class="content-text">
                Запишитесь на консультацию к нашим опытным юристам. Выберите удобное время,
                формат консультации и заполните форму. Мы свяжемся с вами для подтверждения записи.
            </p>

            <div class="appointment-container">
                <!-- Календарь и выбор времени -->
                <div class="calendar-section">
                    <h3 class="content-title">Выберите дату и время</h3>

                    <div class="calendar-header">
                        <button id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                        <h4 id="currentMonth">Октябрь 2024</h4>
                        <button id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                    </div>

                    <div class="calendar-grid" id="calendar">
                        <!-- Календарь будет сгенерирован JavaScript -->
                    </div>

                    <div class="time-slots" id="timeSlots">
                        <div class="time-slot" data-time="09:00">09:00</div>
                        <div class="time-slot" data-time="10:00">10:00</div>
                        <div class="time-slot" data-time="11:00">11:00</div>
                        <div class="time-slot" data-time="12:00">12:00</div>
                        <div class="time-slot" data-time="14:00">14:00</div>
                        <div class="time-slot" data-time="15:00">15:00</div>
                        <div class="time-slot" data-time="16:00">16:00</div>
                        <div class="time-slot" data-time="17:00">17:00</div>
                        <div class="time-slot" data-time="18:00">18:00</div>
                    </div>
                </div>

                <!-- Форма записи -->
                <div class="form-section">
                    <h3 class="content-title">Данные для записи</h3>

                    <div class="consultation-types">
                        <div class="consultation-type selected" data-type="office">
                            <i class="fas fa-building type-icon"></i>
                            <div>В офисе</div>
                            <small>Бесплатно</small>
                        </div>
                        <div class="consultation-type" data-type="online">
                            <i class="fas fa-video type-icon"></i>
                            <div>Онлайн</div>
                            <small>Бесплатно</small>
                        </div>
                    </div>

                    <form id="appointmentForm">
                        <div class="form-group">
                            <label class="form-label">Тип консультации *</label>
                            <select class="form-select" required>
                                <option value="">Выберите тип консультации</option>
                                <option value="civil">Гражданское право</option>
                                <option value="corporate">Корпоративное право</option>
                                <option value="criminal">Уголовное право</option>
                                <option value="family">Семейное право</option>
                                <option value="inheritance">Наследственное право</option>
                                <option value="realestate">Недвижимость</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">ФИО *</label>
                            <input type="text" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Телефон *</label>
                            <input type="tel" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Краткое описание ситуации</label>
                            <textarea class="form-textarea" placeholder="Опишите кратко вашу проблему..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <input type="checkbox" required>
                                Я согласен на обработку персональных данных
                            </label>
                        </div>

                        <button type="submit" class="submit-button">Записаться на консультацию</button>
                    </form>
                </div>
            </div>

            <div class="content-text" style="margin-top: 30px;">
                <p><span class="highlight">Важно:</span> После отправки формы наш менеджер свяжется с вами
                в течение 2 часов для подтверждения записи и уточнения деталей.</p>

                <p><span class="highlight">Подготовка:</span> Рекомендуем подготовить все имеющиеся документы,
                относящиеся к вашему вопросу, для более эффективной консультации.</p>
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
        // Генерация календаря
        let currentDate = new Date();
        let selectedDate = null;
        let selectedTime = null;
        let selectedType = 'office';

        function generateCalendar() {
            const calendar = document.getElementById('calendar');
            const currentMonth = document.getElementById('currentMonth');

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Отображаем текущий месяц и год
            const monthNames = [
                'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
                'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
            ];
            currentMonth.textContent = `${monthNames[month]} ${year}`;

            // Очищаем календарь
            const calendarEl = calendar;
            calendarEl.innerHTML = '';

            // Добавляем заголовки дней недели
            const daysOfWeek = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
            daysOfWeek.forEach(day => {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.style.fontWeight = 'bold';
                dayElement.textContent = day;
                calendarEl.appendChild(dayElement);
            });

            // Получаем первый день месяца и количество дней
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const daysInMonth = lastDay.getDate();

            // Добавляем пустые ячейки для дней предыдущего месяца
            for (let i = 0; i < firstDay.getDay(); i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day disabled';
                calendarEl.appendChild(emptyDay);
            }

            // Добавляем дни текущего месяца
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.textContent = day;
                dayElement.dataset.date = `${year}-${month + 1}-${day}`;

                // Проверяем, является ли день прошедшим
                const today = new Date();
                const cellDate = new Date(year, month, day);
                if (cellDate < today) {
                    dayElement.classList.add('disabled');
                } else {
                    dayElement.addEventListener('click', () => selectDate(dayElement));
                }

                calendarEl.appendChild(dayElement);
            }
        }

        function selectDate(element) {
            document.querySelectorAll('.calendar-day.selected').forEach(day => {
                day.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedDate = element.dataset.date;
        }

        function selectTime(element) {
            document.querySelectorAll('.time-slot.selected').forEach(slot => {
                slot.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedTime = element.dataset.time;
        }

        document.addEventListener('DOMContentLoaded', function() {
            generateCalendar();

            document.getElementById('prevMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                generateCalendar();
            });

            document.getElementById('nextMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                generateCalendar();
            });

            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.addEventListener('click', () => selectTime(slot));
            });

            document.querySelectorAll('.consultation-type').forEach(type => {
                type.addEventListener('click', () => {
                    document.querySelectorAll('.consultation-type').forEach(t => {
                        t.classList.remove('selected');
                    });
                    type.classList.add('selected');
                    selectedType = type.dataset.type;
                });
            });

            document.getElementById('appointmentForm').addEventListener('submit', function(e) {
                e.preventDefault();

                if (!selectedDate || !selectedTime) {
                    alert('Пожалуйста, выберите дату и время консультации');
                    return;
                }

                alert('Учебный макет: запись не отправлена. Не вводите реальные данные.');
                this.reset();

                document.querySelectorAll('.calendar-day.selected, .time-slot.selected').forEach(el => {
                    el.classList.remove('selected');
                });
                selectedDate = null;
                selectedTime = null;
            });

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
</html>
