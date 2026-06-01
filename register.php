<?php
require_once 'db.php';

$error = "";

if ($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if ($login == "" || $password == "" || $fio == "" || $phone == "" || $email == "") {
        $error = "Заполните все поля";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE login = ?");
        $stmt->execute([$login]);

        if ($stmt->fetchColumn() > 0) {
            $error = "Пользователь с таким логином уже существует";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (login, password, fio, phone, email)
                VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$login, $password, $fio, $phone, $email]);
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="img/logo-1.png" alt="logo" class="site-logo">
    <nav class="site-nav">
        <?php if (isset($_SESSION['admin'])): ?>
            <a href="admin.php">Панель</a>
            <a href="logout.php">Выйти</a>
        <?php elseif (isset($_SESSION['user_id'])): ?>
            <a href="orders.php">Мои заказы</a>
            <a href="add_order.php">Новый заказ</a>
            <a href="logout.php">Выйти</a>
            <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<div class="box">
    <h1>Регистрация</h1>

    <form method="post">
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <input type="text" name="fio" placeholder="ФИО" required>
        <input type="text" name="phone" placeholder="Телефон" required>
        <input type="email" name="email" placeholder="Email" required>
        <P> <button type="submit">Зарегистрироваться</button></P>
        <a href="login.php">Уже есть аккаунт? Войти</a>
    </form>

    <p><?php echo $error; ?></p>

</div>

<footer>
    <img src="img/logo-1.png" alt="logo" class="site-logo">
    <a href="login.php" class="footer-link">Вход</a>
</footer>

</body>

</html>