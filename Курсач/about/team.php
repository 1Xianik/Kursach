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
    <title>Наша команда | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Дополнительные стили для карточек команды */
        .team-section { margin-bottom: 40px; }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .team-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 8px 26px rgba(74, 109, 100, 0.08);
            border: 1px solid #e1efeb;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px rgba(43, 108, 98, 0.15);
            border-color: #b8d4cd;
        }
        .team-card-photo {
            width: 100%;
            height: 280px;
            overflow: hidden;
            position: relative;
        }
        .team-card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.5s ease;
        }
        .team-card:hover .team-card-photo img { transform: scale(1.05); }
        .team-card-content {
            padding: 24px 22px 22px;
            background: white;
            flex: 1;
        }
        .team-card-name {
            font-size: 22px;
            font-weight: 700;
            color: #1d413c;
            margin-bottom: 6px;
        }
        .team-card-role {
            color: #2b6c62;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 12px;
            display: inline-block;
            background: #e4f2ee;
            padding: 5px 14px;
            border-radius: 30px;
        }
        .team-card-desc {
            color: #4f6f69;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 18px;
        }
        .team-card-social {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            border-top: 1px solid #e1efeb;
            padding-top: 18px;
        }
        .team-card-social a {
            color: #5e9b8c;
            font-size: 18px;
            transition: all 0.2s;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f2f7f5;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .team-card-social a:hover {
            background: #2b6c62;
            color: white;
            transform: translateY(-3px);
        }
        /* Фильтр по ролям */
        .team-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 30px 0 20px;
            justify-content: center;
        }
        .filter-btn {
            background: white;
            border: 1px solid #d4eae4;
            border-radius: 40px;
            padding: 10px 22px;
            font-size: 15px;
            font-weight: 500;
            color: #2c3e4f;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-btn:hover {
            background: #e4f2ee;
            border-color: #2b6c62;
        }
        .filter-btn.active {
            background: #2b6c62;
            color: white;
            border-color: #2b6c62;
        }
        /* Статистика команды */
        .team-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 25px;
            margin: 40px 0;
            text-align: center;
        }
        .stat-item {
            background: #f7fbfa;
            padding: 25px 15px;
            border-radius: 28px;
            border: 1px solid #d4eae4;
        }
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #2b6c62;
            line-height: 1.2;
        }
        .stat-label {
            color: #386058;
            font-size: 16px;
        }
        /* Вакансии */
        .vacancies-section {
            background: #e4f2ee;
            border-radius: 28px;
            padding: 40px;
            margin: 40px 0;
        }
        .vacancy-item {
            background: white;
            border-radius: 20px;
            padding: 20px 25px;
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            border-left: 6px solid #2b6c62;
        }
        .vacancy-title {
            font-size: 18px;
            font-weight: 600;
            color: #1d413c;
        }
        .vacancy-desc {
            color: #4f6f69;
            font-size: 15px;
        }
        .vacancy-tag {
            background: #e4f2ee;
            padding: 5px 15px;
            border-radius: 30px;
            color: #2b6c62;
            font-weight: 500;
            font-size: 14px;
        }
        @media (max-width: 600px) {
            .vacancy-item { flex-direction: column; align-items: flex-start; gap: 10px; }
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
                        <a href="../help/support.php"><i class="fas fa-gift"></i>Способы поддержки</a>
                        <a href="../help/volunteer.php"><i class="fas fa-clipboard-list"></i>Стать волонтёром</a>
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
        <!-- Заголовок страницы -->
        <section class="page-content" style="padding-bottom: 30px;">
            <h2 style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-users" style="background: #d4ebe7; padding: 15px; border-radius: 20px; color: #2b6c62;"></i>
                Наша команда
            </h2>
            <p style="font-size: 18px; max-width: 800px;">В клубе работают замечательные люди — волонтёры, ветеринары, кинологи и просто неравнодушные жители. Познакомьтесь с ними поближе!</p>
        </section>

        <!-- Статистика команды -->
        <div class="team-stats">
            <div class="stat-item"> <div class="stat-number">12</div> <div class="stat-label">постоянных сотрудников</div> </div>
            <div class="stat-item"> <div class="stat-number">25+</div> <div class="stat-label">активных волонтёров</div> </div>
            <div class="stat-item"> <div class="stat-number">7</div> <div class="stat-label">ветеринарных врачей</div> </div>
            <div class="stat-item"> <div class="stat-number">3</div> <div class="stat-label">зоопсихолога</div> </div>
        </div>

        <!-- Фильтр по ролям -->
        <div style="text-align: center; margin-bottom: 20px;">
            <h3 style="color: #1d413c; margin-bottom: 15px;">Наши специалисты</h3>
            <div class="team-filter">
                <button class="filter-btn active" onclick="filterTeam('all')">Все</button>
                <button class="filter-btn" onclick="filterTeam('Руководство')">Руководство</button>
                <button class="filter-btn" onclick="filterTeam('Ветеринары')">Ветеринары</button>
                <button class="filter-btn" onclick="filterTeam('Зоопсихологи')">Зоопсихологи</button>
                <button class="filter-btn" onclick="filterTeam('Волонтёры')">Волонтёры</button>
            </div>
        </div>

        <!-- Карточки команды -->
        <div class="team-grid" id="teamContainer">
            <!-- Руководство -->
            <div class="team-card" data-role="Руководство">
                <div class="team-card-photo"><img src="../images/team/anna.jpg" alt="Анна Смирнова" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Анна Смирнова</div>
                    <div class="team-card-role">Основатель, руководитель</div>
                    <div class="team-card-desc">Кинолог с 10-летним стажем. Вдохновитель и идейный лидер клуба. Организует мероприятия и координирует волонтёров.</div>
                    <div class="team-card-social">
                        <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-vk"></i></a> <a href="#"><i class="fab fa-instagram"></i></a> <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
            <!-- Ветеринары -->
            <div class="team-card" data-role="Ветеринары">
                <div class="team-card-photo"><img src="../images/team/dmitry.jpg" alt="Дмитрий Волков" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Дмитрий Волков</div>
                    <div class="team-card-role">Ветеринарный врач</div>
                    <div class="team-card-desc">Проводит бесплатные осмотры, вакцинацию, помогает в приютах. Специалист по экзотическим животным.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-vk"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <!-- Зоопсихологи -->
            <div class="team-card" data-role="Зоопсихологи">
                <div class="team-card-photo"><img src="../images/team/elena.jpg" alt="Елена Зайцева" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Елена Зайцева</div>
                    <div class="team-card-role">Зоопсихолог</div>
                    <div class="team-card-desc">Помогает наладить контакт между питомцем и хозяином, проводит консультации по поведению животных.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-instagram"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <!-- Волонтёры -->
            <div class="team-card" data-role="Волонтёры">
                <div class="team-card-photo"><img src="../images/team/mikhail.jpg" alt="Михаил Соколов" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Михаил Соколов</div>
                    <div class="team-card-role">Координатор волонтёров</div>
                    <div class="team-card-desc">Отвечает за организацию выездов в приюты, сбор помощи и координацию добровольцев.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-vk"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <div class="team-card" data-role="Волонтёры">
                <div class="team-card-photo"><img src="../images/team/olga.jpg" alt="Ольга Новикова" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Ольга Новикова</div>
                    <div class="team-card-role">Фотограф</div>
                    <div class="team-card-desc">Делает трогательные фото животных для соцсетей и помогает питомцам найти новый дом.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-instagram"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <div class="team-card" data-role="Волонтёры">
                <div class="team-card-photo"><img src="../images/team/alexey.jpg" alt="Алексей Морозов" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Алексей Морозов</div>
                    <div class="team-card-role">Юрист</div>
                    <div class="team-card-desc">Консультирует по вопросам опеки, помощи животным и юридической защиты.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-vk"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <div class="team-card" data-role="Ветеринары">
                <div class="team-card-photo"><img src="../images/team/natalia.jpg" alt="Наталья Петрова" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Наталья Петрова</div>
                    <div class="team-card-role">Ветеринарный врач</div>
                    <div class="team-card-desc">Специализируется на лечении кошек и собак. Проводит операции и УЗИ.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-instagram"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
            <div class="team-card" data-role="Зоопсихологи">
                <div class="team-card-photo"><img src="../images/team/sergey.jpg" alt="Сергей Козлов" onerror="this.style.display='none'"></div>
                <div class="team-card-content">
                    <div class="team-card-name">Сергей Козлов</div>
                    <div class="team-card-role">Зоопсихолог, кинолог</div>
                    <div class="team-card-desc">Помогает в воспитании и дрессировке собак, работает с проблемным поведением.</div>
                    <div class="team-card-social"> <a href="#"><i class="fab fa-telegram"></i></a> <a href="#"><i class="fab fa-vk"></i></a> <a href="#"><i class="fas fa-envelope"></i></a> </div>
                </div>
            </div>
        </div>

        <!-- Секция "Присоединяйтесь к команде" -->
        <div class="vacancies-section">
            <h3 style="font-size: 28px; margin-bottom: 20px; color: #1d413c;">🌟 Хотите стать частью команды?</h3>
            <p style="font-size: 18px; margin-bottom: 30px; color: #386058;">Мы всегда рады активным и неравнодушным людям! Открытые вакансии:</p>
            <div class="vacancy-item"> <div> <div class="vacancy-title">Ветеринарный врач</div> <div class="vacancy-desc">Помощь в приютах, проведение осмотров, вакцинация</div> </div> <span class="vacancy-tag">гибкий график</span> </div>
            <div class="vacancy-item"> <div> <div class="vacancy-title">Фотограф</div> <div class="vacancy-desc">Фотосессии животных для соцсетей и поиска дома</div> </div> <span class="vacancy-tag">выездной характер</span> </div>
            <div class="vacancy-item"> <div> <div class="vacancy-title">Координатор волонтёров</div> <div class="vacancy-desc">Организация смен в приютах, сбор помощи</div> </div> <span class="vacancy-tag">опыт приветствуется</span> </div>
            <div class="vacancy-item"> <div> <div class="vacancy-title">Помощник на мероприятиях</div> <div class="vacancy-desc">Помощь в проведении ярмарок, лекций, выставок</div> </div> <span class="vacancy-tag">разово или постоянно</span> </div>
            <div style="text-align: center; margin-top: 30px;">
                <a href="../help/volunteer.php" class="btn btn-primary" style="padding: 16px 40px;"><i class="fas fa-hand-holding-heart"></i> Стать волонтёром</a>
            </div>
        </div>

        <!-- Отзывы о команде -->
        <section class="page-content" style="margin-top: 20px;">
            <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px;"> <i class="fas fa-star" style="color: #ffb347;"></i> Что говорят о нашей команде </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 25px;">
                <div style="background: #f7fbfa; padding: 25px; border-radius: 24px; border: 1px solid #d4eae4;">
                    <i class="fas fa-quote-left" style="color: #2b6c62; opacity: 0.3; font-size: 24px; margin-bottom: 10px;"></i>
                    <p style="margin-bottom: 20px;">Анна помогла нам подобрать щенка и дала множество советов по воспитанию. Огромное спасибо!</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #d4eae4; display: flex; align-items: center; justify-content: center; color: #2b6c62;"><i class="fas fa-user-circle fa-2x"></i></div>
                        <div> <strong>Екатерина</strong> <div style="color: #4f6f69;">волонтёр</div> </div>
                    </div>
                </div>
                <div style="background: #f7fbfa; padding: 25px; border-radius: 24px; border: 1px solid #d4eae4;">
                    <i class="fas fa-quote-left" style="color: #2b6c62; opacity: 0.3; font-size: 24px; margin-bottom: 10px;"></i>
                    <p style="margin-bottom: 20px;">Дмитрий спас нашего кота, сделал сложную операцию. Врач от Бога!</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #d4eae4; display: flex; align-items: center; justify-content: center; color: #2b6c62;"><i class="fas fa-user-circle fa-2x"></i></div>
                        <div> <strong>Михаил</strong> <div style="color: #4f6f69;">посетитель</div> </div>
                    </div>
                </div>
                <div style="background: #f7fbfa; padding: 25px; border-radius: 24px; border: 1px solid #d4eae4;">
                    <i class="fas fa-quote-left" style="color: #2b6c62; opacity: 0.3; font-size: 24px; margin-bottom: 10px;"></i>
                    <p style="margin-bottom: 20px;">Очень дружная и профессиональная команда. Рада быть частью этого клуба!</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #d4eae4; display: flex; align-items: center; justify-content: center; color: #2b6c62;"><i class="fas fa-user-circle fa-2x"></i></div>
                        <div> <strong>Алина</strong> <div style="color: #4f6f69;">волонтёр</div> </div>
                    </div>
                </div>
            </div>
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
    <script>
        // Фильтрация карточек по ролям
        function filterTeam(role) {
            const cards = document.querySelectorAll('.team-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // Обновляем активную кнопку
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.trim() === role || (role === 'all' && btn.textContent.trim() === 'Все')) {
                    btn.classList.add('active');
                }
            });

            // Фильтруем карточки
            cards.forEach(card => {
                if (role === 'all') {
                    card.style.display = 'flex';
                } else {
                    const cardRole = card.getAttribute('data-role');
                    card.style.display = (cardRole === role) ? 'flex' : 'none';
                }
            });
        }
        
        // Обработка ошибок загрузки изображений
        document.querySelectorAll('.team-card-photo img').forEach(img => {
            img.onerror = function() {
                this.style.display = 'none';
                const parent = this.parentNode;
                const icon = document.createElement('i');
                icon.className = 'fas fa-user-circle fa-5x';
                icon.style.color = '#2b6c62';
                icon.style.opacity = '0.3';
                parent.appendChild(icon);
            };
        });
    </script>
</body>
</html>