<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$msg = $_GET['msg'] ?? '';
$error_msg = '';

//Cek apakah lagi mode Edit
$edit_id = isset($_GET['edit']) && is_numeric($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_name = '';
if ($edit_id > 0) {
    $res_edit = mysqli_query($conn, "SELECT * FROM Genre WHERE id = $edit_id");
    if ($row_edit = mysqli_fetch_assoc($res_edit)) {
        $edit_name = $row_edit['name'];
    } else {
        $edit_id = 0;
    }
}


//Handle Add / Edit Genre

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_genre'])){
    $genre_id = (int)($_POST['genre_id']?? 0);
    $name = trim($_POST['name']?? '');
    
    if ($name === ''){
        $error_msg = "Genre name must be filled.";
    } elseif (strlen($name)> 30) {
        $error_msg = "Genre name must be maximum 30 characters.";
    } else{
        $n = mysqli_real_escape_string($conn, $name);
        $cek = mysqli_query($conn, "SELECT id FROM Genre WHERE LOWER(name) = LOWER('$n') AND id != $genre_id");
        
        if(mysqli_num_rows($cek) > 0){
            $error_msg = "Genre '$name' already exist.";
        }else{
            if ($genre_id > 0) {
                mysqli_query($conn, "UPDATE Genre SET name = '$n' WHERE id = $genre_id");
                header("Location: manage_genres.php?msg=" . urlencode("Genre updated successfully!"));
                exit;
        } 
        else{
            mysqli_query($conn, "INSERT INTO Genre (name) VALUES ('$n')");
                header("Location: manage_genres.php?msg=" . urlencode("Genre added successfully!"));
                exit;
        }
    }
    }
    $edit_id = $genre_id;
    $edit_name = $name;
}

if (isset($_GET['delete_genre'])) {
    $del_id = (int)$_GET['delete_genre'];
    $cek_films = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Films WHERE genreId = $del_id"))['total'] ?? 0;

    if ($cek_films >0) {
        $error_msg = "Cannot delete this genre because it is still used by $cek_films film(s).";
    } 
    else {
        mysqli_query($conn, "DELETE FROM Genre WHERE id = $del_id");
        header("Location: manage_genres.php?msg=" . urlencode("Genre deleted successfully!"));
        exit;
    }
}

$genres = mysqli_query($conn, "SELECT Genre.*, COUNT(Films.id) AS film_count
FROM Genre
LEFT JOIN Films ON Genre.id = Films.genreId
GROUP BY Genre.id
ORDER BY Genre.id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Genres - CineRent</title>
    <link rel="stylesheet" href="css/manage_genres.css">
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
        <h2 style="margin-top: 6px;">Manage Genres</h2>

        <?php if ($msg !== ''): ?>
            <div class="cart-alert"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
            <?php if ($error_msg !== ''): ?>
                <div class="error-alert">&#9888; <?= htmlspecialchars($error_msg) ?></div>
            <?php endif; ?>

            <section class="admin-section">
                <h3><?= $edit_id > 0 ? 'Edit Genre' : 'Add New Genre' ?></h3>
                <form action="manage_genres.php" method="POST" style="display: flex; gap:10px; flex-wrap: wrap; align-items: center;">
                    <input type="hidden" name="genre_id" value="<?= $edit_id ?>">
                    <input type="text" name="name" placeholder="Genre name (max 30 chars)" maxlength="30" value="<?= htmlspecialchars($edit_name) ?>" required style="flex: 1; min-width: 220px; padding: 10px 12px; background: #1f1f1f; border: 1px solid var(--border); color: white; border-radius: 6px;">
                    <button type="submit" name="save_genre" class="btn-rent">
                        <?= $edit_id > 0 ? 'Save Changes' : '+  Add Genre' ?>
                    </button>
                    <?php if ($edit_id > 0): ?>
                        <a href="manage_genres.php" class="btn-remove">Cancel</a>
                    <?php endif; ?>
                </form>
            </section>

            
                
            <section class="admin-section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Genre Name</th>
                            <th>Films</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($g = mysqli_fetch_assoc($genres)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($g['name']) ?></strong></td>
                                <td><?= $g['film_count'] ?> film(s)</td>
                                <td style="display: flex; gap: 8px;">
                                    <a href="manage_genres.php?edit=<?= $g['id'] ?>" class="btn-update" style="text-decoration: none;">Edit</a>
                                    <a href="manage_genres.php?delete_genre=<?= $g['id'] ?>" class="btn-remove" onclick="return confirm('Delete genre <?= htmlspecialchars($g['name']) ?>?')">Delete</a>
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