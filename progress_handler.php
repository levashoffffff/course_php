<?php
header('Content-Type: application/json');

$progressFile = __DIR__ . '/data/progress.json';
$progress     = file_exists($progressFile) ? json_decode(file_get_contents($progressFile), true) : ['completed' => []];

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'complete') {
    $key = $input['key'] ?? '';
    if ($key && !in_array($key, $progress['completed'])) {
        $progress['completed'][] = $key;
        file_put_contents($progressFile, json_encode($progress));
    }
    echo json_encode(['success' => true]);
} elseif ($action === 'reset') {
    file_put_contents($progressFile, json_encode(['completed' => []]));
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
