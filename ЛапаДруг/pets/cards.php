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
    <meta name="description" content="Карточки питомцев клуба — кошки, собаки, грызуны ищут новый дом.">
    <title>Питомцы | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .pets-filters{display:flex;gap:12px;flex-wrap:wrap;margin:24px 0;}
        .pf-btn{padding:10px 22px;border-radius:40px;border:1.5px solid #d4eae4;background:white;color:#2c3e4f;font-size:14px;font-weight:500;cursor:pointer;transition:all .2s;}
        .pf-btn:hover,.pf-btn.active{background:#2b6c62;color:white;border-color:#2b6c62;}
        .cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;margin:24px 0 48px;}
        .animal-card{background:white;border-radius:28px;overflow:hidden;border:1px solid #e1efeb;transition:all .3s;}
        .animal-card:hover{transform:translateY(-6px);box-shadow:0 20px 36px rgba(43,108,98,0.12);}
        .animal-photo{width:100%;height:220px;background:linear-gradient(135deg,#d4eae4,#e4f2ee);display:flex;align-items:center;justify-content:center;font-size:72px;color:#54847a;overflow:hidden;}
        .animal-photo img{width:100%;height:100%;object-fit:cover;}
        .animal-body{padding:20px;}
        .animal-species{font-size:12px;font-weight:600;color:#5e9b8c;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;}
        .animal-name{font-size:20px;font-weight:700;color:#1d413c;margin-bottom:8px;}
        .animal-desc{color:#527a72;font-size:14px;line-height:1.5;margin-bottom:14px;}
        .animal-tags{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;}
        .animal-tag{background:#e4f2ee;color:#2b6c62;padding:4px 12px;border-radius:20px;font-size:13px;}
        .animal-btn{display:block;text-align:center;padding:12px;background:#2b6c62;color:white;border-radius:50px;text-decoration:none;font-weight:600;font-size:14px;transition:background .2s;}
        .animal-btn:hover{background:#1f554c;}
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
                <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-leaf"></i> О клубе <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="../about/history.php"><i class="fas fa-history"></i> История клуба</a>
                        <a href="../about/mission-values.php"><i class="fas fa-flag"></i> Миссия и ценности клуба</a>
                        <a href="../about/team.php"><i class="fas fa-users"></i> Наша команда</a>
                        <a href="../about/contacts.php"><i class="fas fa-address-book"></i> Контактная информация</a>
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
                    <a href="#" class="nav-link"><i class="fas fa-dog"></i> Питомцы <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="cards.php"><i class="fas fa-images"></i> Карточки животных</a>
                        <a href="search.php"><i class="fas fa-search"></i> Найди друга</a>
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
            <h2>🐾 Наши питомцы</h2>
            <p style="font-size:18px;color:#386058;max-width:700px;">Каждый из них ждёт свою семью. Познакомьтесь — возможно, один из них станет вашим лучшим другом!</p>
        </section>
        <div class="pets-filters">
            <button class="pf-btn active" onclick="filterPets(this,'all')">Все</button>
            <button class="pf-btn" onclick="filterPets(this,'cat')">🐱 Кошки</button>
            <button class="pf-btn" onclick="filterPets(this,'dog')">🐶 Собаки</button>
            <button class="pf-btn" onclick="filterPets(this,'other')">🐹 Другие</button>
        </div>
        <div class="cards-grid">
            <div class="animal-card" data-type="cat">
                <div class="animal-photo"><img src="../images/Марсель.jpg" alt="Марсель" onerror="this.parentNode.innerHTML='🐱'"></div>
                <div class="animal-body">
                    <div class="animal-species">Кошка</div>
                    <div class="animal-name">Марсель</div>
                    <div class="animal-desc">Ласковый спокойный котик. Любит сидеть на руках. Привит, стерилизован.</div>
                    <div class="animal-tags"><span class="animal-tag">3 года</span><span class="animal-tag">Самец</span><span class="animal-tag">Привит</span></div>
                    <a href="../about/contacts.php" class="animal-btn"><i class="fas fa-heart"></i> Хочу взять</a>
                </div>
            </div>
            <div class="animal-card" data-type="dog">
                <div class="animal-photo"><img src="../images/Граф.jpg" alt="Граф" onerror="this.parentNode.innerHTML='🐶'"></div>
                <div class="animal-body">
                    <div class="animal-species">Собака · Немецкая овчарка</div>
                    <div class="animal-name">Граф Австрийский</div>
                    <div class="animal-desc">Умный воспитанный пёс. Знает команды. Нужна опытная семья с просторным двором.</div>
                    <div class="animal-tags"><span class="animal-tag">5 лет</span><span class="animal-tag">Самец</span><span class="animal-tag">Обучен</span></div>
                    <a href="../about/contacts.php" class="animal-btn"><i class="fas fa-heart"></i> Хочу взять</a>
                </div>
            </div>
            <div class="animal-card" data-type="other">
                <div class="animal-photo"><img src="../images/Ядерная бомба.jpg" alt="Ядерная бомба" onerror="this.parentNode.innerHTML='🐰'"></div>
                <div class="animal-body">
                    <div class="animal-species">Кролик</div>
                    <div class="animal-name">Ядерная бомба</div>
                    <div class="animal-desc">Активная крольчиха с характером. Обожает морковку и утренние пробежки.</div>
                    <div class="animal-tags"><span class="animal-tag">1 год</span><span class="animal-tag">Самка</span></div>
                    <a href="../about/contacts.php" class="animal-btn"><i class="fas fa-heart"></i> Хочу взять</a>
                </div>
            </div>
            <div class="animal-card" data-type="cat">
                <div class="animal-photo"><img src="../images/Кот.jpg" alt="Игнат" onerror="this.parentNode.innerHTML='🐱'"></div>
                <div class="animal-body">
                    <div class="animal-species">Кошка</div>
                    <div class="animal-name">Игнат</div>
                    <div class="animal-desc">Черно-белый красавец, найден зимой. После лечения полностью здоров, очень общительный.</div>
                    <div class="animal-tags"><span class="animal-tag">2 года</span><span class="animal-tag">Самец</span><span class="animal-tag">Здоров</span></div>
                    <a href="../about/contacts.php" class="animal-btn"><i class="fas fa-heart"></i> Хочу взять</a>
                </div>
            </div>
            <div class="animal-card" data-type="dog">
                <div class="animal-photo"><img src="../images/Лайка.jpg" alt="Лайка+" onerror="this.parentNode.innerHTML='🐶'"></div>
                <div class="animal-body">
                    <div class="animal-species">Собака · Дворняга</div>
                    <div class="animal-name">Лайка</div>
                    <div class="animal-desc">Добрая весёлая собака. Отлично ладит с детьми. Ищет семью с активным образом жизни.</div>
                    <div class="animal-tags"><span class="animal-tag">4 года</span><span class="animal-tag">Самка</span><span class="animal-tag">Привита</span></div>
                    <a href="../about/contacts.php" class="animal-btn"><i class="fas fa-heart"></i> Хочу взять</a>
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
        function filterPets(btn, type) {
            document.querySelectorAll('.pf-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.animal-card').forEach(c => {
                c.style.display = (type==='all' || c.dataset.type===type) ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>
