<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_POST) {
    $user_id = $_SESSION['user_id'];
    $work_type = $_POST['work_type'];
    $work_date = $_POST['work_date'];
    $area = $_POST['area'];
    $payment = $_POST['payment'];

    if ($work_type == "" || $work_date == "" || $area == "" || $payment == "") {
        $error = "Заполните все поля";
    } else {
        $sql = "INSERT INTO orders (user_id, work_type, work_date, area, payment)
                VALUES ('$user_id', '$work_type', '$work_date', '$area', '$payment')";
        $pdo->query($sql);
        header("Location: orders.php");
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать заказ</title>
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
    <h1>Создать заказ</h1>

    <form method="post">

        <select name="work_type" required>
            <option value="">Выберите вид работы</option>
            <option value="Газон">Газон</option>
            <option value="Сорняки">Сорняки</option>
            <option value="Кусты">Кусты</option>
        </select>

        <p> <input type="date" name="work_date" required> </p>

        <input type="text" name="area" placeholder="Площадь территории" required>

        <select name="payment" required>
            <option value="">Выберите способ оплаты</option>
            <option value="Наличные">Наличные</option>
            <option value="Перевод">Перевод</option>
        </select>

        <p class = "btn"> <button type="submit">Отправить заказ</button> </p>
    </form>

    <p><?php echo $error; ?></p>
</div>

<footer>
    <img src="img/logo-1.png" alt="logo" class="site-logo">
    <a href="login.php" class="footer-link">Вход</a>
</footer>

</body>

</html>