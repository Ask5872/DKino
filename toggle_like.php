<?php
// toggle_like.php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $movie_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Проверяем, есть ли лайк
    $check = mysqli_query($conn, "SELECT * FROM favorites WHERE user_id=$user_id AND movie_id=$movie_id");

    if (mysqli_num_rows($check) > 0) {
        // Удаляем
        mysqli_query($conn, "DELETE FROM favorites WHERE user_id=$user_id AND movie_id=$movie_id");
    } else {
        // Добавляем
        mysqli_query($conn, "INSERT INTO favorites (user_id, movie_id) VALUES ($user_id, $movie_id)");
    }
}

// Возвращаем пользователя назад (на ту же страницу, где он нажал)
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>