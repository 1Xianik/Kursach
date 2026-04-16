<?php
session_start();
require_once '../php/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.html?error='.urlencode('⚠️ Войдите в аккаунт.')); exit; }
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT name, email, phone, pet_type, role, created_at FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$user = $stmt->fetch();
if (!$user) { session_destroy(); header('Location: login.html'); exit; }
$stmt2 = $pdo->prepare("SELECT pet_type, status, created_at FROM join_requests WHERE email = ? ORDER BY created_at DESC");
$stmt2->execute([$user['email']]);
$requests = $stmt2->fetchAll();
$roleLabels = ['user'=>'Участник','volunteer'=>'Волонтёр','admin'=>'Администратор'];
$roleLabel = $roleLabels[$user['role']] ?? 'Участник';
$joinDate = date('d.m.Y', strtotime($user['created_at']));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | ЛапаДруг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-wrap{max-width:900px;margin:40px auto;padding:0 24px;}
        .profile-hero{background:linear-gradient(105deg,#e4f2ee,#d4eae4);border-radius:32px;padding:40px;display:flex;align-items:center;gap:30px;margin-bottom:32px;flex-wrap:wrap;}
        .profile-avatar{width:90px;height:90px;background:#2b6c62;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:36px;color:white;font-weight:700;flex-shrink:0;border:4px solid white;box-shadow:0 8px 20px rgba(43,108,98,0.2);}
        .profile-info h2{font-size:28px;color:#1d413c;margin-bottom:6px;}
        .profile-badge{display:inline-block;background:#2b6c62;color:white;padding:4px 16px;border-radius:30px;font-size:13px;font-weight:600;margin-bottom:8px;}
        .profile-meta{color:#527a72;font-size:14px;}
        .profile-logout{margin-left:auto;background:white;color:#b45454;border:1.5px solid #f5c6c6;padding:10px 22px;border-radius:40px;font-weight:600;cursor:pointer;font-size:14px;text-decoration:none;display:flex;align-items:center;gap:8px;transition:all .2s;}
        .profile-logout:hover{background:#fef2f2;}
        .profile-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;}
        .profile-card{background:white;border-radius:24px;padding:28px;border:1px solid #e1efeb;}
        .profile-card h3{font-size:18px;color:#1d413c;margin-bottom:20px;display:flex;align-items:center;gap:10px;}
        .profile-card h3 i{background:#e4f2ee;padding:8px;border-radius:12px;color:#2b6c62;}
        .info-row{display:flex;justify-content:space-between;margin-bottom:14px;align-items:center;}
        .info-label{color:#527a72;font-size:14px;}
        .info-value{font-weight:600;color:#1d413c;}
        .status-badge{padding:3px 12px;border-radius:20px;font-size:13px;font-weight:600;}
        .requests-table{width:100%;border-collapse:collapse;font-size:14px;}
        .requests-table th{text-align:left;padding:10px 14px;color:#527a72;font-weight:600;border-bottom:1px solid #e1efeb;}
        .requests-table td{padding:12px 14px;border-bottom:1px solid #f3f9f7;}
        .no-requests{text-align:center;color:#8aada8;padding:30px;}
        @media(max-width:700px){.profile-grid{grid-template-columns:1fr;}.profile-hero{flex-direction:column;text-align:center;}.profile-logout{margin:0 auto;}}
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
            </ul>
        </div>
    </header>
    <div class="profile-wrap">
        <div class="profile-hero">
            <div class="profile-avatar"><?= mb_substr(htmlspecialchars($user['name']),0,1) ?></div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <div class="profile-badge"><i class="fas fa-star"></i> <?= $roleLabel ?></div>
                <div class="profile-meta"><i class="fas fa-calendar-alt"></i> В клубе с <?= $joinDate ?></div>
            </div>
            <a href="../php/logout.php" class="profile-logout"><i class="fas fa-sign-out-alt"></i> Выйти</a>
        </div>
        <div class="profile-grid">
            <div class="profile-card">
                <h3><i class="fas fa-id-card"></i> Мои данные</h3>
                <div class="info-row"><span class="info-label">Имя</span><span class="info-value"><?= htmlspecialchars($user['name']) ?></span></div>
                <div class="info-row"><span class="info-label">Email</span><span class="info-value"><?= htmlspecialchars($user['email']) ?></span></div>
                <div class="info-row"><span class="info-label">Телефон</span><span class="info-value"><?= htmlspecialchars($user['phone']) ?></span></div>
                <div class="info-row"><span class="info-label">Питомец</span><span class="info-value"><?= htmlspecialchars($user['pet_type']) ?></span></div>
            </div>
            <div class="profile-card">
                <h3><i class="fas fa-chart-bar"></i> Активность</h3>
                <div class="info-row"><span class="info-label">Заявок подано</span><span class="info-value"><?= count($requests) ?></span></div>
                <div class="info-row"><span class="info-label">Статус</span><span class="info-value"><?= $roleLabel ?></span></div>
                <div class="info-row"><span class="info-label">Дата регистрации</span><span class="info-value"><?= $joinDate ?></span></div>
                <div style="margin-top:20px;">
                    <a href="../help/volunteer.php" class="btn btn-primary" style="text-decoration:none;font-size:14px;padding:10px 20px;">
                        <i class="fas fa-hands-helping"></i> Стать волонтёром
                    </a>
                </div>
            </div>
        </div>
        <div class="profile-card">
            <h3><i class="fas fa-clipboard-list"></i> Мои заявки</h3>
            <?php if (empty($requests)): ?>
                <div class="no-requests">
                    <i class="fas fa-inbox" style="font-size:32px;opacity:0.3;display:block;margin-bottom:10px;"></i>
                    Заявок пока нет. <a href="../index.php#form-join" style="color:#2b6c62;">Подать заявку →</a>
                </div>
            <?php else: ?>
                <table class="requests-table">
                    <thead><tr><th>Питомец</th><th>Дата</th><th>Статус</th></tr></thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= htmlspecialchars($req['pet_type']) ?></td>
                            <td><?= date('d.m.Y', strtotime($req['created_at'])) ?></td>
                            <td><span class="status-badge" style="background:#fff3cd;color:#856404;"><?= htmlspecialchars($req['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
