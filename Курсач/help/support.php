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
    <meta name="description" content="Способы поддержать клуб любителей животных — пожертвования, передача корма, вещей и волонтёрство.">
    <title>Способы поддержки | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .support-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; margin: 40px 0; }
        .support-card { background: white; border-radius: 28px; padding: 36px 28px; border: 1px solid #e1efeb; text-align: center; transition: all 0.3s; }
        .support-card:hover { transform: translateY(-6px); box-shadow: 0 20px 36px rgba(43,108,98,0.12); }
        .support-icon { width: 72px; height: 72px; background: #e4f2ee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; color: #2b6c62; }
        .support-card h3 { font-size: 20px; color: #1d413c; margin-bottom: 12px; }
        .support-card p { color: #527a72; line-height: 1.6; margin-bottom: 20px; }
        .support-card .btn { display: inline-block; text-decoration: none; }
        .donate-block { background: linear-gradient(105deg, #e4f2ee, #d4eae4); border-radius: 32px; padding: 48px; text-align: center; margin: 40px 0; }
        .donate-block h2 { font-size: 32px; color: #1d413c; margin-bottom: 16px; }
        .donate-block p { font-size: 18px; color: #386058; margin-bottom: 32px; }
        .donate-amounts { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-bottom: 28px; }
        .amount-btn { padding: 14px 28px; border-radius: 50px; border: 2px solid #2b6c62; background: white; color: #2b6c62; font-size: 18px; font-weight: 700; cursor: pointer; transition: all 0.2s; }
        .amount-btn:hover, .amount-btn.active { background: #2b6c62; color: white; }
        .needs-list { background: white; border-radius: 28px; padding: 36px; margin: 28px 0; }
        .need-item { display: flex; align-items: center; gap: 16px; padding: 16px 0; border-bottom: 1px solid #f0f7f5; }
        .need-item:last-child { border-bottom: none; }
        .need-item i { font-size: 24px; color: #2b6c62; width: 36px; text-align: center; }
        .need-item h4 { margin-bottom: 4px; color: #1d413c; }
        .need-item p { color: #527a72; font-size: 14px; margin: 0; }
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
                        <a href="../events/feed.php"><i class="fas fa-stream"></i> Лента событий</a>
                        <a href="../events/calendar.php"><i class="fas fa-calendar-check"></i> Мероприятия</a>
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
                        <a href="support.php"><i class="fas fa-gift"></i> Способы поддержки</a>
                        <a href="volunteer.php"><i class="fas fa-clipboard-list"></i> Стать волонтёром</a>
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
            <h2>💝 Способы поддержки</h2>
            <p style="font-size:18px; color:#386058; max-width:800px;">Каждая помощь важна — будь то 100 рублей, мешок корма или час вашего времени. Вместе мы меняем жизни животных к лучшему.</p>
        </section>

        <!-- Карточки способов помощи -->
        <div class="support-grid">
            <div class="support-card">
                <div class="support-icon"><i class="fas fa-ruble-sign"></i></div>
                <h3>Финансовая помощь</h3>
                <p>Пожертвования идут на лечение животных, покупку корма и оборудование для приютов-партнёров.</p>
                <a href="#donate" class="btn btn-primary">Пожертвовать</a>
            </div>
            <div class="support-card">
                <div class="support-icon"><i class="fas fa-box-open"></i></div>
                <h3>Корм и вещи</h3>
                <p>Принимаем сухой и влажный корм, подстилки, игрушки, поводки, переноски в хорошем состоянии.</p>
                <a href="../about/contacts.php" class="btn btn-outline">Узнать адрес</a>
            </div>
            <div class="support-card">
                <div class="support-icon"><i class="fas fa-home"></i></div>
                <h3>Передержка</h3>
                <p>Временно приютить животное у себя дома, пока мы ищем ему постоянную семью. Мы обеспечиваем кормом и ветпомощью.</p>
                <a href="volunteer.php" class="btn btn-outline">Подать заявку</a>
            </div>
            <div class="support-card">
                <div class="support-icon"><i class="fas fa-share-alt"></i></div>
                <h3>Рассказать друзьям</h3>
                <p>Поделитесь информацией о наших питомцах в соцсетях — это бесплатно и может спасти жизнь животного!</p>
                <a href="../pets/cards.php" class="btn btn-outline">Карточки питомцев</a>
            </div>
        </div>

        <!-- Блок пожертвования -->
        <div class="donate-block" id="donate">
            <h2>💳 Финансовая поддержка</h2>
            <p>Выберите сумму пожертвования или введите свою</p>
            <div class="donate-amounts">
                <button class="amount-btn" onclick="selectAmount(this, 100)">100 ₽</button>
                <button class="amount-btn" onclick="selectAmount(this, 300)">300 ₽</button>
                <button class="amount-btn active" onclick="selectAmount(this, 500)">500 ₽</button>
                <button class="amount-btn" onclick="selectAmount(this, 1000)">1000 ₽</button>
                <button class="amount-btn" onclick="selectAmount(this, 0)">Своя</button>
            </div>
            <input type="number" id="customAmount" placeholder="Введите сумму" min="10"
                style="padding:14px 24px; border-radius:50px; border:2px solid #2b6c62; font-size:18px; text-align:center; width:200px; display:none; margin-bottom:20px;">
            <br>
            <button class="btn btn-primary" style="font-size:18px; padding:16px 48px;" onclick="alert('Реквизиты: Сбербанк 4276 XXXX XXXX XXXX\nПолучатель: Клуб любителей животных\nСпасибо за вашу поддержку! 💚')">
                <i class="fas fa-heart"></i> Пожертвовать
            </button>
            <p style="margin-top:20px; font-size:14px; color:#527a72;">
                <i class="fas fa-lock"></i> Безопасный платёж · Реквизиты Сбербанк
            </p>
        </div>

        <!-- Что нужно прямо сейчас -->
        <section class="page-content" style="margin-top:0;">
            <h3 style="font-size:24px; color:#1d413c; margin-bottom:20px;">📦 Что нужно прямо сейчас</h3>
            <div class="needs-list">
                <div class="need-item">
                    <i class="fas fa-drumstick-bite"></i>
                    <div><h4>Сухой корм для кошек</h4><p>Эконом и премиум класс, любой объём. Особенно нужен для котят.</p></div>
                </div>
                <div class="need-item">
                    <i class="fas fa-pills"></i>
                    <div><h4>Противопаразитарные средства</h4><p>Капли от блох и клещей, таблетки от глистов для кошек и собак.</p></div>
                </div>
                <div class="need-item">
                    <i class="fas fa-tshirt"></i>
                    <div><h4>Одежда для собак (размер S–M)</h4><p>Зимние комбинезоны и попоны для маленьких собак.</p></div>
                </div>
                <div class="need-item">
                    <i class="fas fa-bed"></i>
                    <div><h4>Лежанки и переноски</h4><p>Для транспортировки животных и обустройства мест в приюте.</p></div>
                </div>
                <div class="need-item">
                    <i class="fas fa-syringe"></i>
                    <div><h4>Помощь в оплате операций</h4><p>Сейчас трём животным требуется хирургическое лечение — нужно 28 000 ₽.</p></div>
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

    <script src="../javascript/script.js"></script>
    <script>
        function selectAmount(btn, amount) {
            document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const custom = document.getElementById('customAmount');
            custom.style.display = amount === 0 ? 'inline-block' : 'none';
        }
    </script>
</body>
</html>
