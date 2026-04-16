<?php
// ============================================================
//  php/contact_form.php — обработка формы "Напишите нам"
//  Страница: about/contacts.html
//
//  Как подключить:
//  В about/contacts.html найдите <form> и замените на:
//  <form action="../php/contact_form.php" method="POST">
//
//  Поля должны иметь name:
//  <input type="text"  name="name"    ... >
//  <input type="email" name="email"   ... >
//  <textarea           name="message" ... ></textarea>
// ============================================================

require_once __DIR__ . '/db.php';

function clean(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../about/contacts.html');
    exit;
}

$name    = clean($_POST['name']    ?? '');
$email   = clean($_POST['email']   ?? '');
$message = clean($_POST['message'] ?? '');

$errors = [];

if (mb_strlen($name) < 2) {
    $errors[] = 'Введите ваше имя.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email.';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'Сообщение слишком короткое (минимум 10 символов).';
}

if (!empty($errors)) {
    $msg = urlencode('⚠️ ' . implode(' ', $errors));
    header("Location: ../about/contacts.html?error=$msg");
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO contact_messages (name, email, message)
     VALUES (:name, :email, :message)"
);
$stmt->execute([
    ':name'    => $name,
    ':email'   => $email,
    ':message' => $message,
]);

$msg = urlencode('✅ Сообщение отправлено! Ответим в течение 24 часов.');
header("Location: ../about/contacts.html?success=$msg");
exit;
