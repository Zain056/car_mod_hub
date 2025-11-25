<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../../login.html");
    exit;
}

require_once __DIR__ . '/../controllers/ModController.php';

$id = $_GET['id'];

$controller = new ModController();
$controller->delete($id);

header("Location: ../../view_mods.html?deleted=1");
?>
