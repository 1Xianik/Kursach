<?php
session_start();
require_once __DIR__ . '/db.php';

function clean(string $s): string { return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../help/volunteer.html'); exit; }

$name  = clean($_POST['name']  ?? '');
$phone = clean($_POST['phone'] ?? '');
$email = clean($_POST['email'] ?? '');
$age   = (int)($_POST['age']   ?? 0);
$about = clean($_POST['about'] ?? '');
$availability = clean($_POST['availability'] ?? '');
$activities = $_POST['activities'] ?? [];
$activities_str = implode(', ', array_map('htmlspecialchars', $activities));

$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'Введите имя.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email.';
if (mb_strlen($phone) < 5) $errors[] = 'Введите телефон.';
if ($age < 14 || $age > 99) $errors[] = 'Введите корректный возраст.';

if (!empty($errors)) {
    $msg = urlencode('⚠️ ' . implode(' ', $errors));
    header("Location: ../help/volunteer.html?error=$msg");
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO volunteer_requests (name, phone, email, age, availability, activities, about)
     VALUES (:name, :phone, :email, :age, :availability, :activities, :about)"
);
$stmt->execute([
    ':name' => $name, ':phone' => $phone, ':email' => $email,
    ':age' => $age, ':availability' => $availability,
    ':activities' => $activities_str, ':about' => $about,
]);

$msg = urlencode('✅ Анкета принята! Куратор свяжется с вами в течение 2 рабочих дней.');
header("Location: ../help/volunteer.html?success=$msg");
exit;
