<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$msg = $_GET['msg']??'';
$error_msg ='';

if(isset($_GET['delete_user'])){
    $del_id = (int)$_GET['delete_user'];
    if ($del_id === (int)$_SESSION['user_id']) {
        $error_msg = "You cannot delete your own account here.";
    } else{
        try{
            mysqli_query($conn, "DELETE FROM CartItems WHERE userID = $del_id");
            mysqli_query($conn, "DELETE FROM Users WHERE id = $del_id");
            header("Location: manage_users.php?msg=" . urlencode("User deleted successfully!"));
            exit;
        } catch (mysqli_sql_exception $e){
            $error_msg = "Cannot delete this user because they still have rental history.";
        }
    }
}
$users = mysqli_query($conn, "SELECT * FROM Users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - CineRent</title>
    <link rel="stylesheet" href="css/manage_users.css">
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
        <h2 style="margin-top: 6px;">Manage Users</h2>
        
        <?php if ($msg !== ''): ?>
            <div class="cart-alert"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
        <?php if ($error_msg !== ''): ?>
            <div class="error-alert">&#9888; <?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

            <section class="admin-section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no= 1; while ($u = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['gender']) ?></td>
                                <td><?= htmlspecialchars($u['dateOfBirth']) ?></td>
                                <td>
                                    <span class="status-badge <?= strtolower($u['role']) === 'admin' ? 'badge-active'  : 'badge-returned' ?>">
                                        <?= htmlspecialchars(ucfirst($u['role'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int) $u['id'] === (int)$_SESSION['user_id']): ?>
                                        <span style="color: var(--muted); font-size: 13px;">You</span>
                                    <?php else: ?>
                                        <a href="manage_users.php?delete_user=<?= $u['id'] ?>" class="btn-remove" onclick="return confirm('Delete user <?= htmlspecialchars($u['username']) ?>?')">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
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