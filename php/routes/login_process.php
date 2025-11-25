<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

if (isset($_POST['email'], $_POST['password'])) {

    $controller = new AuthController();
    $user = $controller->login($_POST['email'], $_POST['password']);

    // If login failed at credential level
    if (!$user) {
        header("Location: ../../login.html?error=1");
        exit;
    }

    // What did the user choose on the form?
    $requestedRole = isset($_POST['role']) ? $_POST['role'] : 'user'; // default user
    $actualRole = isset($user['role']) ? $user['role'] : 'user';

    // If they tried to log in "as admin" but account is not admin -> deny
    if ($requestedRole === 'admin' && $actualRole !== 'admin') {
        header("Location: ../../login.html?error=admin");
        exit;
    }

    // Login OK -> save user in session
    $_SESSION['user'] = $user;

    // Redirect based on actual role
    if ($actualRole === 'admin') {
        header("Location: ../../admin_dashboard.php");
    } else {
        header("Location: ../../index.html");
    }
    exit;
}