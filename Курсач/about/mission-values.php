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
    <title>Миссия и ценности | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="header">
        <div class="container header-row">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-paw"></i></div>
                <div class="logo-text">ЛапаДруг</div>
            </div>
    <!-- ШАПКА (такая же, как в history.html) -->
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
        <section class="page-content">
            <h2>Наша миссия</h2>
            
            <div style="background: #e4f2ee; border-radius: 28px; padding: 40px; text-align: center; margin-bottom: 40px;">
                <i class="fas fa-quote-left" style="font-size: 48px; color: #2b6c62; opacity: 0.3; margin-bottom: 20px;"></i>
                <p style="font-size: 24px; font-weight: 500; color: #1d413c; max-width: 800px; margin: 0 auto;">Мы стремимся создать общество, в котором каждое животное чувствует заботу и уважение.</p>
            </div>
            
            <p>Наша цель - не просто помогать отдельным питомцам, но и менять отношение людей к братьям нашим меньшим через образование, личный пример и поддержку. Мы верим, что ответственное отношение к животным начинается с знаний и неравнодушия.</p>
            
            <h2 style="margin-top: 50px;">Наши ценности</h2>
            
            <ul class="values-list">
                <li>
                    <div>
                        <strong>Гуманность - </strong>
                        <span>Каждое животное заслуживает достойной жизни и уважения. Мы выступаем против жестокости и равнодушия.</span>
                    </div>
                </li>
                <li>
                    <div>
                        <strong>Ответственность - </strong>
                        <span>Мы отвечаем за тех, кого приручили, и за тех, кому помогаем. Каждое наше действие имеет значение.</span>
                    </div>
                </li>
                <li>
                    <div>
                        <strong>Единство - </strong>
                        <span>Вместе мы сила - только сообща можно изменить мир к лучшему. Мы объединяем людей вокруг общей цели.</span>
                    </div>
                </li>
                <li>
                    <div>
                        <strong>Просвещение - </strong>
                        <span>Мы делимся знаниями об уходе, лечении и воспитании животных, чтобы каждый владелец был счастлив со своим питомцем.</span>
                    </div>
                </li>
                <li>
                    <div>
                        <strong>Экологичность - </strong>
                        <span>Мы заботимся не только о животных, но и об окружающей среде, пропагандируя ответственное потребление.</span>
                    </div>
                </li>
            </ul>
        </section>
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