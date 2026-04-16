<?php
session_start();
require_once __DIR__ . '/db.php';
if (isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../auth/login.html'); exit; }
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
    $msg = urlencode('⚠️ Введите корректный email и пароль.');
    header("Location: ../auth/login.html?error=$msg"); exit;
}
$stmt = $pdo->prepare("SELECT id, name, role, password FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) {
    $msg = urlencode('⚠️ Неверный email или пароль.');
    header("Location: ../auth/login.html?error=$msg"); exit;
}
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_role'] = $user['role'];
$msg = urlencode('✅ Добро пожаловать, ' . $user['name'] . '!');
header("Location: ../index.php?success=$msg"); exit;
