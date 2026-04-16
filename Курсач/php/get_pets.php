<?php
// ============================================================
//  php/get_pets.php — возвращает питомцев из БД в формате JSON
//  Используется в index.html через JavaScript (fetch)
//
//  Параметры GET (все необязательны):
//  ?species=Кошка          — фильтр по виду
//  ?age=до1               — фильтр по возрасту (до1 / 1-3 / 4-7 / 8plus)
//  ?status=ищет_дом       — фильтр по статусу
//  ?limit=3               — кол-во записей (по умолчанию 10)
//
//  Пример: php/get_pets.php?species=Кошка&limit=3
// ============================================================

require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

// Разрешённые фильтры (защита от SQL-инъекций через whitelist)
$allowed_species = ['Кошка', 'Собака', 'Грызун', 'Птица', 'Другое'];
$allowed_status  = ['ищет_дом', 'нашёл_дом', 'передержка'];

$where  = ["1=1"];
$params = [];

// --- Фильтр: вид животного ---
if (!empty($_GET['species']) && in_array($_GET['species'], $allowed_species)) {
    $where[]  = "species = :species";
    $params[':species'] = $_GET['species'];
}

// --- Фильтр: возраст ---
if (!empty($_GET['age'])) {
    switch ($_GET['age']) {
        case 'до1':
            $where[] = "age_years < 1";
            break;
        case '1-3':
            $where[] = "age_years BETWEEN 1 AND 3";
            break;
        case '4-7':
            $where[] = "age_years BETWEEN 4 AND 7";
            break;
        case '8plus':
            $where[] = "age_years >= 8";
            break;
    }
}

// --- Фильтр: статус (по умолчанию только ищущие дом) ---
$status = $_GET['status'] ?? 'ищет_дом';
if (in_array($status, $allowed_status)) {
    $where[]  = "status = :status";
    $params[':status'] = $status;
}

// --- Лимит ---
$limit = min(max((int)($_GET['limit'] ?? 10), 1), 50);

$sql = "SELECT id, name, species, breed, age_years, gender, description, photo, status
        FROM pets
        WHERE " . implode(' AND ', $where) . "
        ORDER BY created_at DESC
        LIMIT $limit";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pets = $stmt->fetchAll();

// Формируем ответ
echo json_encode([
    'success' => true,
    'count'   => count($pets),
    'pets'    => $pets,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
