<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: index.php");
    exit;
}

$msg = $_GET['msg'] ?? '';
$error_msg = '';

if (isset($_GET['delete_film'])) {
    $film_id = (int)$_GET['delete_film'];
    try {
        mysqli_query($conn, "DELETE FROM CartItems WHERE filmId = $film_id");
        mysqli_query($conn, "DELETE FROM Films WHERE id = $film_id");
        header("Location: manage_films.php?msg=" . urlencode("Film deleted successfully!"));
        exit;
    }
    catch (mysqli_sql_exception $e) {
        $error_msg = "Cannot delete this film because it is still referenced in rental history.";
    }
}

$search = trim($_GET['search'] ?? '');
$genre_filter = (int)($_GET['genre'] ?? 0);

$where = [];
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where[] = "(Films.title LIKE '%$s%' OR Films.director LIKE '%$s%')";
}

if ($genre_filter > 0) {
    $where[] = "Films.genreId = $genre_filter";
}

$sql = "SELECT Films.*, Genre.name AS genre_name
        FROM Films
        JOIN Genre ON Films.genreId = Genre.id";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY Films.id DESC";

$films = mysqli_query($conn, $sql);
$genres = mysqli_query($conn, "SELECT * FROM Genre ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Films - CineRent</title>
    <link rel="stylesheet" href="css/manage_films.css">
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px">
            <div>
                <a href="admin.php" class="back-link">&larr; Back to Dashboard</a>
                <h2 style="margin-top: 6px;">Manage Films</h2>
            </div>
            <a href="film_form.php" class="btn-rent">+ Add New Film</a>
        </div>

        <?php if ($msg !== ''): ?>
            <div class="cart-alert"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <?php if ($error_msg !== ''): ?>
            <div class="error-alert">&#9888; <?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <section class="admin-section">
            <form action="manage_films.php" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" name="search" placeholder="Search by title or director..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; min-width: 220px;">
                <select name="genre">
                    <option value="0">All Genres</option>
                    <?php while ($g = mysqli_fetch_assoc($genres)): ?>
                        <option value="<?= $g['id'] ?>" <?= ($genre_filter == $g['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn-rent">Search</button>
                <a href="manage_films.php" class="btn-remove" style="display: inline-flex; align-items: center;">Reset</a>
            </form>
        </section>

        <section class="admin-section">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Director</th>
                        <th>Year</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($films) > 0) :?>
                        <?php while ($f = mysqli_fetch_assoc($films)): ?>
                            <tr>
                                <td>#<?= $f['id'] ?></td>
                                <td>
                                    <?php if (!empty($f['poster'])): ?>
                                        <img src="<?= htmlspecialchars($f['poster']) ?>" alt="poster" style="width: 45px; height: 65px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <span style="color: var(--muted); font-size: 12px;">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($f['title']) ?></strong></td>
                                <td><?= htmlspecialchars($f['genre_name']) ?></td>
                                <td><?= htmlspecialchars($f['director'] ?? '-') ?></td>
                                <td><?=  htmlspecialchars($f['releaseYear']) ?></td>
                                <td><?= $f['stock'] ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <a href="film_form.php?id=<?= $f['id'] ?>" class="btn-update" style="text-decoration: none;">Edit</a>
                                        <a href="manage_films.php?delete_film=<?= $f['id'] ?>" class="btn-remove" onclick="return confirm('Delete this film?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--muted);">No films found.</td>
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