<?php
session_start();
require_once __DIR__ . '/db.php';
if (isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../auth/register.html'); exit; }
function clean(string $s): string { return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$pet_type = clean($_POST['pet_type'] ?? 'Нет питомца');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'Введите имя.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email.';
if (mb_strlen($phone) < 5) $errors[] = 'Введите телефон.';
if (mb_strlen($password) < 6) $errors[] = 'Пароль минимум 6 символов.';
if ($password !== $password2) $errors[] = 'Пароли не совпадают.';
if (!empty($errors)) { $msg = urlencode('⚠️ ' . implode(' ', $errors)); header("Location: ../auth/register.html?error=$msg"); exit; }
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
if ($stmt->fetch()) { $msg = urlencode('⚠️ Email уже зарегистрирован.'); header("Location: ../auth/register.html?error=$msg"); exit; }
$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, phone, pet_type, role, password) VALUES (:name,:email,:phone,:pet_type,'user',:password)");
$stmt->execute([':name'=>$name,':email'=>$email,':phone'=>$phone,':pet_type'=>$pet_type,':password'=>$hash]);
$userId = $pdo->lastInsertId();
$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['user_role'] = 'user';
$msg = urlencode('✅ Регистрация прошла успешно! Добро пожаловать, ' . $name . '!');
header("Location: ../index.php?success=$msg"); exit;
