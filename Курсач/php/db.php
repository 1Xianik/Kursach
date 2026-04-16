<?php
// ============================================================
//  php/db.php — подключение к базе данных
//  Положить в папку: php/db.php
//  Подключать во всех PHP-файлах: require_once 'php/db.php';
// ============================================================

// --- Настройки подключения (измените под свои данные) ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Ваш логин phpMyAdmin (обычно root)
define('DB_PASS', '');           // Ваш пароль phpMyAdmin (обычно пустой в XAMPP)
define('DB_NAME', 'animals_club');
define('DB_CHARSET', 'utf8mb4');

// --- Создание подключения через PDO ---
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Показывать ошибки
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Возвращать массивы
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Безопасность
    ]);

} catch (PDOException $e) {
    // В готовом сайте замените die() на красивую страницу ошибки
    die('<p style="color:red; font-family:sans-serif;">
        ❌ Ошибка подключения к базе данных: ' . htmlspecialchars($e->getMessage()) . '
        <br>Проверьте настройки в файле php/db.php
    </p>');
}
