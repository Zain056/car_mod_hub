<?php
session_start();

// Only allow logged-in admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.html?error=admin_only");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Car Mods Hub</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
<header>
    <nav class="navbar">
        <div class="logo"><a href="index.html">Car Mods Hub</a></div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="view_mods.html">View Mods</a></li>
            <li><a href="add_mod.html">Add Mod</a></li>
            <li><a href="admin_dashboard.php" class="active">Admin</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="signup.html">Sign Up</a></li>
            <li><a href="php/routes/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <h2>Admin Dashboard</h2>
    <p class="hint">Basic statistics of the system.</p>

    <div id="adminStats" class="dashboard-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p id="totalUsers">-</p>
        </div>
        <div class="stat-card">
            <h3>Total Modifications</h3>
            <p id="totalMods">-</p>
        </div>
    </div>
</main>

<script src="js/ui.js"></script>
</body>
</html>