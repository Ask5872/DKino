<?php
require_once 'db.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$movie_id = (int)$_GET['id'];

if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
    $uid = $_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    mysqli_query($conn, "INSERT INTO reviews (user_id, movie_id, rating, comment) VALUES ($uid, $movie_id, $rating, '$comment')");
    header("Location: view.php?id=$movie_id"); exit();
}

$movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id=$movie_id"));
$reviews_res = mysqli_query($conn, "SELECT reviews.*, users.username FROM reviews JOIN users ON reviews.user_id = users.id WHERE movie_id=$movie_id ORDER BY created_at DESC");
$avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(rating) as r FROM reviews WHERE movie_id=$movie_id"))['r'];
$user_rating = round($avg, 1);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title><?=$movie['title']?> - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212 !important; color: #e0e0e0 !important; font-family: sans-serif; }
        .navbar { background-color: #000 !important; border-bottom: 1px solid #333; padding: 10px 0; }
        .navbar-brand { color: #ffc107 !important; font-weight: 900; font-size: 24px; text-transform: uppercase; }
        
        .form-control, .form-select { background-color: #2b2b2b !important; border: 1px solid #444 !important; color: #fff !important; }
        .form-control:focus, .form-select:focus { background-color: #333 !important; border-color: #ffc107 !important; color: #fff !important; box-shadow: none !important; }
        ::placeholder { color: #bbb !important; opacity: 1; }

        .review-card { background-color: #1e1e1e; border: 1px solid #333; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .badge-rating { background: #ffc107; color: #000; font-weight: bold; padding: 5px 10px; border-radius: 4px; }
        .btn-warning { background-color: #ffc107; border: none; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">DKino</a>
        <a href="index.php" class="btn btn-outline-light btn-sm">← Назад</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-12 col-md-4 mb-4">
            <img src="<?=$movie['poster_url']?>" class="w-100 rounded border border-dark" alt="Poster">
        </div>

        <div class="col-12 col-md-8">
            <h1 class="text-white fw-bold"><?=$movie['title']?> <span class="text-secondary">(<?=$movie['year']?>)</span></h1>
            
            <div class="mb-4 mt-2">
                <span class="badge-rating me-2">TMDB: <?=$movie['rating']?></span>
                <?php if($user_rating > 0): ?>
                    <span class="badge bg-success">Зрители: <?=$user_rating?>/10</span>
                <?php endif; ?>
            </div>

            <p class="lead text-light" style="font-size: 1.1rem;"><?=$movie['description']?></p>
            
            <hr class="border-secondary my-4">
            <div class="row text-secondary">
                <div class="col-12 col-sm-3 fw-bold">Жанр:</div>
                <div class="col-12 col-sm-9 text-white mb-2"><?=$movie['genre']?></div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 col-md-8 mx-auto">
            <h3 class="text-white mb-4">💬 Отзывы и оценки</h3>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="review-card mb-4">
                    <h5 class="text-white mb-3">Оставить отзыв</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="text-secondary small">Ваша оценка</label>
                            <select name="rating" class="form-select w-100">
                                <option value="10">10 - Шедевр</option>
                                <option value="8" selected>8 - Хорошо</option>
                                <option value="5">5 - Средне</option>
                                <option value="1">1 - Плохо</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="3" placeholder="Напишите здесь ваше мнение о фильме..." required></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-warning w-100">Опубликовать</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-dark border-secondary">
                    <a href="login.php" class="text-warning fw-bold">Войдите</a>, чтобы оставить отзыв.
                </div>
            <?php endif; ?>

            <?php while($row = mysqli_fetch_assoc($reviews_res)): ?>
                <div class="review-card">
                    <div class="d-flex justify-content-between mb-2">
                        <strong class="text-warning"><?=$row['username']?></strong>
                        <span class="badge bg-secondary">★ <?=$row['rating']?></span>
                    </div>
                    <p class="text-light mb-0"><?=nl2br(htmlspecialchars($row['comment']))?></p>
                    <small class="text-muted d-block mt-2 text-end"><?=$row['created_at']?></small>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>