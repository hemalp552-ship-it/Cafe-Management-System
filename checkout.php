
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header("Location: customer_menu.php");
    exit();
}

$msg = "";
$total = 0;
$items = [];

foreach ($cart as $id => $qty) {
    $id = (int)$id;
    $qty = (int)$qty;

    if ($qty < 1 || $qty > 100) continue;

    $stmt = mysqli_prepare($conn, "SELECT id,item_name,price FROM menu WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($item) {
        $item['qty'] = $qty;
        $total += $item['price'] * $qty;
        $items[] = $item;
    }
}

if (!$items) {
    die("No valid food items in cart. <a href='customer_menu.php'>Go to menu</a>");
}

if (isset($_POST['place_order'])) {
    mysqli_begin_transaction($conn);

    try {
        $customer_id = (int)$_SESSION['customer_id'];
        $stmt = mysqli_prepare($conn,
            "INSERT INTO customers (customer_name,phone) VALUES (?,?)");

        $user = mysqli_prepare($conn,
            "SELECT name,phone FROM customer_users WHERE id=?");
        mysqli_stmt_bind_param($user, "i", $customer_id);
        mysqli_stmt_execute($user);
        $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($user));

        if (!$customer) throw new Exception("Customer not found.");

        mysqli_stmt_bind_param($stmt, "ss",
            $customer['name'], $customer['phone']);
        mysqli_stmt_execute($stmt);
        $new_customer_id = mysqli_insert_id($conn);

        $order = mysqli_prepare($conn,
            "INSERT INTO orders (customer_id,total_amount) VALUES (?,?)");
        mysqli_stmt_bind_param($order, "id", $new_customer_id, $total);
        mysqli_stmt_execute($order);
        $order_id = mysqli_insert_id($conn);

        $detail = mysqli_prepare($conn,
            "INSERT INTO order_items (order_id,menu_id,quantity,price) VALUES (?,?,?,?)");

        foreach ($items as $item) {
            $menu_id = (int)$item['id'];
            $qty = (int)$item['qty'];
            $price = (float)$item['price'];
            mysqli_stmt_bind_param($detail, "iiid",
                $order_id, $menu_id, $qty, $price);
            mysqli_stmt_execute($detail);
        }

        mysqli_commit($conn);
        unset($_SESSION['cart']);
        header("Location: my_orders.php?success=1");
        exit();

    } catch (Throwable $e) {
        mysqli_rollback($conn);
        $msg = "Order failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>Checkout - Cafe Corner</title>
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
<a href="cart.php" class="btn btn-warning btn-sm">Back to Cart</a>
</nav>

<div class="container py-4">
<div class="card shadow p-4 mx-auto" style="max-width:650px">
<h2 class="text-center mb-4">Checkout</h2>

<?php if($msg): ?>
<div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<h5>Customer Details</h5>
<p>Name: <?= htmlspecialchars($customer['name'] ?? $_SESSION['customer_name']) ?></p>
<p>Phone: <?= htmlspecialchars($customer['phone'] ?? '') ?></p>

<h5 class="mt-3">Order Summary</h5>
<?php foreach($items as $item): ?>
<div class="d-flex justify-content-between border-bottom py-2">
<span><?= htmlspecialchars($item['item_name']) ?> × <?= $item['qty'] ?></span>
<span>₹<?= number_format($item['price']*$item['qty'],2) ?></span>
</div>
<?php endforeach; ?>

<h4 class="text-end mt-3">Total: ₹<?= number_format($total,2) ?></h4>

<form method="POST">
<button name="place_order" class="btn btn-cafe w-100 mt-3">
Confirm & Place Order
</button>
</form>
</div>
</div>
</body>
</html>
