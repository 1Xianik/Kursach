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
    <meta name="description" content="Лента событий клуба любителей животных — последние новости, истории спасения, фотоотчёты.">
    <title>Лента событий | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .feed-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 28px; margin: 32px 0; }
        .feed-card { background: white; border-radius: 28px; overflow: hidden; border: 1px solid #e1efeb; transition: all 0.3s; }
        .feed-card:hover { transform: translateY(-6px); box-shadow: 0 20px 36px rgba(43,108,98,0.12); }
        .feed-img { width: 100%; height: 200px; background: linear-gradient(135deg, #d4eae4, #e4f2ee); display: flex; align-items: center; justify-content: center; font-size: 64px; color: #54847a; }
        .feed-body { padding: 24px; }
        .feed-tag { display: inline-block; padding: 4px 14px; border-radius: 30px; font-size: 13px; font-weight: 600; margin-bottom: 12px; }
        .tag-news { background: #dbeafe; color: #1d4ed8; }
        .tag-event { background: #dcfce7; color: #166534; }
        .tag-story { background: #fce7f3; color: #9d174d; }
        .tag-rescue { background: #fef3c7; color: #92400e; }
        .feed-title { font-size: 18px; font-weight: 700; color: #1d413c; margin-bottom: 10px; line-height: 1.3; }
        .feed-text { color: #527a72; font-size: 14px; line-height: 1.6; margin-bottom: 16px; }
        .feed-meta { display: flex; align-items: center; gap: 14px; font-size: 13px; color: #8aada8; }
        .feed-meta i { color: #5e9b8c; }
        .feed-filters { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 8px; }
        .flt-btn { padding: 10px 22px; border-radius: 40px; border: 1.5px solid #d4eae4; background: white; color: #2c3e4f; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .flt-btn:hover, .flt-btn.active { background: #2b6c62; color: white; border-color: #2b6c62; }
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
                        <a href="../about/history.php"><i class="fas fa-history"></i> История клуба</a>
                        <a href="../about/mission-values.php"><i class="fas fa-flag"></i> Миссия и ценности</a>
                        <a href="../about/team.php"><i class="fas fa-users"></i> Наша команда</a>
                        <a href="../about/contacts.php"><i class="fas fa-address-book"></i> Контакты</a>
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
            <h2>📰 Лента событий</h2>
            <p style="font-size:18px;color:#386058;max-width:700px;">Все новости, истории спасения, фотоотчёты и анонсы мероприятий в одном месте.</p>
        </section>

        <div class="feed-filters">
            <button class="flt-btn active" onclick="filterFeed(this,'all')">Все</button>
            <button class="flt-btn" onclick="filterFeed(this,'news')">Новости</button>
            <button class="flt-btn" onclick="filterFeed(this,'event')">Мероприятия</button>
            <button class="flt-btn" onclick="filterFeed(this,'story')">Истории</button>
            <button class="flt-btn" onclick="filterFeed(this,'rescue')">Спасения</button>
        </div>

        <div class="feed-grid" id="feedGrid">
            <div class="feed-card" data-cat="event">
                <div class="feed-img"><i class="fas fa-calendar-star"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-event">Мероприятие</span>
                    <div class="feed-title">Весенняя ярмарка помощи приюту «Добрые руки»</div>
                    <div class="feed-text">15 апреля в парке «Зелёный» состоится ежегодная благотворительная ярмарка. Приходите с корзинами — принимаем корм, игрушки и финансовую помощь!</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 15 апреля 2025</span><span><i class="fas fa-map-marker-alt"></i> Парк «Зелёный»</span></div>
                </div>
            </div>
            <div class="feed-card" data-cat="rescue">
                <div class="feed-img"><i class="fas fa-heart"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-rescue">Спасение</span>
                    <div class="feed-title">Граф нашёл свою семью!</div>
                    <div class="feed-text">Немецкая овчарка Граф Австрийский, которая прожила в приюте два года, наконец обрела новый дом. Спасибо семье Петровых за это решение!</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 10 марта 2025</span><span><i class="fas fa-user"></i> Волонтёр Михаил</span></div>
                </div>
            </div>
            <div class="feed-card" data-cat="news">
                <div class="feed-img"><i class="fas fa-newspaper"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-news">Новость</span>
                    <div class="feed-title">Клуб открывает новый пункт передержки</div>
                    <div class="feed-text">С 1 апреля 2025 года мы открываем второй пункт временной передержки на ул. Победы, 34. Теперь мы можем принимать до 15 животных одновременно.</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 5 марта 2025</span></div>
                </div>
            </div>
            <div class="feed-card" data-cat="story">
                <div class="feed-img"><i class="fas fa-book-open"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-story">История</span>
                    <div class="feed-title">История Игната: от улицы до уютного дивана</div>
                    <div class="feed-text">Рыжий кот Игнат был найден зимой на морозе. После лечения и передержки у волонтёра Ольги он полностью восстановился и теперь ищет постоянный дом.</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 28 февраля 2025</span><span><i class="fas fa-user"></i> Волонтёр Ольга</span></div>
                </div>
            </div>
            <div class="feed-card" data-cat="event">
                <div class="feed-img"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-event">Мероприятие</span>
                    <div class="feed-title">Лекция ветеринара: «Первая помощь питомцу»</div>
                    <div class="feed-text">20 марта в нашем центре пройдёт бесплатная лекция от ветеринара Дмитрия Волкова. Узнайте, как правильно действовать в экстренных ситуациях.</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 20 марта 2025</span><span><i class="fas fa-map-marker-alt"></i> Ул. Лесная, 12</span></div>
                </div>
            </div>
            <div class="feed-card" data-cat="rescue">
                <div class="feed-img"><i class="fas fa-dog"></i></div>
                <div class="feed-body">
                    <span class="feed-tag tag-rescue">Спасение</span>
                    <div class="feed-title">Спасли пятерых щенят из заброшенного здания</div>
                    <div class="feed-text">Благодаря звонку неравнодушной жительницы наши волонтёры успели спасти пятерых щенков. Малыши сейчас на передержке и готовятся к поиску новых хозяев.</div>
                    <div class="feed-meta"><span><i class="fas fa-calendar"></i> 18 февраля 2025</span></div>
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
    <script>
        function filterFeed(btn, cat) {
            document.querySelectorAll('.flt-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.feed-card').forEach(c => {
                c.style.display = (cat === 'all' || c.dataset.cat === cat) ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>
