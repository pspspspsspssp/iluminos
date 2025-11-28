<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .registration-form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        .registration-form h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .registration-form input[type="text"],
        .registration-form input[type="email"],
        .registration-form input[type="tel"],
        .registration-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        .registration-form button {
            width: 100%;
            padding: 10px;
            background-color: #30bed1;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }

        .registration-form button:hover {
            background-color: #30bed1;
        }
    </style>
</head>
<body>
    <div class="registration-form">
        <h2>Регистрация</h2>
        <form action="profiles.php" method="GET">
        <input type="text" name="login" placeholder="Введите логин">
                <input type="password" name="password" placeholder="Введите пароль">
                <input type="text" name="full_name" placeholder="Введите ФИО">
                <input type="tel" name="phone" placeholder="Введите телефон">
                <input type="email" name="email" placeholder="Введите email">
            <button type="submit">Зарегистрироваться</button>
            <br><br>
            <a href="index.php" class="back-to-home-btn">Вернуться на главную</a>
        </form>
    </div>
</body>
</html>
<?php
require_once('db.php');
    $login = $_POST['login'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';

$sql = "INSERT INTO `Users`(`username`,`email`,`password`,`full_name`,`phone`)VALUES('$login','$email','$password','$full_name','$phone')";
if (empty($login) || empty($pass) || empty($email) || empty($famaly) || empty($phone)){
    echo 'Заполните все поля';
} else {
        $sql = "INSERT INTO `Users` (username,password,email,full_name,phone) VALUES ('$login', '$pass', '$email', '$famaly', '$phone')";
        if ($conn->query($sql)) {
            echo 'Успешная регистрация';
        }else{
            echo $conn -> error;
        }
    }

?>
