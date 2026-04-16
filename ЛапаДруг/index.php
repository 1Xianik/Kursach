<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $isLoggedIn ? htmlspecialchars($_SESSION['user_name']) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
    <meta name="description" content="Клуб любителей животных — сообщество заботливых людей. Помогаем приютам, находим дом питомцам, проводим мероприятия.">
    <meta name="keywords" content="клуб животных, волонтёры, приют для животных, помощь животным, найти питомца">
    <title>Главная | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
    <style>
        .pet-card { cursor: pointer; }
        .pet-card:hover .pet-card-image img { transform: scale(1.05); }
        /* Textarea for form */
        .form-textarea {
            width: 100%; padding: 16px 22px; border-radius: 20px;
            border: 1px solid #cbd8d4; background: #fefefe;
            font-size: 16px; font-family: inherit; resize: vertical;
            min-height: 100px; outline: none; box-sizing: border-box;
        }
        .form-textarea:focus { border-color: #2b6c62; }
    </style>
</head>
<body>
    <!-- ШАПКА -->
    <header class="header">
        <div class="container header-row">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-paw"></i></div>
                <div class="logo-text">ЛапаДруг</div>
            </div>

            <!-- НАВИГАЦИЯ -->
            <ul class="nav-menu">
                <li class="nav-item"><a href="index.php" class="nav-link"><i class="fas fa-home"></i> Главная</a></li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-leaf"></i> О клубе <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="about/history.php"><i class="fas fa-history"></i> История клуба</a>
                        <a href="about/mission-values.php"><i class="fas fa-flag"></i> Миссия и ценности</a>
                        <a href="about/team.php"><i class="fas fa-users"></i> Наша команда</a>
                        <a href="about/contacts.php"><i class="fas fa-address-book"></i> Контакты</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-calendar-alt"></i> События <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="events/feed.php"><i class="fas fa-stream"></i> Лента событий</a>
                        <a href="events/calendar.php"><i class="fas fa-calendar-check"></i> Мероприятия</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-dog"></i> Питомцы <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="pets/cards.php"><i class="fas fa-images"></i> Карточки животных</a>
                        <a href="pets/search.php"><i class="fas fa-search"></i> Найди друга</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-hand-holding-heart"></i> Помощь <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="help/support.php"><i class="fas fa-gift"></i> Способы поддержки</a>
                        <a href="help/volunteer.php"><i class="fas fa-clipboard-list"></i> Стать волонтёром</a>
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
                    <a href="auth/profile.php"><i class="fas fa-id-badge"></i> Личный профиль</a>
                    <a href="php/logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a>
                </div>
            </div>
            <?php else: ?>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="auth/login.html" class="login-btn" style="text-decoration:none;">
                    <i class="fas fa-sign-in-alt"></i> Войти
                </a>
                <a href="auth/register.html" class="btn btn-primary" style="padding:10px 18px;font-size:14px;text-decoration:none;">
                    <i class="fas fa-user-plus"></i> Регистрация
                </a>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <main class="container">
        <section class="hero">
            <div class="hero-text">
                <h1 class="hero-title">Присоединяйтесь к <span class="hero-highlight">НАМ!</span></h1>
                <p class="hero-desc">Вступайте в сообщество заботливых людей. Помогаем приютам, находим семью питомцам, делимся опытом.</p>
                <div class="btn-group">
                    <a href="#form-join" class="btn btn-primary"><i class="fas fa-paw"></i> Вступить в клуб</a>
                    <a href="help/support.php" class="btn btn-outline"><i class="fas fa-donate"></i> Помочь приюту</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="images/Щепа.jpg" alt="Щепа — питомец клуба" class="hero-img">
            </div>
        </section>

        <!-- ВИДЖЕТЫ -->
                <!-- СОВЕТ ДНЯ — на всю ширину -->
        <div class="widget-card" style="margin-bottom:48px;">
            <div class="widget-title">
                <i class="fas fa-lightbulb"></i>
                <span>Полезный совет дня</span>
            </div>
            <div style="display:flex; gap:32px; align-items:center; flex-wrap:wrap;">
                <div class="tip-content" style="flex:2; min-width:260px;">
                    <i class="fas fa-quote-left"></i>
                    Регулярно проверяйте миски вашего питомца: пластик может вызывать аллергию. Лучше выбирать керамику или нержавеющую сталь — они безопаснее и легче моются.
                </div>
                <div style="flex:1; min-width:200px; text-align:center;">
                    <a href="pets/cards.php" class="btn btn-primary" style="display:inline-block;text-decoration:none;margin-bottom:12px;">
                        <i class="fas fa-paw"></i> Смотреть питомцев
                    </a>
                    <div class="tip-footer" style="justify-content:center;">
                        <i class="fas fa-pencil-alt"></i>
                        <span>Советы от наших ветеринаров</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ПРЕИМУЩЕСТВА -->
        <section class="advantages">
            <div class="advantage-item">
                <i class="fas fa-people-arrows"></i>
                <h4>Встречи и лекции</h4>
                <p>Кинологи, ветеринары, опытные владельцы — учимся заботиться о питомцах правильно.</p>
            </div>
            <div class="advantage-item">
                <i class="fas fa-hand-holding-heart"></i>
                <h4>Помощь приютам</h4>
                <p>Регулярные выезды в приюты, сбор корма, лекарств и финансовая помощь.</p>
            </div>
            <div class="advantage-item">
                <i class="fas fa-users"></i>
                <h4>Дружное комьюнити</h4>
                <p>Обсуждаем, делимся опытом, поддерживаем друг друга в трудных ситуациях.</p>
            </div>
        </section>

        <!-- ФОРМА ВСТУПЛЕНИЯ -->
        <section class="form-join" id="form-join">
            <h2 class="form-title">📋 Записаться в клуб или задать вопрос</h2>
            <p class="form-subtitle">Оставьте свои данные — мы свяжемся с вами в течение 24 часов!</p>
            <form action="php/join_form.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Ваше имя" id="name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="+7 (900) 000-00-00" id="phone" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" id="email" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <select name="pet_type" class="form-select">
                            <option value="Нет питомца">Тип питомца</option>
                            <option value="Собака">Собака</option>
                            <option value="Кошка">Кошка</option>
                            <option value="Другое">Другое</option>
                            <option value="Нет питомца">Нет питомца</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1 1 100%;">
                        <textarea name="message" class="form-textarea" placeholder="Ваш вопрос или пожелание (необязательно)..."></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Отправить</button>
                    </div>
                </div>
            </form>
        </section>

        <!-- КАРТОЧКИ ПИТОМЦЕВ -->
        <div class="pets-header">
            <h3><i class="fas fa-dog"></i> Ищут семью</h3>
            <a href="pets/cards.php" class="pets-link">Все питомцы →</a>
        </div>
        <div class="pets-grid">
            <a href="pets/cards.php" class="pet-card" style="text-decoration:none;display:block;color:inherit;">
                <div class="pet-card-image">
                    <img src="images/Марсель.jpg" alt="Марсель" class="hero-img">
                </div>
                <h4 class="pet-card-title">Марсель</h4>
                <span class="pet-card-tag">Кот, 3 года</span>
            </a>
            <a href="pets/cards.php" class="pet-card" style="text-decoration:none;display:block;color:inherit;">
                <div class="pet-card-image">
                    <img src="images/Граф.jpg" alt="Граф" class="hero-img">
                </div>
                <h4 class="pet-card-title">Граф Австрийский</h4>
                <span class="pet-card-tag">Собака, 5 лет</span>
            </a>
            <a href="pets/cards.php" class="pet-card" style="text-decoration:none;display:block;color:inherit;">
                <div class="pet-card-image">
                    <img src="images/Ядерная бомба.jpg" alt="Ядерная бомба" class="hero-img">
                </div>
                <h4 class="pet-card-title">Ядерная бомба</h4>
                <span class="pet-card-tag">Кролик, 1 год</span>
            </a>
        </div>
    </main>

    <!-- ФУТЕР -->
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
                        <li><a href="about/history.php">О клубе</a></li>
                        <li><a href="events/calendar.php">Мероприятия</a></li>
                        <li><a href="pets/cards.php">Питомцы</a></li>
                        <li><a href="help/support.php">Помощь</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Помощь</h4>
                    <ul class="footer-links">
                        <li><a href="help/support.php"><i class="fas fa-gift"></i> Способы поддержки</a></li>
                        <li><a href="help/volunteer.php"><i class="fas fa-hands-helping"></i> Волонтёрство</a></li>
                        <li><a href="about/contacts.php"><i class="fas fa-envelope"></i> Написать нам</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">© 2026 Клуб любителей животных. Все права защищены.</div>
        </div>
    </footer>

    <script src="javascript/indexScript.js"></script>
    <script>
        // Уведомления после отправки формы
        const params = new URLSearchParams(window.location.search);
        const msg = params.get('success') || params.get('error') || params.get('info');
        if (msg) {
            alert(decodeURIComponent(msg));
            history.replaceState({}, '', window.location.pathname);
        }
    </script>
</body>
</html>
