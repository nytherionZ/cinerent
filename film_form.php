<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role']?? '') !== 'admin'){
    header("Location: index.php");
    exit;
}

$is_edit = isset($_GET['id']) && is_numeric($_GET['id']);
$film_id = $is_edit ? (int)$_GET['id'] : 0;
$error_msg = '';

$film = [
    'title' => '',
    'description' => '',
    'director' => '',
    'releaseYear' => '',
    'stock' => '',
    'genreId' => '',
    'poster' => ''
];

if ($is_edit) {
    $res = mysqli_query($conn, "SELECT * FROM Films WHERE id = $film_id");
    if(mysqli_num_rows($res) === 0) {
        header("Location: manage_films.php");
        exit;
    }
    $film = mysqli_fetch_assoc($res);
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim ($_POST['description'] ?? '');
    $director = trim($_POST['director'] ?? '');
    $releaseYear = trim($_POST['releaseYear'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $genreId = (int)($_POST['genreId'] ?? 0);
    $current_year = (int)date('Y');

$film['title'] = $title;
    $film['description'] = $description;
    $film['director'] = $director;
    $film['releaseYear'] = $releaseYear;
    $film['stock'] = $stock;
    $film['genreId'] = $genreId;

    $cek_genre = mysqli_query($conn, "SELECT id FROM Genre WHERE id = $genreId");

    if (strlen($title) < 3 || strlen($title) > 50) {
        $error_msg = "Film Title must be between 3 and 50 characters.";
    } elseif ($description === '') {
        $error_msg = "Description must be filled.";
    } elseif ($director === '' || strlen($director) > 50) {
        $error_msg = "Director must be filled (max 50 characters).";
    } elseif (!is_numeric($releaseYear) || (int)$releaseYear > $current_year || (int)$releaseYear < 1888) {
        $error_msg = "Release Year must be numeric and cannot exceed $current_year.";
    } elseif (!is_numeric($stock) || (int)$stock < 0) {
        $error_msg = "Stock must be numeric and at least 0.";
    } elseif (mysqli_num_rows($cek_genre) === 0) {
        $error_msg = "Please select a valid genre.";
    } else {
        $poster_path = $film['poster'];
        $upload_ok = true;

        if (!empty($_FILES['poster']['name'])) {
            $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $error_msg = "Poster image must be a valid .jpg or .png file.";
                $upload_ok = false;
            } else {
                $file_name = time() . '_' . basename($_FILES['poster']['name']);
                $target = 'assets/' . $file_name;
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $target)) {
                    $poster_path = $target;
                } else {
                    $error_msg = "Failed to upload poster image.";
                    $upload_ok = false;
                }
            }
        } elseif (!$is_edit) {
            $error_msg = "Poster image (.jpg or .png) is required.";
            $upload_ok = false;
        }

        if ($upload_ok) {
            $t = mysqli_real_escape_string($conn, $title);
            $desc = mysqli_real_escape_string($conn, $description);
            $dir = mysqli_real_escape_string($conn, $director);
            $yr = (int)$releaseYear;
            $st = (int)$stock;
            $pos = mysqli_real_escape_string($conn, $poster_path);

            if ($is_edit) {
                $sql = "UPDATE Films SET title='$t', description='$desc', director='$dir', releaseYear=$yr, stock=$st, genreId=$genreId, poster='$pos' WHERE id=$film_id";
                $success_text = "Film updated successfully!";
            } else {
                $sql = "INSERT INTO Films (title, description, director, releaseYear, stock, genreId, poster) VALUES ('$t', '$desc', '$dir', $yr, $st, $genreId, '$pos')";
                $success_text = "Film added successfully!";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: manage_films.php?msg=" . urlencode($success_text));
                exit;
            } else {
                $error_msg = "Database error: failed to save film.";
            }
        }
    }
}

$genres = mysqli_query($conn, "SELECT * FROM Genre ORDER BY name ASC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_edit ? 'Edit Film' : 'Add New Film' ?> - CineRent</title>
    <link rel="stylesheet" href="css/film_form.css">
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

    <main class="cart-wrapper">
        <a href="manage_films.php" class="back-link">&larr; Back to Manage Films</a>
        <h2 style="margin-top: 8px;"><?= $is_edit ? 'Edit Film' : '+ Add New Film' ?></h2>

        <?php if ($error_msg !== ''): ?>
            <div class="error-alert">&#9888; <?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <section class="admin-section">
            <form action="film_form.php<?= $is_edit ? '?id=' . $film_id : '' ?>" method="POST" enctype="multipart/form-data">
                <div class="formgroup">
                    <label class="formlabel">Film Title *</label>
                    <input type="text" name="title" placeholder="3-50 characters" value="<?= htmlspecialchars($film['title']) ?>" required>
                </div>

                <div class="formgroup">
                    <label class="formlabel">Description *</label>
                    <textarea name="description" rows="3" placeholder="Film synopsis..." required style="width: 100%; background: #1f1f1f; border: 1px solid var(--border); color: white; padding: 10px 12px; border-radius: 6px; font-family: inherit;"><?= htmlspecialchars($film['description']) ?></textarea>
                </div>

                <div class="flexatas">
                    <div class="formgroup">
                        <label class="formlabel">Director *</label>
                        <input type="text" name="director" placeholder="Max 50 characters" value="<?= htmlspecialchars($film['director']) ?>" required>
                    </div>
                    <div class="formgroup">
                        <label class="formlabel">Release Year *</label>
                        <input type="number" name="releaseYear" placeholder="e.g. 2024" value="<?= htmlspecialchars($film['releaseYear']) ?>" required>
                    </div>
                </div>

                <div class="flexbawah">
                    <div class="formgroup">
                        <label class="formlabel">Stock *</label>
                        <input type="number" name="stock" min="0" placeholder="0+" value="<?= htmlspecialchars($film['stock']) ?>" required>
                    </div>
                    <div class="formgroup">
                        <label class="formlabel">Genre *</label>
                        <select name="genreId" required>
                            <option value="">-- Select Genre --</option>
                            <?php while ($g = mysqli_fetch_assoc($genres)): ?>
                                <option value="<?= $g['id'] ?>" <?= ($film['genreId'] == $g['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($g['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="formgroup">
                    <label class="formlabel">Poster Image <?= $is_edit ? '(leave blank to keep current)' : '*' ?></label>
                    <?php if ($is_edit && !empty($film['poster'])): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="<?= htmlspecialchars($film['poster']) ?>" alt="Current Poster" style="width: 70px; height: 100px; object-fit: cover; border-radius: 4px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="poster" accept=".jpg,.jpeg,.png" <?= $is_edit ? '' : 'required' ?>>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 16px;">
                    <button type="submit" class="btn-rent"><?= $is_edit ? 'Save Changes' : '+ Add Film' ?></button>
                    <a href="manage_films.php" class="btn-remove" style="display: inline-flex; align-items: center;">Cancel</a>
                </div>
            </form>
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
    </main>
</body>
</html>