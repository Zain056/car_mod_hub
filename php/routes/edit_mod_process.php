<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../../login.html");
    exit;
}

require_once __DIR__ . '/../controllers/ModController.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$cost = $_POST['cost'];

$controller = new ModController();
$controller->update($id, $title, $description, $cost);

header("Location: ../../view_mods.html?updated=1");
?>
