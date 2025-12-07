<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$my_email = isset($_SESSION['email']) ? $_SESSION['email'] : 'Не определен';

$msg_out = "";
if (isset($_POST['send'])) {
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO suggestions (user_id, user_email, message) VALUES ($uid, '$my_email', '$text')");
    $msg_out = "✅ Идея отправлена!";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Идея - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212 !important;
            color: #fff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            width: 100%;
            max-width: 500px;
        }
        .form-control { background-color: #2b2b2b !important; border: 1px solid #444 !important; color: #ffffff !important; }
        .form-control:focus { background-color: #333 !important; border-color: #ffc107 !important; color: #fff !important; box-shadow: none !important; }
        .form-control:disabled { background-color: #222 !important; color: #aaa !important; }
        ::placeholder { color: #bbbbbb !important; opacity: 1; }
    </style>
</head>
<body>

<div class="card p-4">
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <h3 class="text-white m-0">💡 Есть идея?</h3>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Закрыть</a>
    </div>

    <?php if($msg_out): ?>
        <div class="alert alert-success"><?=$msg_out?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="text-secondary small">Ваш Email</label>
            <input type="text" class="form-control" value="<?=htmlspecialchars($my_email)?>" disabled>
        </div>
        <div class="mb-3">
            <textarea name="text" class="form-control" rows="5" placeholder="Напишите здесь ваше предложение..." required></textarea>
        </div>
        <button type="submit" name="send" class="btn btn-warning w-100 fw-bold">Отправить</button>
    </form>
</div>

</body>
</html>