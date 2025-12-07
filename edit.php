<?php
require_once 'db.php';

// Защита админа
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Доступ запрещен");
}

// Получаем ID фильма
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}
$id = (int)$_GET['id'];

// Если нажали "Сохранить"
if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $year = (int)$_POST['year'];
    $rating = (float)$_POST['rating'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $poster = mysqli_real_escape_string($conn, $_POST['poster_url']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);

    $sql = "UPDATE movies SET title='$title', year='$year', rating='$rating', description='$desc', poster_url='$poster', genre='$genre' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php"); // Возврат в админку
        exit();
    } else {
        $error = "Ошибка обновления: " . mysqli_error($conn);
    }
}

// Получаем данные фильма чтобы заполнить форму
$movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id=$id"));
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #121212; color: #fff; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #1e1e1e; border: 1px solid #333; width: 100%; max-width: 600px; }
        .form-control, .form-select { background: #2b2b2b; color: #fff; border: 1px solid #444; }
        .form-control:focus { background: #333; color: #fff; border-color: #0d6efd; box-shadow: none; }
        label { color: #ccc; }
    </style>
</head>
<body>

<div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>✏️ Редактирование</h3>
        <a href="admin.php" class="btn btn-outline-secondary btn-sm">Отмена</a>
    </div>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Название фильма</label>
            <input type="text" name="title" class="form-control" value="<?=htmlspecialchars($movie['title'])?>" required>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-4">
                <label class="form-label">Год</label>
                <input type="number" name="year" class="form-control" value="<?=$movie['year']?>" required>
            </div>
            <div class="col-4">
                <label class="form-label">Рейтинг</label>
                <input type="text" name="rating" class="form-control" value="<?=$movie['rating']?>">
            </div>
            <div class="col-4">
                <label class="form-label">Жанр</label>
                <input type="text" name="genre" class="form-control" value="<?=htmlspecialchars($movie['genre'])?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Ссылка на постер</label>
            <input type="text" name="poster_url" class="form-control" value="<?=htmlspecialchars($movie['poster_url'])?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control" rows="5"><?=htmlspecialchars($movie['description'])?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary w-100 fw-bold">Сохранить изменения</button>
    </form>
</div>

</body>
</html>