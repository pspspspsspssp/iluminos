<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        .login-form h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .login-form input[type="text"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        .login-form button {
            width: 100%;
            padding: 10px;
            background-color: #30bed1;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }

        .login-form button:hover {
            background-color: #30bed1;
        }
    </style>
</head>
<body>
    <div class="login-form">
        <h2>Авторизация</h2>
        <form action="profiles.php" method="GET">
            <input type="text" placeholder="Логин" name="email" required />
            <input type="password" placeholder="Пароль" name="password" required />
            <!-- <a href="" class="button" >   -->
                <button type="submit">Войти</button>
            <!-- </a> -->
            <br><br>
            <a href="register.php" class="back-to-home-btn">Зарегистрироваться</a><br><br>
            <a href="index.php" class="back-to-home-btn">Вернуться на главную</a>
        </form>
    </div>
</body>
</html>

<?php
require_once('db.php');
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$mysql = "SELECT * FROM `users` WHERE `email`='$email' AND `password`='$password'";
$result = mysqli_query($conn, $mysql);
if ($result->num_rows === 0) {
    echo "Неверный email или пароль";
} else {
    $user = $result->fetch_assoc();}
?>
