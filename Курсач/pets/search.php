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
    <title>Найди друга | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .pets-subnav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
            background: white;
            padding: 16px 24px;
            border-radius: 60px;
            border: 1px solid #e1efeb;
            justify-content: center;
        }
        
        .pets-subnav-link {
            text-decoration: none;
            color: #2c3e4f;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 40px;
            transition: all 0.2s;
            background: #f2f7f5;
            font-size: 15px;
        }
        
        .pets-subnav-link:hover {
            background: #d4eae4;
            color: #1d413c;
        }
        
        .pets-subnav-link.active {
            background: #2b6c62;
            color: white;
        }
        
        /* Заголовок страницы */
        .page-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        
        .page-header h1 {
            font-size: 42px;
            color: #1d413c;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-header h1 i {
            background: #d4ebe7;
            padding: 15px;
            border-radius: 20px;
            color: #2b6c62;
            font-size: 32px;
        }
        
        /* Герой секция с поиском */
        .search-hero {
            background: linear-gradient(105deg, #e4f2ee 0%, #d4eae4 100%);
            border-radius: 36px;
            padding: 60px;
            margin-bottom: 50px;
            text-align: center;
        }
        
        .search-hero h2 {
            font-size: 36px;
            color: #1d413c;
            margin-bottom: 15px;
        }
        
        .search-hero p {
            color: #386058;
            font-size: 18px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .search-main-form {
            display: flex;
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 60px;
            overflow: hidden;
            border: 1px solid #d4eae4;
            box-shadow: 0 10px 30px rgba(43, 108, 98, 0.1);
        }
        
        .search-main-form input {
            flex: 1;
            border: none;
            padding: 20px 30px;
            font-size: 16px;
            outline: none;
        }
        
        .search-main-form button {
            background: #2b6c62;
            color: white;
            border: none;
            padding: 0 40px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-main-form button:hover {
            background: #1f554c;
        }
        
        /* Основной фильтр */
        .advanced-filter {
            background: white;
            border-radius: 36px;
            padding: 40px;
            border: 1px solid #deece8;
            margin-bottom: 40px;
            box-shadow: 0 8px 26px rgba(74, 109, 100, 0.04);
        }
        
        .filter-title {
            font-size: 24px;
            color: #1d413c;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-title i {
            color: #2b6c62;
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .filter-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .filter-label {
            font-weight: 600;
            color: #1d413c;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-label i {
            color: #2b6c62;
            width: 20px;
        }
        
        .filter-select, .filter-input {
            padding: 15px 20px;
            border-radius: 50px;
            border: 1px solid #d4eae4;
            background: #faf9f8;
            font-size: 15px;
            color: #2c3e4f;
            outline: none;
            transition: all 0.2s;
        }
        
        .filter-select:focus, .filter-input:focus {
            border-color: #2b6c62;
            background: white;
        }
        
        /* Диапазон цен/возраста */
        .range-slider {
            padding: 10px 0;
        }
        
        .range-values {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #386058;
            font-size: 14px;
        }
        
        .range-inputs {
            display: flex;
            gap: 15px;
        }
        
        .range-input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 40px;
            border: 1px solid #d4eae4;
            background: #faf9f8;
        }
        
        /* Чекбоксы и радио */
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
        }
        
        /* Кнопки фильтра */
        .filter-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            flex-wrap: wrap;
            margin-top: 30px;
            border-top: 1px solid #e1efeb;
            padding-top: 30px;
        }
        
        .filter-btn {
            padding: 15px 35px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .filter-btn.primary {
            background: #2b6c62;
            color: white;
        }
        
        .filter-btn.primary:hover {
            background: #1f554c;
        }
        
        .filter-btn.secondary {
            background: #f2f7f5;
            color: #2c3e4f;
        }
        
        .filter-btn.secondary:hover {
            background: #d4eae4;
        }
        
        /* Результаты поиска */
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .results-count {
            font-size: 18px;
            color: #386058;
        }
        
        .results-count span {
            font-weight: 700;
            color: #2b6c62;
            font-size: 24px;
        }
        
        .results-sort {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .results-sort select {
            padding: 12px 25px;
            border-radius: 40px;
            border: 1px solid #d4eae4;
            background: white;
            font-size: 15px;
            outline: none;
        }
        
        /* Сетка результатов */
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        /* Карточка животного (улучшенная для поиска) */
        .pet-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid #deece8;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        
        .pet-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px rgba(43, 108, 98, 0.15);
            border-color: #b8d4cd;
        }
        
        .pet-card-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .pet-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .pet-card:hover .pet-card-image img {
            transform: scale(1.05);
        }
        
        .pet-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff6b6b;
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
        }
        
        .pet-badge.match {
            background: #2b6c62;
        }
        
        .pet-card-content {
            padding: 20px;
        }
        
        .pet-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .pet-name {
            font-size: 22px;
            font-weight: 700;
            color: #1d413c;
        }
        
        .pet-age {
            color: #4f6f69;
            font-size: 14px;
        }
        
        .pet-info {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }
        
        .pet-info-item {
            background: #f2f7f5;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 13px;
            color: #386058;
        }
        
        .pet-info-item i {
            color: #2b6c62;
            margin-right: 5px;
        }
        
        .pet-match {
            background: #e4f2ee;
            border-radius: 30px;
            padding: 5px 12px;
            font-size: 13px;
            color: #2b6c62;
            font-weight: 600;
            margin-bottom: 12px;
            display: inline-block;
        }
        
        .pet-description {
            color: #386058;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
            height: 65px;
            overflow: hidden;
        }
        
        .pet-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }
        
        .pet-tag {
            background: #e4f2ee;
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 12px;
            color: #2b6c62;
        }
        
        .pet-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e1efeb;
            padding-top: 15px;
        }
        
        .pet-location {
            color: #4f6f69;
            font-size: 13px;
        }
        
        .pet-location i {
            color: #2b6c62;
        }
        
        .pet-actions {
            display: flex;
            gap: 8px;
        }
        
        .pet-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #d4eae4;
            background: white;
            color: #2b6c62;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .pet-action-btn:hover {
            background: #2b6c62;
            color: white;
            border-color: #2b6c62;
        }
        

        /* Pagination */
        .pagination { display:flex; gap:8px; justify-content:center; margin:32px 0 48px; flex-wrap:wrap; }
        .page-link { padding:10px 16px; border-radius:12px; border:1.5px solid #d4eae4;
            background:white; color:#2b6c62; font-weight:600; cursor:pointer; transition:all .2s;
            text-decoration:none; font-size:15px; }
        .page-link:hover, .page-link.active { background:#2b6c62; color:white; border-color:#2b6c62; }
        .page-link.disabled { opacity:.4; pointer-events:none; }

        /* Пустой результат */
        .no-results {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 36px;
            border: 1px solid #deece8;
        }
        
        .no-results i {
            font-size: 80px;
            color: #d4eae4;
            margin-bottom: 20px;
        }
        
        .no-results h3 {
            font-size: 28px;
            color: #1d413c;
            margin-bottom: 15px;
        }
        
        .no-results p {
            color: #386058;
            margin-bottom: 25px;
        }
        
        /* Быстрые советы */
        .tips-section {
            background: #f7fbfa;
            border-radius: 36px;
            padding: 40px;
            margin: 50px 0;
        }
        
        .tips-section h3 {
            font-size: 28px;
            color: #1d413c;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .tip-card {
            background: white;
            border-radius: 28px;
            padding: 30px;
            text-align: center;
            border: 1px solid #deece8;
        }
        
        .tip-card i {
            font-size: 40px;
            color: white;
            background: #2b6c62;
            padding: 20px;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        
        .tip-card h4 {
            font-size: 20px;
            color: #1d413c;
            margin-bottom: 10px;
        }
        
        .tip-card p {
            color: #386058;
            font-size: 14px;
            line-height: 1.6;
        }
        
        /* Пагинация */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 40px 0;
        }
        
        .page-link {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: white;
            border: 1px solid #d4eae4;
            color: #2c3e4f;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .page-link:hover {
            background: #e4f2ee;
            border-color: #2b6c62;
        }
        
        .page-link.active {
            background: #2b6c62;
            color: white;
            border-color: #2b6c62;
        }
        
        /* Сохранённые фильтры */
        .saved-searches {
            background: white;
            border-radius: 28px;
            padding: 25px;
            border: 1px solid #deece8;
            margin-bottom: 30px;
        }
        
        .saved-searches h4 {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #1d413c;
            margin-bottom: 15px;
        }
        
        .saved-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .saved-tag {
            background: #f2f7f5;
            padding: 8px 18px;
            border-radius: 40px;
            color: #2b6c62;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .saved-tag:hover {
            background: #2b6c62;
            color: white;
        }
        
        .saved-tag i {
            font-size: 12px;
        }
        
        /* Адаптивность */
        @media (max-width: 900px) {
            .search-hero {
                padding: 40px 20px;
            }
            
            .search-hero h2 {
                font-size: 28px;
            }
            
            .search-main-form {
                flex-direction: column;
                border-radius: 30px;
            }
            
            .search-main-form button {
                padding: 15px;
            }
            
            .filter-grid {
                grid-template-columns: 1fr;
            }
            
            .results-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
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
                        <a href="search.php" class="active"><i class="fas fa-search"></i> Найди друга</a>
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
        <!-- Навигация по подстраницам питомцев -->
        <div class="pets-subnav">
            <a href="cards.php" class="pets-subnav-link">Карточки животных</a>
            <a href="search.php" class="pets-subnav-link active">Найди друга</a>
        </div>

        <!-- Заголовок страницы -->
        <div class="page-header">
            <h1>
                <i class="fas fa-search"></i>
                Найди друга
            </h1>
        </div>

        <!-- Расширенный фильтр -->
        <div class="advanced-filter">
            <h3 class="filter-title">
                <i class="fas fa-sliders-h"></i>
                Расширенный поиск
            </h3>

            <div class="filter-grid">
                <!-- Вид животного -->
                <div class="filter-item">
                    <span class="filter-label"><i class="fas fa-paw"></i> Вид животного</span>
                    <select class="filter-select" id="fSpecies">
                        <option value="">Любой</option>
                        <option value="dog">Собаки</option>
                        <option value="cat">Кошки</option>
                        <option value="other">Грызуны</option>
                        <option value="bird">Птицы</option>
                        <option value="reptile">Рептилии</option>
                    </select>
                </div>

                <!-- Пол -->
                <div class="filter-item">
                    <span class="filter-label"><i class="fas fa-venus-mars"></i> Пол</span>
                    <select class="filter-select" id="fGender">
                        <option value="">Любой</option>
                        <option value="m">Мальчик</option>
                        <option value="f">Девочка</option>
                    </select>
                </div>

                <!-- Возраст -->
                <div class="filter-item">
                    <span class="filter-label"><i class="fas fa-birthday-cake"></i> Возраст</span>
                    <select class="filter-select" id="fAge">
                        <option value="">Любой</option>
                        <option value="young">До 1 года</option>
                        <option value="young">1-3 года</option>
                        <option value="adult">3-7 лет</option>
                        <option value="senior">7+ лет</option>
                    </select>
                </div>
            </div>

            

            <!-- Кнопки фильтра -->
            <div class="filter-actions">
                <button class="filter-btn secondary" onclick="resetFilters()">Сбросить</button>
                <button class="filter-btn primary" onclick="applyFilters()"><i class="fas fa-search"></i> Применить фильтры</button>
            </div>
        </div>
        <!-- Сетка результатов -->
        <div class="results-grid" id="resultsGrid">
            <!-- Карточка 1 (высокое совпадение) -->
            <div class="pet-card" data-species="dog" data-gender="m" data-age="adult">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=600" alt="Рекс">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Рекс</span>
                        <span class="pet-age">3 года</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-dog"></i> Собака</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Мальчик</span>
                    </div>
                    <div class="pet-match">★ Идеально подходит для квартиры</div>
                    <p class="pet-description">
                        Активный и дружелюбный пёс. Любит детей и других животных. Приучен к выгулу.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#дружелюбный</span>
                        <span class="pet-tag">#активный</span>
                        <span class="pet-tag">#привит</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 2 -->
            <div class="pet-card" data-species="cat" data-gender="f" data-age="adult">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1574158622682-e40e69881006?w=600" alt="Мурка">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Мурка</span>
                        <span class="pet-age">3 года</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-cat"></i> Кошка</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Девочка</span>
                    </div>
                    <div class="pet-match">★ Спокойная, для дома</div>
                    <p class="pet-description">
                        Ласковая и спокойная кошка. Любит сидеть на руках. Приучена к лотку.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#ласковая</span>
                        <span class="pet-tag">#спокойная</span>
                        <span class="pet-tag">#стерилизована</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 3 -->
            <div class="pet-card" data-species="other" data-gender="m" data-age="young">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=600" alt="Крош">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Крош</span>
                        <span class="pet-age">1 год</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-paw"></i> Кролик</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Мальчик</span>
                    </div>
                    <p class="pet-description">
                        Очень активный и любопытный кролик. Любит бегать и грызть морковку.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#активный</span>
                        <span class="pet-tag">#ручной</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 4 -->
            <div class="pet-card" data-species="dog" data-gender="m" data-age="adult">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1555169062-013468b47731?w=600" alt="Бим">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Бим</span>
                        <span class="pet-age">5 лет</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-dog"></i> Собака</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Мальчик</span>
                    </div>
                    <div class="pet-match">★ Ищет дом с участком</div>
                    <p class="pet-description">
                        Спокойный и преданный пёс. Отличный охранник, но нуждается в просторном вольере.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#охранник</span>
                        <span class="pet-tag">#спокойный</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 5 -->
            <div class="pet-card" data-species="cat" data-gender="f" data-age="adult">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?w=600" alt="Снежок">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Снежок</span>
                        <span class="pet-age">4 года</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-cat"></i> Кошка</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Девочка</span>
                    </div>
                    <p class="pet-description">
                        Белая пушистая кошка. Независимая, но ласковая. Ищет дом без детей.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#пушистая</span>
                        <span class="pet-tag">#независимая</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 6 -->
            <div class="pet-card" data-species="bird" data-gender="m" data-age="young">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1583511655826-05700d52f4d9?w=600" alt="Кеша">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Кеша</span>
                        <span class="pet-age">2 года</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-dove"></i> Попугай</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Мальчик</span>
                    </div>
                    <p class="pet-description">
                        Говорящий попугай. Знает несколько слов, любит общаться.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#говорящий</span>
                        <span class="pet-tag">#общительный</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 7 -->
            <div class="pet-card" data-species="dog" data-gender="f" data-age="adult">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1537151625747-768eb6cf92b2?w=600" alt="Джесси">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Джесси</span>
                        <span class="pet-age">6 месяцев</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-dog"></i> Собака</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Девочка</span>
                    </div>
                    <div class="pet-match">★ Щенок, для активных</div>
                    <p class="pet-description">
                        Очень активный и игривый щенок. Любит детей. Ищет активную семью.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#щенок</span>
                        <span class="pet-tag">#активная</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Карточка 8 -->
            <div class="pet-card" data-species="other" data-gender="m" data-age="young">
                <div class="pet-card-image">
                    <img src="https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600" alt="Хома">
                </div>
                <div class="pet-card-content">
                    <div class="pet-card-header">
                        <span class="pet-name">Хома</span>
                        <span class="pet-age">1 год</span>
                    </div>
                    <div class="pet-info">
                        <span class="pet-info-item"><i class="fas fa-paw"></i> Хомяк</span>
                        <span class="pet-info-item"><i class="fas fa-venus-mars"></i> Мальчик</span>
                    </div>
                    <p class="pet-description">
                        Милый и пушистый хомячок. Любит бегать в колесе.
                    </p>
                    <div class="pet-tags">
                        <span class="pet-tag">#пушистый</span>
                        <span class="pet-tag">#ручной</span>
                    </div>
                    <div class="pet-card-footer">
                        <span class="pet-location"><i class="fas fa-map-marker-alt"></i> Ярославль</span>
                        <div class="pet-actions">
                            <button class="pet-action-btn"><i class="far fa-heart"></i></button>
                            <button class="pet-action-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pagination" id="pagination"></div>

        <!-- Быстрые советы по выбору -->
        <div class="tips-section">
            <h3>🐕 Как выбрать идеального питомца</h3>
            <div class="tips-grid">
                <div class="tip-card">
                    <i class="fas fa-home"></i>
                    <h4>Учитывайте жильё</h4>
                    <p>Для квартиры лучше подходят небольшие собаки, кошки или грызуны. Для частного дома — собаки крупных пород.</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-clock"></i>
                    <h4>Оцените свободное время</h4>
                    <p>Собакам нужны прогулки и игры, кошки более самостоятельны, а грызуны не требуют много внимания.</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-users"></i>
                    <h4>Учтите состав семьи</h4>
                    <p>Если есть маленькие дети, выбирайте спокойных и терпеливых питомцев. Не все животные любят детей.</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-coins"></i>
                    <h4>Рассчитайте бюджет</h4>
                    <p>Корм, ветеринар, игрушки, аксессуары — содержание питомца требует регулярных расходов.</p>
                </div>
            </div>
        </div>

        <!-- Баннер "Не нашли?" -->
        <div style="background: white; border-radius: 36px; padding: 40px; text-align: center; border: 1px solid #deece8; margin: 40px 0;">
            <i class="fas fa-bell" style="font-size: 48px; color: #2b6c62; margin-bottom: 20px;"></i>
            <h3 style="font-size: 28px; color: #1d413c; margin-bottom: 15px;">Не нашли идеального друга?</h3>
            <p style="color: #386058; max-width: 600px; margin: 0 auto 25px;">Подпишитесь на уведомления, и мы сообщим, когда появится питомец, подходящий под ваши критерии</p>
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <input type="email" placeholder="Ваш email" style="padding: 15px 25px; border-radius: 50px; border: 1px solid #d4eae4; width: 300px; max-width: 100%;">
                <button class="filter-btn primary">Подписаться</button>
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
    const CARDS_PER_PAGE = 6;
    let currentPage = 1;
    let filtered = [];

    function getAllCards() {
        return Array.from(document.querySelectorAll('#resultsGrid .pet-card'));
    }

    function applyFilters() {
        const species = document.getElementById('fSpecies')?.value || '';
        const gender  = document.getElementById('fGender')?.value  || '';
        const age     = document.getElementById('fAge')?.value     || '';
        filtered = getAllCards().filter(c =>
            (!species || c.dataset.species === species) &&
            (!gender  || c.dataset.gender  === gender)  &&
            (!age     || c.dataset.age     === age)
        );
        currentPage = 1;
        renderPage();
    }

    function renderPage() {
        getAllCards().forEach(c => c.style.display = 'none');
        const start = (currentPage - 1) * CARDS_PER_PAGE;
        filtered.slice(start, start + CARDS_PER_PAGE).forEach(c => c.style.display = '');
        const el = document.getElementById('resultsCount');
        if (el) el.textContent = filtered.length;
        const nm = document.getElementById('noResultsMsg');
        if (nm) nm.style.display = filtered.length === 0 ? 'block' : 'none';
        renderPagination();
    }

    function renderPagination() {
        const pag = document.getElementById('pagination');
        if (!pag) return;
        const total = Math.ceil(filtered.length / CARDS_PER_PAGE);
        let html = `<a class="page-link${currentPage===1?' disabled':''}" onclick="goPage(${currentPage-1})">&#8249;</a>`;
        for (let i = 1; i <= total; i++)
            html += `<a class="page-link${i===currentPage?' active':''}" onclick="goPage(${i})">${i}</a>`;
        html += `<a class="page-link${currentPage>=total?' disabled':''}" onclick="goPage(${currentPage+1})">&#8250;</a>`;
        pag.innerHTML = html;
    }

    function goPage(n) {
        const total = Math.ceil(filtered.length / CARDS_PER_PAGE);
        if (n < 1 || n > total) return;
        currentPage = n;
        renderPage();
        document.getElementById('resultsGrid')?.scrollIntoView({behavior:'smooth',block:'start'});
    }

    function resetFilters() {
        ['fSpecies','fGender','fAge'].forEach(id => { const el=document.getElementById(id); if(el) el.value=''; });
        document.querySelectorAll('.advanced-filter input[type=checkbox]').forEach(cb => cb.checked=false);
        applyFilters();
    }

    document.addEventListener('DOMContentLoaded', () => {
        filtered = getAllCards();
        renderPage();
    });
    </script>

    <!-- no-results message -->
    <script>
    // Inject no-results block after resultsGrid
    document.addEventListener('DOMContentLoaded', () => {
        const grid = document.getElementById('resultsGrid');
        if (grid && !document.getElementById('noResultsMsg')) {
            const div = document.createElement('div');
            div.id = 'noResultsMsg';
            div.style.cssText = 'display:none;text-align:center;padding:48px;background:white;border-radius:28px;border:1px solid #e1efeb;margin-bottom:32px;';
            div.innerHTML = '<i class="fas fa-search" style="font-size:48px;color:#d4eae4;display:block;margin-bottom:16px;"></i><h3 style="color:#1d413c;">Питомцы не найдены</h3><p style="color:#527a72;">Попробуйте изменить параметры поиска</p>';
            grid.after(div);
        }
    });
    </script>
</body>
</html>