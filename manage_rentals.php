<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}
$rentals = mysqli_query($conn, "SELECT Rentals.*, Users.username, Users.email
                                FROM Rentals
                                JOIN Users ON Rentals.userId = Users.id
                                ORDER BY Rentals.id DESC");
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rentals - CineRent</title>
    <link rel="stylesheet" href="css/manage_rentals.css">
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
    <a href="admin.php" class="back-link">&larr; Back to Dashboard</a>
    <h2 style="margin-top: 6px;">Manage Rentals</h2>
    
    <section class="admin-section">
        <table class="admin-table"> 
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Films</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($rentals) > 0): ?>
                    <?php while ($r =mysqli_fetch_assoc($rentals)): ?>
                        <?php
                            $r_id = (int)$r['id'];
                            $films_q = mysqli_query($conn, "SELECT Films.title
                            FROM RentalDetails
                            JOIN Films ON RentalDetails.filmId = Films.id
                            WHERE RentalDetails.rentalId = $r_id");
                            $film_titles = [];
                            while ($f = mysqli_fetch_assoc($films_q)) {
                                $film_titles[] = htmlspecialchars($f['title']);
                            }
                            ?>
                            <tr>
                                <td>#<?= $r['id'] ?></td>
                                <td>
                                    <strong><?=  htmlspecialchars($r['username']) ?></strong><br>
                                    <span style="color: var(--muted); font-size: 12px;"><?= htmlspecialchars($r['email']) ?></span>
                                </td>
                                <td><?= !empty($film_titles) ? implode(', ', $film_titles) : '-' ?></td>
                                <td><?= htmlspecialchars($r['borrowDate']) ?></td>
                                <td><?= htmlspecialchars($r['dueDate']) ?></td>
                                <td><?= $r['returnDate'] ? htmlspecialchars($r['returnDate']) : '-' ?></td>
                                <td>
                                    <span class="status-badge <?= strtolower($r['status']) === 'active' ? 'badge-active' : 'badge-returned' ?>">
                                        <?= htmlspecialchars($r['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--muted);">No rental transactions yet.</td>
                        </tr>
                    <?php endif; ?>
            </tbody>
        </table>
    </section>   
     
    </main>
    <footer>
        <div class="footer-down">
            <p><strong>CineRent</strong> &bull; support@cinerent.com &bull; +62 21 1234-5678 &bull; Jakarta, Indonesia</p>
            <p style="margin-top: 6px;">&copy; 2026 CineRent — All rights reserved.</p>
        </div>
    </footer>

        
 
</body>
</html>