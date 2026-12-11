<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$total_films = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Films"))['total'] ?? 0;
$total_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Users WHERE LOWER(role) = 'member'"))['total'] ?? 0;
$total_rentals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Rentals"))['total'] ?? 0;
$active_rentals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Rentals WHERE LOWER(status) = 'active'"))['total'] ?? 0;
$total_genres = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Genre"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CineRent</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <header>
        <div class="kiri">
            <div class="logo">
                <a href="index.php" style="text-decoration: none; color: white;">
                    <h1>CineRent</h1>
                </a>
            </div>
            <nav>
                <a href="index.php" class="nav-home">Home</a>
                <a href="catalog.php" class="nav-film">Film Catalog</a>
                <a href="admin.php" class="nav-film active">Dashboard</a>
            </nav>
        </div>
        <div class="kanan">
            <nav>
                <a href="profile.php" class="nav-film" style="color: white;">Admin: <?= htmlspecialchars($_SESSION['username']); ?></a>
                <a href="logout.php" class="nav-register" style="background-color: #555;">Logout</a>
            </nav>
        </div>
    </header>
    <hr class="hr-nav">
    
    <main class="admin-wrapper">
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 28px; margin-bottom:6px;">
            Welcome back, <span style="color: #e50914;"><?= htmlspecialchars($_SESSION['username']);?></span>
        </h2>
        <p style="color: var(--muted);">Here's an overview of the CineRent system.</p>
    </div>
        
        <section class="stats-grid">
            <div class="stat-card">
                <h3><?= $total_films ?></h3>
                <p>Total Films</p>
            </div>
            <div class="stat-card">
                <h3><?= $total_members ?></h3>
                <p>Members</p>
            </div>
            <div class="stat-card">
                <h3><?= $total_rentals?></h3>
                <p>Total Rentals</p>
            </div>
            <div class="stat-card">
                <h3><?= $active_rentals ?></h3>
                <p>Active Rentals</p>
        </div>
        <div class="stat-card">
            <h3><?= $total_genres ?></h3>
            <p>Genres</p>
        </div>
    </section>
    
    <div style="margin: 36px 0 16px;">
        <span style="color: #e50914; font-size: 12px; font-weight: bold; letter-spacing: 1px;">MANAGEMENT</span>
        <h3 style="font-size: 22px; margin-top: 4px;">Quick Access</h3>
    </div>
    
    <section class="admin-nav-grid">
        <a href="manage_films.php" class="admin-nav-card">
            <h4>Manage Films</h4>
            <p><?= $total_films ?> titles</p>
        </a>
        <a href="manage_genres.php" class="admin-nav-card">
            <h4>Manage Genres</h4>
            <p><?= $total_genres ?> categories</p>
        </a>
        <a href="manage_users.php" class="admin-nav-card">
            <h4>Manage Users</h4>
            <p><?= $total_members ?> members</p>
        </a>
        <a href="manage_rentals.php" class="admin-nav-card">
            <h4>Manage Rentals</h4>
            <p><?= $active_rentals ?> active</p>
        </a>
    </section>
</main>

<footer style="margin-top: 60px; padding: 30px 40px; border-top: 1px solid var(--border); text-align: center; color: var(--muted); font-size: 14px;">
        <p><strong>CineRent</strong> &bull; support@cinerent.com &bull; +62 21 1234-5678 &bull; Jakarta, Indonesia</p>
        <p style="margin-top: 8px;">&copy; 2026 CineRent — All rights reserved.</p>
</footer>
    
</body>
</html>
    