<?php
session_start();
header('Content-Type: application/json');

// Only allow admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../db/Database.php';

$controller = new AdminController();
$stats = $controller->getStats();

echo json_encode($stats);