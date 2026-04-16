<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $isLoggedIn ? htmlspecialchars($_SESSION['user_name']) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Мероприятия клуба любителей животных — выезды, лекции, ярмарки. Календарь событий.">
    <title>Мероприятия | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .cal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin: 32px 0; }
        .event-card { background: white; border-radius: 28px; padding: 28px; border: 1px solid #e1efeb; display:flex; gap:20px; align-items:flex-start; transition: all 0.3s; }
        .event-card:hover { box-shadow: 0 16px 32px rgba(43,108,98,0.1); transform: translateY(-4px); }
        .event-date-box { background: #2b6c62; color: white; border-radius: 16px; padding: 12px 16px; text-align: center; min-width: 64px; flex-shrink: 0; }
        .event-date-box .day { font-size: 28px; font-weight: 700; line-height: 1; }
        .event-date-box .month { font-size: 12px; text-transform: uppercase; opacity: 0.85; margin-top: 4px; }
        .event-info h3 { font-size: 18px; color: #1d413c; margin-bottom: 8px; }
        .event-info p { color: #527a72; font-size: 14px; line-height: 1.5; margin-bottom: 12px; }
        .event-meta { display: flex; gap: 16px; flex-wrap: wrap; font-size: 13px; color: #8aada8; }
        .event-meta i { color: #5e9b8c; margin-right: 4px; }
        .event-type { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 8px; }
        .type-free { background: #dcfce7; color: #166534; }
        .type-paid { background: #fef3c7; color: #92400e; }
        .past-section { opacity: 0.65; }
        .section-divider { display: flex; align-items: center; gap: 16px; margin: 40px 0 20px; }
        .section-divider h3 { font-size: 20px; color: #1d413c; white-space: nowrap; }
        .section-divider::after { content:''; flex:1; height:1px; background:#e1efeb; }
        @media(max-width:800px){ .cal-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-row">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-paw"></i></div>
                <div class="logo-text">ЛапаДруг</div>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Главная</a></li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-leaf"></i> О клубе <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="history.php"><i class="fas fa-history"></i> История клуба</a>
                        <a href="mission-values.php"><i class="fas fa-flag"></i> Миссия и ценности клуба</a>
                        <a href="team.php"><i class="fas fa-users"></i> Наша команда</a>
                        <a href="contacts.php"><i class="fas fa-address-book"></i> Контактная информация</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-calendar-alt"></i> События <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="feed.php"><i class="fas fa-stream"></i> Лента событий</a>
                        <a href="calendar.php"><i class="fas fa-calendar-check"></i> Мероприятия</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-dog"></i> Питомцы <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="../pets/cards.php"><i class="fas fa-images"></i> Карточки животных</a>
                        <a href="../pets/search.php"><i class="fas fa-search"></i> Найди друга</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-hand-holding-heart"></i> Помощь <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="../help/support.php"><i class="fas fa-gift"></i> Способы поддержки</a>
                        <a href="../help/volunteer.php"><i class="fas fa-clipboard-list"></i> Стать волонтёром</a>
                    </div>
                </li>
            </ul>
                        <!-- ЛИЧНЫЙ КАБИНЕТ -->
            <?php if ($isLoggedIn): ?>
            <div class="cabinet-menu">
                <button class="login-btn">
                    <i class="fas fa-user-circle"></i> <?= $userName ?> <i class="fas fa-chevron-down"></i>
                </button>
                <div class="cabinet-drop">
                    <a href="../auth/profile.php"><i class="fas fa-id-badge"></i> Личный профиль</a>
                    <a href="../php/logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a>
                </div>
            </div>
            <?php else: ?>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="../auth/login.html" class="login-btn" style="text-decoration:none;">
                    <i class="fas fa-sign-in-alt"></i> Войти
                </a>
                <a href="../auth/register.html" class="btn btn-primary" style="padding:10px 18px;font-size:14px;text-decoration:none;">
                    <i class="fas fa-user-plus"></i> Регистрация
                </a>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <main class="container">
        <section class="page-content" style="padding-bottom:20px;">
            <h2>📅 Мероприятия клуба</h2>
            <p style="font-size:18px;color:#386058;max-width:700px;">Выезды в приюты, лекции специалистов, благотворительные ярмарки — присоединяйтесь к нашим событиям!</p>
        </section>

        <!-- Предстоящие -->
        <div class="section-divider"><h3><i class="fas fa-star" style="color:#f59e0b;margin-right:8px;"></i>Предстоящие мероприятия</h3></div>
        <div class="cal-grid">
            <div class="event-card">
                <div class="event-date-box"><div class="day">15</div><div class="month">Апр</div></div>
                <div class="event-info">
                    <span class="event-type type-free">Бесплатно</span>
                    <h3>Весенняя ярмарка помощи приюту</h3>
                    <p>Благотворительная ярмарка в парке «Зелёный». Принесите корм, игрушки или финансовую помощь. Будут мастер-классы, игры для детей и фотозона с питомцами.</p>
                    <div class="event-meta">
                        <span><i class="fas fa-clock"></i> 11:00 – 17:00</span>
                        <span><i class="fas fa-map-marker-alt"></i> Парк «Зелёный»</span>
                        <span><i class="fas fa-users"></i> Для всех</span>
                    </div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-date-box"><div class="day">20</div><div class="month">Апр</div></div>
                <div class="event-info">
                    <span class="event-type type-free">Бесплатно</span>
                    <h3>Выезд волонтёров в приют «Добрые руки»</h3>
                    <p>Регулярный выезд: уборка вольеров, кормление, прогулки с собаками. Возьмите с собой перчатки и хорошее настроение!</p>
                    <div class="event-meta">
                        <span><i class="fas fa-clock"></i> 10:00 – 14:00</span>
                        <span><i class="fas fa-map-marker-alt"></i> Ул. Загородная, 45</span>
                        <span><i class="fas fa-users"></i> Волонтёры</span>
                    </div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-date-box"><div class="day">3</div><div class="month">Май</div></div>
                <div class="event-info">
                    <span class="event-type type-free">Бесплатно</span>
                    <h3>Лекция: «Как выбрать питомца для семьи»</h3>
                    <p>Зоопсихолог Елена Зайцева расскажет, как подобрать питомца с учётом образа жизни семьи, наличия детей и площади жилья.</p>
                    <div class="event-meta">
                        <span><i class="fas fa-clock"></i> 18:00 – 19:30</span>
                        <span><i class="fas fa-map-marker-alt"></i> Ул. Лесная, 12</span>
                        <span><i class="fas fa-users"></i> Для всех</span>
                    </div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-date-box" style="background:#e09a5c;"><div class="day">18</div><div class="month">Май</div></div>
                <div class="event-info">
                    <span class="event-type type-paid">Взнос 200 ₽</span>
                    <h3>Мастер-класс по дрессировке собак</h3>
                    <p>Кинолог Сергей Козлов проведёт практическое занятие по базовым командам для владельцев собак любого возраста и породы.</p>
                    <div class="event-meta">
                        <span><i class="fas fa-clock"></i> 10:00 – 12:00</span>
                        <span><i class="fas fa-map-marker-alt"></i> Спорт-площадка «Сокол»</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Прошедшие -->
        <div class="section-divider past-section"><h3><i class="fas fa-history" style="margin-right:8px;"></i>Прошедшие мероприятия</h3></div>
        <div class="cal-grid past-section">
            <div class="event-card">
                <div class="event-date-box" style="background:#6b7280;"><div class="day">20</div><div class="month">Мар</div></div>
                <div class="event-info">
                    <h3>Лекция: «Первая помощь питомцу»</h3>
                    <p>Ветеринар Дмитрий Волков рассказал о признаках отравления, ран и переломов, а также о правильной транспортировке животного в клинику.</p>
                    <div class="event-meta"><span><i class="fas fa-users"></i> Посетило: 42 человека</span></div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-date-box" style="background:#6b7280;"><div class="day">1</div><div class="month">Мар</div></div>
                <div class="event-info">
                    <h3>Зимний сбор корма для приютов</h3>
                    <p>Собрали 340 кг сухого корма и 120 банок консервов для трёх приютов-партнёров. Спасибо всем участникам!</p>
                    <div class="event-meta"><span><i class="fas fa-box-open"></i> Собрано: 340 кг корма</span></div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <div class="footer-logo"><i class="fas fa-paw"></i> ЛапаДруг</div>
                    <p class="footer-description">С заботой о тех, кто рядом.</p>
                    <div class="social-icons">
                        <a href="#" title="VK"><i class="fab fa-vk"></i></a>
                        <a href="#" title="Telegram"><i class="fab fa-telegram-plane"></i></a>
                        <a href="#" title="Одноклассники"><i class="fas fa-graduation-cap"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Контакты</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> ул. Лесная, 12, офис 5</a></li>
                        <li><a href="tel:+71234567890"><i class="fas fa-phone-alt"></i> +7 (123) 456-78-90</a></li>
                        <li><a href="mailto:club@animals.ru"><i class="fas fa-envelope"></i> club@animals.ru</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Разделы</h4>
                    <ul class="footer-links">
                        <li><a href="../about/history.php">О клубе</a></li>
                        <li><a href="../events/calendar.php">Мероприятия</a></li>
                        <li><a href="../pets/cards.php">Питомцы</a></li>
                        <li><a href="../help/support.php">Помощь</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Помощь</h4>
                    <ul class="footer-links">
                        <li><a href="../help/support.php"><i class="fas fa-gift"></i> Способы поддержки</a></li>
                        <li><a href="../help/volunteer.php"><i class="fas fa-hands-helping"></i> Волонтёрство</a></li>
                        <li><a href="../about/contacts.php"><i class="fas fa-envelope"></i> Написать нам</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">© 2026 Клуб любителей животных. Все права защищены.</div>
        </div>
    </footer>
    <script src="../javascript/script.js"></script>
</body>
</html>
