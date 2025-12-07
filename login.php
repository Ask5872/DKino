<?php
require_once 'db.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Неверный пароль!";
        }
    } else {
        $error = "Пользователь не найден!";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212 !important;
            color: #ffffff !important; /* ВЕСЬ текст на странице белый */
            font-family: sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            background-color: #1e1e1e !important;
            border: 1px solid #333 !important;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }
        
        /* Заголовки и ссылки внутри карточки */
        h3 { color: #ffc107 !important; } /* Желтый заголовок */
        a { color: #cccccc !important; text-decoration: none; }
        a:hover { color: #ffffff !important; text-decoration: underline; }
        
        /* Поля ввода */
        .form-control {
            background-color: #2b2b2b !important;
            border: 1px solid #444 !important;
            color: #ffffff !important; /* Белый текст, который печатаем */
        }
        .form-control:focus {
            background-color: #333 !important;
            border-color: #ffc107 !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }
        /* Подсказки внутри полей (Email, Пароль) */
        ::placeholder {
            color: #bbbbbb !important; /* Светло-серый */
            opacity: 1 !important;
        }
        
        .btn-warning {
            background-color: #ffc107 !important;
            color: #000000 !important; /* Черный текст на желтой кнопке */
            font-weight: bold;
            border: none;
        }
    </style>
</head>
<body>
    <div class="card p-4">
        <h3 class="text-center mb-4">DKino Вход</h3>
        
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form method="POST">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Введите Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Введите пароль" required>
            </div>
            <button type="submit" name="login" class="btn btn-warning w-100 mb-3">Войти</button>
        </form>
        
        <div class="text-center">
            <a href="register.php">Нет аккаунта? Регистрация</a>
        </div>
    </div>
</body>
</html>