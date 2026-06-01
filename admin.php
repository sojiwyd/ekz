<?php
require_once 'db.php';

if ($_POST) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $sql = "UPDATE orders SET status='$status' WHERE id='$id'";
    $pdo->query($sql);
}

$sql = "SELECT orders.*, users.fio, users.phone 
        FROM orders 
        LEFT JOIN users ON orders.user_id = users.id";

$orders = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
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

<div class="big">
    <h1>Панель администратора</h1>
    <hr>
    <div class="orders-list">            
        <?php foreach ($orders as $order): ?>
            <div class="card">
                <p>Клиент: <?php echo $order['fio']; ?></p>
                <p>Телефон: <?php echo $order['phone']; ?></p>
                <p>Вид работы: <?php echo $order['work_type']; ?></p>
                <p>Дата: <?php echo $order['work_date']; ?></p>
                <p>Площадь: <?php echo $order['area']; ?></p>
                <p>Оплата: <?php echo $order['payment']; ?></p>
                <p>Статус: <?php echo $order['status']; ?></p>

                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                    <select name="status">
                        <option value="Новый">Новый</option>
                        <option value="Мастер выехал">Мастер выехал</option>
                        <option value="Выполнен">Выполнен</option>
                    </select>
                    <button type="submit">Изменить статус</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<footer>
    <img src="img/logo-1.png" alt="logo" class="site-logo">
    <a href="login.php" class="footer-link">Вход</a>
</footer>

</body>
</html>