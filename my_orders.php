
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];

$stmt = mysqli_prepare($conn, "
    SELECT o.id, o.total_amount, o.order_date, c.id AS customer_id
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN customer_users u ON u.id = ?
    WHERE c.customer_name = u.name AND c.phone = u.phone
    ORDER BY o.id DESC
");
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>My Orders - Cafe Corner</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f7f0e7;
    color:#432c20
}
.navbar{
    background:#432c20
}
.card{
    border:0;
    border-radius:15px
}
.btn-cafe{
    background:#432c20;
    color:white
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark p-3">
<a href="customer_dashboard.php" class="navbar-brand">☕ Cafe Corner</a>
<a href="customer_dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
</nav>

<div class="container py-4">
<h2 class="mb-4">📦 My Orders</h2>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">Your order has been placed successfully!</div>
<?php endif; ?>

<?php if(mysqli_num_rows($orders)>0): ?>
<?php while($order=mysqli_fetch_assoc($orders)): ?>
<div class="card shadow p-3 mb-3">
<h5>Order #<?= $order['id'] ?></h5>
<p>Date: <?= htmlspecialchars($order['order_date']) ?></p>

<?php
$id = (int)$order['id'];
$detail = mysqli_prepare($conn, "
    SELECT m.item_name, oi.quantity, oi.price
    FROM order_items oi
    JOIN menu m ON oi.menu_id=m.id
    WHERE oi.order_id=?
");
mysqli_stmt_bind_param($detail, "i", $id);
mysqli_stmt_execute($detail);
$items = mysqli_stmt_get_result($detail);
?>

<?php while($item=mysqli_fetch_assoc($items)): ?>
<div class="d-flex justify-content-between border-bottom py-2">
<span><?= htmlspecialchars($item['item_name']) ?> × <?= $item['quantity'] ?></span>
<span>₹<?= number_format($item['price']*$item['quantity'],2) ?></span>
</div>
<?php endwhile; ?>

<h5 class="text-end mt-3">Total: ₹<?= number_format($order['total_amount'],2) ?></h5>
</div>
<?php endwhile; ?>
<?php else: ?>
<div class="card shadow p-4 text-center">
<h5>No orders found!</h5>
<a href="customer_menu.php" class="btn btn-cafe mt-3">Order Now</a>
</div>
<?php endif; ?>
</div>
</body>
</html>
