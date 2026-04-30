<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/ga.php';

$dataDir = __DIR__ . '/data';

if (!file_exists("$dataDir/merged_data.json") || !file_exists("$dataDir/products.json")) {
    http_response_code(503);
    echo json_encode(['error' => 'Data files not found. Run convert_data.py first.']);
    exit;
}

$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$n      = isset($_GET['n'])       ? min((int)$_GET['n'], 10) : 5;

if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user_id']);
    exit;
}

$start       = microtime(true);
$mergedData  = json_decode(file_get_contents("$dataDir/merged_data.json"), true);
$products    = json_decode(file_get_contents("$dataDir/products.json"),    true);
$users       = json_decode(file_get_contents("$dataDir/users.json"),       true);

$userIds = array_column($users, 'user_id');
if (!in_array($userId, $userIds)) {
    http_response_code(404);
    echo json_encode(['error' => "User $userId not found"]);
    exit;
}

$userInfo = null;
foreach ($users as $u) {
    if ((int)$u['user_id'] === $userId) { $userInfo = $u; break; }
}

$ga   = new GeneticAlgorithm($products, $mergedData);
$recs = $ga->recommend($userId, $n);

$elapsed = round((microtime(true) - $start) * 1000);

echo json_encode([
    'user'            => $userInfo,
    'recommendations' => $recs,
    'count'           => count($recs),
    'time_ms'         => $elapsed,
    'algorithm'       => 'Genetic Algorithm',
    'generations'     => 35,
    'population_size' => 25,
]);
