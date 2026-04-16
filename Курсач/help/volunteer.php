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
    <meta name="description" content="Стать волонтёром клуба любителей животных — заполните форму и помогайте вместе с нами.">
    <title>Стать волонтёром | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .vol-hero { background: linear-gradient(105deg, #e4f2ee, #d4eae4); border-radius: 32px; padding: 56px 48px; margin: 40px 0 32px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:30px; }
        .vol-hero h1 { font-size: 40px; font-weight:700; color: #1d413c; margin-bottom:16px; }
        .vol-hero p { font-size: 18px; color: #386058; max-width: 500px; }
        .vol-hero-icon { font-size: 100px; color: #54847a; }
        .steps { display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin: 32px 0; }
        .step { background:white; border-radius:24px; padding:28px 20px; text-align:center; border:1px solid #e1efeb; }
        .step-num { width:48px; height:48px; background:#2b6c62; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:700; margin: 0 auto 16px; }
        .step h4 { color:#1d413c; margin-bottom:8px; }
        .step p { color:#527a72; font-size:14px; }
        .vol-form-wrap { background:white; border-radius:32px; padding:48px; border:1px solid #deece8; margin:32px 0; }
        .vol-form-wrap h2 { font-size:26px; color:#1a4540; margin-bottom:8px; }
        .vol-form-wrap p { color:#527a72; margin-bottom:28px; }
        .form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:20px; }
        .form-field { display:flex; flex-direction:column; gap:8px; }
        .form-field label { font-weight:600; font-size:14px; color:#2c3e4f; }
        .form-field input, .form-field select, .form-field textarea { padding:14px 20px; border-radius:16px; border:1.5px solid #cbd8d4; font-size:15px; background:#fafefe; outline:none; transition: border-color .2s; font-family:inherit; }
        .form-field input:focus, .form-field select:focus, .form-field textarea:focus { border-color:#2b6c62; }
        .form-field.full { grid-column: 1/-1; }
        .checkbox-group { display:flex; flex-direction:column; gap:10px; }
        .checkbox-item { display:flex; align-items:center; gap:12px; cursor:pointer; }
        .checkbox-item input[type=checkbox] { width:18px; height:18px; accent-color:#2b6c62; cursor:pointer; }
        .success-msg { background:#f0faf7; border:1px solid #c3e6de; border-radius:16px; padding:20px; margin-top:20px; color:#2b6c62; display:none; }
        @media(max-width:700px){ .form-grid{grid-template-columns:1fr;} .vol-hero{flex-direction:column; text-align:center;} }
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
        <!-- Герой -->
        <div class="vol-hero">
            <div>
                <h1>🤝 Стать волонтёром</h1>
                <p>Волонтёрство — это возможность изменить жизнь животного и почувствовать себя частью чего-то большого и важного.</p>
                <a href="#vol-form" class="btn btn-primary" style="margin-top:24px; display:inline-block; text-decoration:none;">
                    <i class="fas fa-paper-plane"></i> Заполнить анкету
                </a>
            </div>
            <div class="vol-hero-icon"><i class="fas fa-hands-helping"></i></div>
        </div>

        <!-- Как всё работает -->
        <section class="page-content" style="padding-bottom:20px;">
            <h3 style="font-size:24px; color:#1d413c; margin-bottom:20px;">Как стать волонтёром</h3>
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <h4>Заполните анкету</h4>
                    <p>Расскажите о себе, своих интересах и возможностях.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <h4>Знакомство</h4>
                    <p>Наш куратор свяжется с вами для короткой беседы.</p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <h4>Первый выезд</h4>
                    <p>Участвуйте в мероприятии клуба с наставником.</p>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <h4>Вы волонтёр!</h4>
                    <p>Получаете удостоверение и статус в личном кабинете.</p>
                </div>
            </div>
        </section>

        <!-- Форма -->
        <div class="vol-form-wrap" id="vol-form">
            <h2>📋 Анкета волонтёра</h2>
            <p>Заполните форму — мы ответим в течение 2 рабочих дней.</p>

            <form id="volunteerForm" action="../php/volunteer_form.php" method="POST">
                <div class="form-grid">
                    <div class="form-field">
                        <label><i class="fas fa-user"></i> Имя и фамилия *</label>
                        <input type="text" name="name" placeholder="Иван Иванов" required>
                    </div>
                    <div class="form-field">
                        <label><i class="fas fa-birthday-cake"></i> Возраст *</label>
                        <input type="number" name="age" placeholder="Ваш возраст" min="14" max="99" required>
                    </div>
                    <div class="form-field">
                        <label><i class="fas fa-phone"></i> Телефон *</label>
                        <input type="tel" name="phone" placeholder="+7 (900) 000-00-00" required>
                    </div>
                    <div class="form-field">
                        <label><i class="fas fa-envelope"></i> Email *</label>
                        <input type="email" name="email" placeholder="example@mail.ru" required>
                    </div>
                    <div class="form-field">
                        <label><i class="fas fa-city"></i> Район проживания</label>
                        <input type="text" name="district" placeholder="Например: Ленинский район">
                    </div>
                    <div class="form-field">
                        <label><i class="fas fa-clock"></i> Доступное время</label>
                        <select name="availability">
                            <option value="">Выберите...</option>
                            <option value="weekdays">Будни (днём)</option>
                            <option value="evenings">Вечера (18:00–21:00)</option>
                            <option value="weekends">Только выходные</option>
                            <option value="flexible">Гибкий график</option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label><i class="fas fa-hands-helping"></i> Чем хотите помочь (выберите всё подходящее)</label>
                        <div class="checkbox-group">
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="shelter"> Выезды в приют (уход за животными)
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="transport"> Транспортировка животных (нужен автомобиль)
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="foster"> Временная передержка животных
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="events"> Помощь на мероприятиях
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="photo"> Фото/видеосъёмка животных для соцсетей
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="activities[]" value="vet"> Ветеринарная помощь (если есть образование)
                            </label>
                        </div>
                    </div>
                    <div class="form-field full">
                        <label><i class="fas fa-comment"></i> Расскажите о себе</label>
                        <textarea name="about" rows="4" placeholder="Почему хотите стать волонтёром? Есть ли опыт работы с животными?"></textarea>
                    </div>
                </div>
                <button type="submit" class="submit-btn" style="margin-top:24px; max-width:300px;">
                    <i class="fas fa-paper-plane"></i> Отправить анкету
                </button>
            </form>

            <div class="success-msg" id="successMsg">
                <i class="fas fa-check-circle" style="font-size:24px; margin-bottom:8px; display:block;"></i>
                <strong>Спасибо! Анкета отправлена.</strong><br>
                Наш куратор свяжется с вами в течение 2 рабочих дней.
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
        document.getElementById('volunteerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = this.querySelector('[name=name]').value.trim();
            const phone = this.querySelector('[name=phone]').value.trim();
            const email = this.querySelector('[name=email]').value.trim();
            if (!name || !phone || !email) { alert('⚠️ Заполните обязательные поля.'); return; }
            // Показываем успех (в реальном проекте — отправка на PHP)
            this.style.display = 'none';
            document.getElementById('successMsg').style.display = 'block';
        });

        // Показываем уведомление из URL
        const params = new URLSearchParams(window.location.search);
        const msg = params.get('success') || params.get('error');
        if (msg) { alert(decodeURIComponent(msg)); history.replaceState({}, '', window.location.pathname); }
    </script>
</body>
</html>
