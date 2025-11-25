<?php
// Show errors while developing (you can remove later)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../../login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "This page must be accessed via the Add Mod form (POST request).";
    exit;
}

require_once __DIR__ . '/../controllers/ModController.php';

// Basic form fields
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$cost = $_POST['cost'] ?? '';

// Handle file upload (optional)
$imagePath = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../../uploads/';

    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $tmpName = $_FILES['image']['tmp_name'];
    $originalName = basename($_FILES['image']['name']);

    // Get extension and simple validation
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($ext, $allowed)) {
        // Create unique filename
        $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalName);
        $targetPath = $uploadDir . $newName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            // Save relative path to store in DB
            $imagePath = 'uploads/' . $newName;
        }
    }
}

$controller = new ModController();
$ok = $controller->add($_SESSION['user']['id'], $title, $description, $cost, $imagePath);

if ($ok) {
    header("Location: ../../view_mods.html?added=1");
} else {
    echo "Error: could not insert modification into database.";
}