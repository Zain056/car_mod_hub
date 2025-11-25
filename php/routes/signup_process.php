<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

if (isset($_POST['name'], $_POST['email'], $_POST['password'])) {

    $controller = new AuthController();
    $result = $controller->signup($_POST['name'], $_POST['email'], $_POST['password']);

    if ($result) {
        header("Location: ../../login.html?success=1");
    } else {
        header("Location: ../../signup.html?error=1");
    }
}
?>
