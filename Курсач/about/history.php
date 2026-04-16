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
    <title>История клуба | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .history-hero {
            background: linear-gradient(105deg, #e4f2ee 0%, #d4eae4 100%);
            border-radius: 32px;
            padding: 52px 48px;
            margin: 40px 0 48px;
            display: flex;
            align-items: center;
            gap: 32px;
            flex-wrap: wrap;
        }
        .history-hero-icon {
            font-size: 64px; color: #2b6c62;
            background: white; width: 110px; height: 110px;
            border-radius: 28px; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(43,108,98,0.15);
        }
        .history-hero h1 { font-size: 38px; font-weight: 700; color: #1d413c; margin-bottom: 10px; }
        .history-hero p  { font-size: 17px; color: #386058; }

        .history-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin: 0 0 48px;
        }
        .stat-card {
            background: white; border-radius: 24px; padding: 28px 20px;
            text-align: center; border: 1px solid #e1efeb; transition: all .3s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(43,108,98,0.1); }
        .stat-num { font-size: 40px; font-weight: 700; color: #2b6c62; line-height: 1; margin-bottom: 8px; }
        .stat-label { color: #527a72; font-size: 15px; }

        .timeline { position: relative; padding-left: 32px; margin: 0 0 48px; }
        .timeline::before {
            content: '';
            position: absolute; left: 0; top: 0; bottom: 0;
            width: 3px; background: linear-gradient(180deg, #2b6c62, #d4eae4);
            border-radius: 3px;
        }
        .tl-item {
            position: relative; margin-bottom: 40px;
        }
        .tl-item:last-child { margin-bottom: 0; }
        .tl-dot {
            position: absolute; left: -41px; top: 4px;
            width: 20px; height: 20px; border-radius: 50%;
            background: #2b6c62; border: 3px solid white;
            box-shadow: 0 0 0 3px #2b6c62;
        }
        .tl-year {
            display: inline-block; background: #2b6c62; color: white;
            font-size: 13px; font-weight: 700; padding: 3px 14px;
            border-radius: 30px; margin-bottom: 10px;
        }
        .tl-card {
            background: white; border-radius: 24px; padding: 24px 28px;
            border: 1px solid #e1efeb; transition: all .3s;
        }
        .tl-card:hover { box-shadow: 0 8px 24px rgba(43,108,98,0.08); }
        .tl-card h3 { font-size: 18px; color: #1d413c; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
        .tl-card h3 i { color: #2b6c62; }
        .tl-card p { color: #527a72; font-size: 15px; line-height: 1.6; margin: 0; }

        .history-quote {
            background: linear-gradient(105deg, #e4f2ee, #d4eae4);
            border-radius: 28px; padding: 36px 40px;
            margin: 48px 0; display: flex; gap: 20px; align-items: flex-start;
        }
        .history-quote i { font-size: 36px; color: #2b6c62; opacity: .4; flex-shrink: 0; margin-top: 4px; }
        .history-quote p { font-size: 18px; font-style: italic; color: #1d413c; line-height: 1.7; margin: 0; }

        @media(max-width:700px){
            .history-hero { flex-direction: column; text-align: center; }
            .timeline { padding-left: 20px; }
            .tl-dot { left: -28px; }
            .history-stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-row">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-paw"></i></div>
                <div class="logo-text">ЛапаДруг</div>
            </div>

            <!-- НАВИГАЦИЯ -->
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
                        <a href="../events/feed.php"><i class="fas fa-stream"></i> Лента событий</a>
                        <a href="../events/calendar.php"><i class="fas fa-calendar-check"></i> Мероприятия</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-dog"></i> Питомцы</a>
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
    </header>

        <main class="container">

        <!-- HERO -->
        <div class="history-hero">
            <div class="history-hero-icon"><i class="fas fa-book-open"></i></div>
            <div>
                <h1>История клуба ЛапаДруг</h1>
                <p>Как небольшое сообщество единомышленников выросло в настоящую экосистему помощи животным</p>
            </div>
        </div>

        <!-- СТАТИСТИКА -->
        <div class="history-stats">
            <div class="stat-card">
                <div class="stat-num">500+</div>
                <div class="stat-label">животных нашли новый дом</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">100+</div>
                <div class="stat-label">благотворительных мероприятий</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">2000+</div>
                <div class="stat-label">участников сообщества</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">7</div>
                <div class="stat-label">лет работы клуба</div>
            </div>
        </div>

        <!-- ТАЙМЛАЙН -->
        <div class="timeline">
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div class="tl-year">2018</div>
                <div class="tl-card">
                    <h3><i class="fas fa-seedling"></i> Зарождение идеи</h3>
                    <p>Клуб основан группой волонтёров, неравнодушных к судьбе бездомных животных. Всё началось с небольшого сообщества в соцсетях — люди делились историями спасения и помогали советами.</p>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div class="tl-year">2019</div>
                <div class="tl-card">
                    <h3><i class="fas fa-store"></i> Первая ярмарка</h3>
                    <p>Провели первую благотворительную ярмарку — собрали средства на корм для приюта «Добрые руки». Это событие вдохновило нас на создание официальной организации.</p>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div class="tl-year">2020</div>
                <div class="tl-card">
                    <h3><i class="fas fa-home"></i> Открытие центра</h3>
                    <p>Официально зарегистрировали организацию и открыли первый пункт временной передержки. Теперь мы могли принимать животных напрямую и оказывать им квалифицированную помощь.</p>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div class="tl-year">2022</div>
                <div class="tl-card">
                    <h3><i class="fas fa-user-md"></i> Ветеринарные партнёры</h3>
                    <p>Заключили соглашения с семью ветеринарными клиниками города. Животные из клуба получают бесплатные первичные осмотры и льготные условия лечения.</p>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div class="tl-year">2024</div>
                <div class="tl-card">
                    <h3><i class="fas fa-laptop"></i> Запуск сайта</h3>
                    <p>Создан полноценный сайт клуба с базой данных питомцев, системой регистрации волонтёров и онлайн-формами. Теперь найти питомца или помочь приюту стало ещё проще.</p>
                </div>
            </div>
        </div>

        <!-- ЦИТАТА -->
        <div class="history-quote">
            <i class="fas fa-quote-left"></i>
            <p>Сегодня ЛапаДруг — это не просто сообщество, а целая экосистема помощи: от просветительских лекций до срочных сборов корма и лекарств. Каждый из нас вносит свой вклад, и вместе мы меняем жизни сотен животных.</p>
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