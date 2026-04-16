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
    <title>Контакты | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* ===== СТИЛИ КОНТАКТНОЙ СТРАНИЦЫ ===== */
        .contacts-hero {
            background: linear-gradient(105deg, #e4f2ee 0%, #d4eae4 100%);
            border-radius: 32px;
            padding: 48px;
            margin: 40px 0 32px;
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .contacts-hero-icon {
            font-size: 64px;
            color: #2b6c62;
            background: white;
            width: 100px;
            height: 100px;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(43,108,98,0.15);
        }
        .contacts-hero h1 { font-size: 36px; font-weight: 700; color: #1d413c; margin-bottom: 8px; }
        .contacts-hero p  { font-size: 17px; color: #386058; }
        
        .contact-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin: 0 0 40px;
        }
        .contact-card {
            background: white;
            border-radius: 28px;
            padding: 32px 24px;
            text-align: center;
            border: 1px solid #e1efeb;
            transition: all 0.3s;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px rgba(43,108,98,0.1);
        }
        .contact-card-icon {
            width: 64px; height: 64px;
            background: #e4f2ee;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
            font-size: 24px; color: #2b6c62;
        }
        .contact-card h4 {
            font-size: 16px; font-weight: 700;
            color: #527a72; text-transform: uppercase;
            letter-spacing: 0.5px; margin-bottom: 10px;
        }
        .contact-card .value {
            font-size: 17px; font-weight: 600; color: #1d413c;
            margin-bottom: 6px;
        }
        .contact-card .value a {
            color: #2b6c62; text-decoration: none;
        }
        .contact-card .value a:hover { text-decoration: underline; }
        .contact-card .sub {
            font-size: 13px; color: #8aada8;
        }
        .hours-row { display: flex; justify-content: space-between; font-size: 14px; padding: 8px 0; border-bottom: 1px solid #f0f7f5; }
        .hours-row:last-child { border-bottom: none; }
        .hours-day { color: #527a72; }
        .hours-time { font-weight: 600; color: #1d413c; }
        .hours-time.closed { color: #e05c5c; }
        
        .map-block {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid #e1efeb;
            margin-bottom: 32px;
        }
        .map-header {
            padding: 20px 28px;
            border-bottom: 1px solid #f0f7f5;
            display: flex; align-items: center; gap: 12px;
        }
        .map-header i { color: #2b6c62; font-size: 20px; }
        .map-header h3 { font-size: 18px; color: #1d413c; margin: 0; }
        .map-embed {
            width: 100%; height: 280px;
            background: linear-gradient(135deg, #e4f2ee, #d4eae4);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 12px; color: #527a72;
        }
        .map-embed i { font-size: 48px; color: #2b6c62; opacity: 0.5; }
        .map-embed p { font-size: 15px; }
        
        .contact-form-wrap {
            background: white;
            border-radius: 32px;
            padding: 40px;
            border: 1px solid #deece8;
            margin-bottom: 40px;
        }
        .contact-form-wrap h3 {
            font-size: 22px; color: #1a4540; margin-bottom: 6px;
        }
        .contact-form-wrap > p { color: #527a72; margin-bottom: 28px; }
        .contact-form-wrap .form-row { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
        .contact-form-wrap .form-group { flex: 1 1 200px; }
        .contact-form-wrap input,
        .contact-form-wrap textarea {
            width: 100%; padding: 14px 20px;
            border-radius: 16px; border: 1.5px solid #cbd8d4;
            font-size: 15px; background: #fafefe; outline: none;
            font-family: inherit; box-sizing: border-box;
            transition: border-color .2s;
        }
        .contact-form-wrap input:focus,
        .contact-form-wrap textarea:focus { border-color: #2b6c62; }
        .contact-form-wrap textarea { border-radius: 16px; resize: vertical; }
        
        @media (max-width: 700px) {
            .contacts-hero { flex-direction: column; text-align: center; }
            .contact-cards { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .contact-cards { grid-template-columns: 1fr; }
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
</div>
</header>
        <main class="container">
        <!-- HERO -->
        <div class="contacts-hero">
            <div class="contacts-hero-icon"><i class="fas fa-address-book"></i></div>
            <div>
                <h1>Контактная информация</h1>
                <p>Мы всегда рады ответить на ваши вопросы. Выберите удобный способ связи!</p>
            </div>
        </div>

        <!-- КАРТОЧКИ КОНТАКТОВ -->
        <div class="contact-cards">
            <div class="contact-card">
                <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Адрес</h4>
                <div class="value">г. Ярославль, ул. Лесная, 12</div>
                <div class="sub">офис 5, вход с торца, 2-й этаж</div>
            </div>
            <div class="contact-card">
                <div class="contact-card-icon"><i class="fas fa-phone-alt"></i></div>
                <h4>Телефон</h4>
                <div class="value"><a href="tel:+71234567890">+7 (123) 456-78-90</a></div>
                <div class="sub">ежедневно 10:00–20:00</div>
            </div>
            <div class="contact-card">
                <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
                <h4>Email</h4>
                <div class="value"><a href="mailto:club@animals.ru">club@animals.ru</a></div>
                <div class="sub">ответ в течение 24 часов</div>
            </div>
            <div class="contact-card">
                <div class="contact-card-icon"><i class="fas fa-clock"></i></div>
                <h4>Режим работы</h4>
                <div class="hours-row"><span class="hours-day">Пн — Пт</span><span class="hours-time">10:00 — 19:00</span></div>
                <div class="hours-row"><span class="hours-day">Суббота</span><span class="hours-time">11:00 — 16:00</span></div>
                <div class="hours-row"><span class="hours-day">Воскресенье</span><span class="hours-time closed">выходной</span></div>
            </div>
        </div>

<!-- КАРТА -->
<div class="map-block">
    <div class="map-header">
        <i class="fas fa-map-marked-alt"></i>
        <h3>Как нас найти</h3>
    </div>
    <div style="position:relative; overflow:hidden; border-radius:0 0 28px 28px;">
        <iframe 
            src="https://yandex.ru/map-widget/v1/?ll=39.839475%2C57.603203&mode=search&ol=geo&ouri=ymapsbm1%3A%2F%2Fgeo%3Fdata%3DCgg1Nzg5NTE1OBJc0KDQvtGB0YHQuNGPLCDQr9GA0L7RgdC70LDQstC70YwsINCU0L7QvdGB0LrQsNGPINGB0LvQvtCx0L7QtNCwLCDQm9C10YHQvdCw0Y8g0YPQu9C40YbQsCwgMTIiCg2eWx9CFa5pZkI%2C&z=17.15" 
            width="100%" 
            height="400" 
            frameborder="0" 
            allowfullscreen="true" 
            style="display:block; border:0;">
        </iframe>
    </div>
</div>

        <!-- ФОРМА ОБРАТНОЙ СВЯЗИ -->
        <div class="contact-form-wrap">
            <h3>📋 Напишите нам</h3>
            <p>Задайте вопрос или оставьте пожелание — мы обязательно ответим!</p>
            <form action="../php/contact_form.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Ваше имя" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Ваш email" required>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <textarea name="message" rows="5" placeholder="Ваше сообщение..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Отправить сообщение
                </button>
            </form>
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