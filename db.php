<?php
// db.php
session_start(); // Запускаем сессии на всех страницах

$host = "localhost";
$user = "root";
$pass = "";
$db_name = "movie_catalog";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
?>