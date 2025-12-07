<?php
require_once 'db.php';

// Проверка админа
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("<div style='background:#121212; color:white; height:100vh; display:flex; justify-content:center; align-items:center;'>Доступ запрещен. <a href='index.php' style='color:#ffc107; margin-left:10px;'>На главную</a></div>");
}

$msg = "";

// 1. АВТО-ПОИСК (TMDB)
if (isset($_POST['search_tmdb'])) {
    $key = "ВАШ_КЛЮЧ_TMDB"; // <--- Вставьте свой ключ
    $q = urlencode($_POST['search_title']);
    $url = "https://api.themoviedb.org/3/search/movie?api_key=$key&query=$q&language=ru-RU";
    $json = @file_get_contents($url);
    
    if ($json) {
        $data = json_decode($json, true);
        if (!empty($data['results'])) {
            $m = $data['results'][0];
            $ti = mysqli_real_escape_string($conn, $m['title']);
            $ov = mysqli_real_escape_string($conn, $m['overview']);
            $ye = (int)substr($m['release_date'] ?? '0000', 0, 4);
            $po = "https://image.tmdb.org/t/p/w500" . $m['poster_path'];
            $ra = $m['vote_average'];
            
            mysqli_query($conn, "INSERT INTO movies (title, genre, year, description, poster_url, rating) VALUES ('$ti', 'Кино', '$ye', '$ov', '$po', '$ra')");
            $msg = "✅ Фильм '$ti' добавлен из интернета!";
        } else {
            $msg = "❌ Фильм не найден.";
        }
    }
}

// 2. РУЧНОЕ ДОБАВЛЕНИЕ (С ЗАГРУЗКОЙ КАРТИНКИ)
if (isset($_POST['add_manual'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $year = (int)$_POST['year'];
    $rating = (float)$_POST['rating'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    // --- ЛОГИКА ЗАГРУЗКИ ФАЙЛА ---
    $poster_path = ""; // Путь по умолчанию (пустой)
    
    // Проверяем, был ли выбран файл
    if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] == 0) {
        $upload_dir = 'uploads/'; // Папка куда сохраняем
        // Создаем папку, если её нет (на всякий случай)
        if (!is_dir($upload_dir)) mkdir($upload_dir);
        
        // Генерируем уникальное имя (time + имя файла), чтобы не заменить другие фото
        $file_name = time() . "_" . basename($_FILES['poster_file']['name']);
        $target_file = $upload_dir . $file_name;
        
        // Перемещаем файл из временной папки в нашу
        if (move_uploaded_file($_FILES['poster_file']['tmp_name'], $target_file)) {
            $poster_path = $target_file; // Сохраняем путь для БД (например: uploads/123_foto.jpg)
        } else {
            $msg = "❌ Ошибка при загрузке картинки.";
        }
    } else {
        // Если файл не выбрали, можно поставить заглушку
        $poster_path = "https://via.placeholder.com/300x450?text=No+Image"; 
    }

    if (!$msg) { // Если ошибок нет
        $sql = "INSERT INTO movies (title, genre, year, description, poster_url, rating) 
                VALUES ('$title', '$genre', '$year', '$desc', '$poster_path', '$rating')";
        
        if(mysqli_query($conn, $sql)) {
            $msg = "✅ Фильм '$title' успешно добавлен!";
        } else {
            $msg = "Ошибка БД: " . mysqli_error($conn);
        }
    }
}

// 3. УДАЛЕНИЕ
if (isset($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM movies WHERE id=".(int)$_GET['del']);
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>DKino Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #121212; color: #fff; font-family: sans-serif; }
        
        /* Стили полей ввода */
        .form-control, .form-select {
            background: #2b2b2b; 
            color: #fff; 
            border: 1px solid #444;
        }
        .form-control:focus, .form-select:focus {
            background: #333; color: #fff; border-color: #ffc107; box-shadow: none;
        }
        
        /* ВАЖНО: Делаем подсказки (placeholder) светлыми */
        ::placeholder { color: #cccccc !important; opacity: 1; }
        
        /* Делаем подписи (label) белыми */
        .form-label { color: #ffffff !important; font-weight: bold; }
        
        /* Таблицы и карточки */
        .card { background: #1e1e1e; border: 1px solid #333; }
        .table { --bs-table-bg: #1e1e1e; --bs-table-color: #e0e0e0; border-color: #333; }
        
        .navbar { background: #000; border-bottom: 1px solid #333; }
        .navbar-brand { color: #ffc107 !important; font-weight: 900; }
        
        /* Для поля загрузки файла */
        input[type="file"]::file-selector-button {
            background-color: #444;
            color: white;
            border: 1px solid #666;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-3 mb-4">
    <div class="container justify-content-between">
        <span class="navbar-brand">DKino Admin</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">Вернуться на сайт</a>
    </div>
</nav>

<div class="container pb-5">
    <?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-4 h-100">
                <h4 class="text-warning mb-3">🚀 Авто-поиск (Интернет)</h4>
                <p class="text-light small">Введите название, и сайт сам скачает данные.</p>
                <form method="POST">
                    <label class="form-label">Название фильма</label>
                    <div class="input-group">
                        <input type="text" name="search_title" class="form-control" placeholder="Например: Аватар..." required>
                        <button type="submit" name="search_tmdb" class="btn btn-warning">Найти</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card p-4 h-100">
                <h4 class="text-info mb-3">✍️ Добавить вручную</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label">Название</label>
                            <input type="text" name="title" class="form-control" placeholder="Введите название..." required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Год</label>
                            <input type="number" name="year" class="form-control" placeholder="2025" required>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <label class="form-label">Загрузить постер</label>
                        <input type="file" name="poster_file" class="form-control" accept="image/*" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Жанр</label>
                            <select name="genre" class="form-select">
                                <option value="Фантастика">Фантастика</option>
                                <option value="Драма">Драма</option>
                                <option value="Комедия">Комедия</option>
                                <option value="Ужасы">Ужасы</option>
                                <option value="Боевик">Боевик</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Рейтинг (0-10)</label>
                            <input type="text" name="rating" class="form-control" placeholder="8.5">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="О чем этот фильм?"></textarea>
                    </div>

                    <button type="submit" name="add_manual" class="btn btn-info w-100 fw-bold">Добавить фильм</button>
                </form>
            </div>
        </div>
    </div>

    <h4 class="mt-4 mb-3 text-white">Список фильмов в базе</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 60px;">Фото</th>
                    <th>Название</th>
                    <th>Год</th>
                    <th style="width: 150px;">Управление</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                    <td><?=$row['id']?></td>
                    <td><img src="<?=$row['poster_url']?>" width="40" style="border-radius: 4px;"></td>
                    <td class="fw-bold"><?=$row['title']?></td>
                    <td><?=$row['year']?></td>
                    <td>
                        <a href="edit.php?id=<?=$row['id']?>" class="btn btn-primary btn-sm me-1">✏️</a>
                        <a href="admin.php?del=<?=$row['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <h4 class="mt-5 text-white">Сообщения пользователей</h4>
    <ul class="list-group">
        <?php
        $sug = mysqli_query($conn, "SELECT * FROM suggestions ORDER BY id DESC");
        while($s = mysqli_fetch_assoc($sug)):
        ?>
        <li class="list-group-item" style="background: #1e1e1e; color: #ccc; border-color: #333;">
            <b class="text-warning"><?=$s['user_email']?>:</b> <?=$s['message']?>
        </li>
        <?php endwhile; ?>
    </ul>
</div>

</body>
</html>