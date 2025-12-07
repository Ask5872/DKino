<?php
require_once 'db.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Такая почта уже занята!";
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - DKino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212 !important;
            color: #ffffff !important;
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
        
        h3 { color: #ffc107 !important; }
        a { color: #cccccc !important; text-decoration: none; }
        a:hover { color: #ffffff !important; text-decoration: underline; }
        
        .form-control {
            background-color: #2b2b2b !important;
            border: 1px solid #444 !important;
            color: #ffffff !important;
        }
        .form-control:focus {
            background-color: #333 !important;
            border-color: #ffc107 !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }
        ::placeholder {
            color: #bbbbbb !important;
            opacity: 1 !important;
        }
        
        .btn-warning {
            background-color: #ffc107 !important;
            color: #000000 !important;
            font-weight: bold;
            border: none;
        }
    </style>
</head>
<body>
    <div class="card p-4">
        <h3 class="text-center mb-4">DKino Регистрация</h3>
        
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Ваше имя" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Пароль" required>
            </div>
            <button type="submit" name="register" class="btn btn-warning w-100 mb-3">Создать аккаунт</button>
        </form>
        
        <div class="text-center">
            <a href="login.php">Уже есть аккаунт? Войти</a>
        </div>
    </div>
</body>
</html>