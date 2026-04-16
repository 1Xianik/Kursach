<?php
// ============================================================
//  php/join_form.php — обработка формы "Записаться в клуб"
//  Вызывается из index.html кнопкой "Отправить"
//
//  Как подключить к форме в index.html:
//  1. Добавьте action и method к тегу <form>:
//     <form action="php/join_form.php" method="POST">
//  2. Добавьте name к полям формы (пример ниже в комментарии)
// ============================================================
//
//  НУЖНЫЕ name="" у полей в index.html:
//  <input type="text"  name="name"     ... >
//  <input type="tel"   name="phone"    ... >
//  <input type="email" name="email"    ... >
//  <select             name="pet_type" ... >
//
// ============================================================

require_once __DIR__ . '/db.php';

// Функция: очистить и обрезать строку
function clean(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// Принимаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// --- Получаем данные из формы ---
$name     = clean($_POST['name']     ?? '');
$phone    = clean($_POST['phone']    ?? '');
$email    = clean($_POST['email']    ?? '');
$pet_type = clean($_POST['pet_type'] ?? 'Нет питомца');
$message  = clean($_POST['message']   ?? '');

// --- Валидация ---
$errors = [];

if (mb_strlen($name) < 2) {
    $errors[] = 'Введите имя (минимум 2 символа).';
}

if (!preg_match('/^\+?[\d\s\(\)\-]{7,20}$/', $phone)) {
    $errors[] = 'Введите корректный номер телефона.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email.';
}

$allowed_pets = ['Собака', 'Кошка', 'Другое', 'Нет питомца'];
if (!in_array($pet_type, $allowed_pets)) {
    $pet_type = 'Нет питомца';
}

// --- Если есть ошибки — возвращаем назад ---
if (!empty($errors)) {
    $msg = urlencode('⚠️ ' . implode(' ', $errors));
    header("Location: ../index.php?error=$msg#form-join");
    exit;
}

// --- Проверяем дубликат email ---
$stmt = $pdo->prepare("SELECT id FROM join_requests WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $msg = urlencode('ℹ️ Заявка с этим email уже подана. Мы свяжемся с вами!');
    header("Location: ../index.php?info=$msg#form-join");
    exit;
}

// --- Сохраняем заявку в БД ---
$stmt = $pdo->prepare(
    "INSERT INTO join_requests (name, phone, email, pet_type, message)
     VALUES (:name, :phone, :email, :pet_type, :message)"
);
$stmt->execute([
    ':name'     => $name,
    ':phone'    => $phone,
    ':email'    => $email,
    ':pet_type' => $pet_type,
    ':message'  => $message,
]);

// --- Успех ---
$msg = urlencode('✅ Ваша заявка принята! Мы свяжемся с вами в ближайшее время.');
header("Location: ../index.php?success=$msg#form-join");
exit;
