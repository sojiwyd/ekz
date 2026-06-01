<?php
require_once 'db.php';
$error = "";

if ($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    if ($login == "" || $password == "") {
        $error = "Введите логин и пароль";
    } else {
        if ($login == 'Admin' && $password == 'Grass') {
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? AND password = ?");
        $stmt->execute([$login, $password]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fio'] = $user['fio'];
            header("Location: orders.php");
            exit;
        } else {
            $error = "Неверный логин или пароль";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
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
    <h1>Вход</h1>

<form method="post">
    <input type="text" name="login" placeholder="Логин" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <P class = "btn"> <button type="submit">Войти</button></P>
    <a href="register.php">Еще не зарегистрированы? Регистрация</a>
</form>

<p><?php echo $error; ?></p>

</div>

<footer>
    <img src="img/logo-1.png" alt="logo" class="site-logo">
    <a href="login.php" class="footer-link">Вход</a>
</footer>

</body>
</html>