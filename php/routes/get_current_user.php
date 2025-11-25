<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode([
        'logged_in' => false
    ]);
    exit;
}

echo json_encode([
    'logged_in' => true,
    'role'      => $_SESSION['user']['role'],
    'name'      => $_SESSION['user']['name'],
    'email'     => $_SESSION['user']['email']
]);