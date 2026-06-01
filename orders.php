<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['save_review'])) {
    $order_id = $_POST['order_id'];
    $review = $_POST['review'];

    $stmt = $pdo->prepare("UPDATE orders 
            SET review = ? 
            WHERE id = ? 
            AND user_id = ?");
    $stmt->execute([$review, $order_id, $user_id]);
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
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
    <div class = "text">
        <h1>Мои заказы</h1>

        <p>Здравствуйте, <?php echo $_SESSION['fio']; ?></p>

        <a href="add_order.php">Создать заказ</a>
        <hr>
    </div>            
    <div class="orders-list">           
        <?php foreach ($orders as $order): ?>
            <div class="card">
                <p>Вид работы: <?php echo $order['work_type']; ?></p>
                <p>Дата: <?php echo $order['work_date']; ?></p>
                <p>Площадь: <?php echo $order['area']; ?></p>
                <p>Оплата: <?php echo $order['payment']; ?></p>
                <p>Статус: <?php echo $order['status']; ?></p>

                <form method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

                    <input type="text" name="review" placeholder="Оставьте отзыв" value="<?php echo isset($order['review']) ? htmlspecialchars($order['review'], ENT_QUOTES, 'UTF-8') : ''; ?>">

                    <button type="submit" name="save_review">
                        Сохранить отзыв
                    </button>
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