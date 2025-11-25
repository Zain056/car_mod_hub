<?php
session_start();
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Missing id']);
    exit;
}

require_once __DIR__ . '/../controllers/ModController.php';

$controller = new ModController();
$mod = $controller->getById((int)$_GET['id']);

if ($mod) {
    echo json_encode([
        'id' => (int)$mod['id'],
        'title' => $mod['title'],
        'description' => $mod['description'],
        'cost' => $mod['cost']
    ]);
} else {
    echo json_encode(['error' => 'Modification not found']);
}