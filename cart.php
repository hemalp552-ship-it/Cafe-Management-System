
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['menu_id'];
    $check = mysqli_prepare($conn, "SELECT id FROM menu WHERE id=?");
    mysqli_stmt_bind_param($check, "i", $id);
    mysqli_stmt_execute($check);
    $valid = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($valid)) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    header("Location: cart.php");
    exit();
}

if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        if ($qty <= 0) unset($_SESSION['cart'][$id]);
        elseif (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = min($qty, 100);
    }
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: cart.php");
    exit();
}

$items = [];
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM menu WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($item) {
        $item['qty'] = $qty;
        $item['subtotal'] = $item['price'] * $qty;
        $total += $item['subtotal'];
        $items[] = $item;
    } else {
        unset($_SESSION['cart'][$id]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>My Cart - Cafe Corner</title>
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
<a href="customer_menu.php" class="btn btn-warning btn-sm">Back to Menu</a>
</nav>

<div class="container py-4">
<h2 class="mb-4">🛒 My Shopping Cart</h2>

<?php if (!$items): ?>
<div class="card p-4 text-center shadow">
<h4>Your cart is empty!</h4>
<a href="customer_menu.php" class="btn btn-cafe mt-3">Explore Menu</a>
</div>
<?php else: ?>
<div class="card shadow p-3">
<form method="POST">
<div class="table-responsive">
<table class="table align-middle">
<tr><th>Food</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['item_name']) ?></td>
<td>₹<?= number_format($item['price'],2) ?></td>
<td><input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="0" max="100" class="form-control" style="width:85px"></td>
<td>₹<?= number_format($item['subtotal'],2) ?></td>
<td><a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-danger btn-sm">Remove</a></td>
</tr>
<?php endforeach; ?>
</table>
</div>
<button name="update" class="btn btn-secondary">Update Cart</button>
</form>

<hr>
<h4 class="text-end">Total: ₹<?= number_format($total,2) ?></h4>
<a href="checkout.php" class="btn btn-cafe w-100 mt-2">Proceed to Checkout</a>
</div>
<?php endif; ?>
</div>
</body>
</html>
