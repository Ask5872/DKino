<?php
require_once 'db.php';

// Логика поиска
$where = [];
if (!empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "title LIKE '%$s%'";
}
if (!empty($_GET['genre']) && $_GET['genre'] != 'all') {
    $g = mysqli_real_escape_string($conn, $_GET['genre']);
    $where[] = "genre = '$g'";
}

$sql = "SELECT * FROM movies";
if (count($where) > 0) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

// Лайки
$my_likes = [];
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $fav = mysqli_query($conn, "SELECT movie_id FROM favorites WHERE user_id=$uid");
    while($f = mysqli_fetch_assoc($fav)) {
        $my_likes[] = $f['movie_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>DKino - Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212 !important; color: #e0e0e0 !important; font-family: sans-serif; min-height: 100vh; }
        
        /* ШАПКА */
        .navbar { background-color: #000 !important; border-bottom: 1px solid #333; padding: 10px 0; }
        .navbar-brand { color: #ffc107 !important; font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        /* Цвет иконки гамбургера */
        .navbar-toggler { border-color: #ffc107; }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 193, 7, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }

        /* ПОЛЯ ВВОДА */
        .form-control, .form-select { background-color: #2b2b2b !important; border: 1px solid #444 !important; color: #fff !important; }
        .form-control:focus, .form-select:focus { background-color: #333 !important; border-color: #ffc107 !important; color: #fff !important; box-shadow: none !important; }
        ::placeholder { color: #bbb !important; }

        /* КАРТОЧКА */
        .movie-card {
            background-color: #1e1e1e; border: 1px solid #333; border-radius: 8px; overflow: hidden;
            transition: transform 0.2s; height: 100%; display: flex; flex-direction: column;
        }
        .movie-card:hover { transform: translateY(-5px); border-color: #ffc107; }
        
        /* ПОСТЕР */
        .poster-link { display: block; position: relative; padding-top: 150%; overflow: hidden; }
        .poster-link img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; }
        
        /* ТЕКСТ И КНОПКИ */
        .card-body { padding: 12px; display: flex; flex-direction: column; flex-grow: 1; }
        .movie-title {
            color: #fff; font-weight: bold; font-size: 1rem; text-decoration: none;
            display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 5px;
        }
        .movie-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
        .btn-like { text-decoration: none; font-size: 1.3rem; }
        
        .btn-warning { background-color: #ffc107; border: none; font-weight: bold; color: #000; }
        .btn-outline-light { color: #ccc; border-color: #444; }
        
        /* АДАПТИВНОСТЬ ДЛЯ МОБИЛЬНЫХ */
        @media (max-width: 991px) {
            /* На телефонах кнопки меню на всю ширину */
            .navbar-collapse .btn, .navbar-collapse span { width: 100%; margin-bottom: 5px; text-align: center; }
            .navbar-collapse span { display: block; margin-top: 10px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">DKino</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <div class="ms-auto d-lg-flex align-items-center gap-2 mt-3 mt-lg-0">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-secondary me-lg-2">Привет, <?=$_SESSION['username']?></span>
                    <a href="profile.php" class="btn btn-sm btn-outline-light">👤 Профиль</a>
                    <a href="suggest.php" class="btn btn-sm btn-outline-warning">💡 Идея</a>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php" class="btn btn-sm btn-danger">Админка</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-outline-secondary">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning btn-sm">Войти</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <form action="index.php" method="GET" class="mb-4">
        <div class="row g-2">
            <div class="col-12 col-lg-8">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Найти фильм..." value="<?=$_GET['search'] ?? ''?>">
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <select name="genre" class="form-select form-select-lg">
                    <option value="all">Все жанры</option>
                    <option value="Фантастика">Фантастика</option>
                    <option value="Драма">Драма</option>
                    <option value="Комедия">Комедия</option>
                    <option value="Ужасы">Ужасы</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <button type="submit" class="btn btn-warning btn-lg w-100">Найти</button>
            </div>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 row-cols-xl-5 g-4">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <?php
                $view_link = isset($_SESSION['user_id']) ? "view.php?id=" . $row['id'] : "login.php";
                $is_liked = in_array($row['id'], $my_likes);
                $heart = $is_liked ? "❤️" : "🤍";
                $like_link = isset($_SESSION['user_id']) ? "toggle_like.php?id=" . $row['id'] : "login.php";
            ?>
            <div class="col">
                <div class="movie-card">
                    <a href="<?=$view_link?>" class="poster-link">
                        <img src="<?=$row['poster_url']?>" alt="<?=$row['title']?>">
                    </a>
                    <div class="card-body">
                        <a href="<?=$view_link?>" class="movie-title"><?=$row['title']?></a>
                        <div class="movie-footer">
                            <div class="text-secondary small">
                                <?=$row['year']?> <span class="text-warning ms-1">★ <?=$row['rating']?></span>
                            </div>
                            <a href="<?=$like_link?>" class="btn-like" title="В избранное"><?=$heart?></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>