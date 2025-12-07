<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT movies.* FROM movies 
        JOIN favorites ON movies.id = favorites.movie_id 
        WHERE favorites.user_id = $user_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Профиль - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212 !important; color: #e0e0e0 !important; font-family: sans-serif; }
        
        /* ШАПКА */
        .navbar { background-color: #000 !important; border-bottom: 1px solid #333; padding: 10px 0; }
        .navbar-brand { color: #ffc107 !important; font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .navbar-toggler { border-color: #ffc107; }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 193, 7, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }

        /* КАРТОЧКИ */
        .movie-card { background: #1e1e1e; border: 1px solid #333; border-radius: 8px; overflow: hidden; height: 100%; }
        .poster-wrap { position: relative; padding-top: 150%; overflow: hidden; }
        .poster-wrap img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; }
        
        .btn-outline-danger:hover { color: #fff; background-color: #dc3545; }
        
        @media (max-width: 991px) {
            .navbar-collapse .btn, .navbar-collapse span { width: 100%; margin-bottom: 5px; text-align: center; }
            .navbar-collapse span { display: block; margin-top: 10px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">DKino</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="profileMenu">
            <div class="ms-auto d-lg-flex align-items-center gap-2 mt-3 mt-lg-0">
                <span class="text-secondary me-lg-2">Профиль: <?=$_SESSION['username']?></span>
                <a href="index.php" class="btn btn-sm btn-outline-light">В каталог</a>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Выйти</a>
            </div>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <h2 class="mb-4 text-white">❤️ Мое избранное</h2>
    
    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="alert alert-secondary text-center" style="background: #222; border: 1px solid #444; color: #ccc;">
            В избранном пока пусто. <a href="index.php" class="text-warning">Перейти к фильмам</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col">
                <div class="movie-card">
                    <a href="view.php?id=<?=$row['id']?>" style="text-decoration:none;">
                        <div class="poster-wrap">
                            <img src="<?=$row['poster_url']?>" alt="">
                        </div>
                    </a>
                    <div class="p-2">
                        <div class="text-truncate fw-bold text-white mb-2"><?=$row['title']?></div>
                        <a href="toggle_like.php?id=<?=$row['id']?>" class="btn btn-sm btn-outline-danger w-100">Удалить</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>