
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order = null;
$items = [];
$error = "";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, "SELECT o.*, c.customer_name, c.phone FROM orders o LEFT JOIN customers c ON o.customer_id=c.id WHERE o.id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($order) {
        $stmt = mysqli_prepare($conn, "SELECT oi.quantity, oi.price, m.item_name FROM order_items oi JOIN menu m ON oi.menu_id=m.id WHERE oi.order_id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) $items[] = $row;
    } else {
        $error = "Order not found.";
    }
}

$orders = mysqli_query($conn, "SELECT o.id, o.order_date, o.total_amount, c.customer_name FROM orders o LEFT JOIN customers c ON o.customer_id=c.id ORDER BY o.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Cafe Corner - Billing</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background:#f7f2ea;
    font-family:Arial
}
.navbar,.invoice-header,.table thead th {
    background:#503326;
    color:white
}
.navbar-brand {
    color:#f5c77e!important;
    font-weight:bold;
    font-size:23px
}
.page-title {
    color:#503326;
    font-weight:bold
}
.main-card,.invoice {
    border:0;
    border-radius:15px;
    background:white
}
.invoice {
    max-width:850px;
    margin:30px auto;
    padding:30px
}
.invoice-header {
    padding:25px;
    border-radius:12px;
    text-align:center
}
.invoice-header h2 {
    color:#f5c77e
}
.invoice-total {
    background:#fff3d9
}
.btn-coffee {
    background:#6f4632;
    color:white
}
.btn-coffee:hover {
    background:#503326;
    color:white
}
@media print {
.no-print {
    display:none!important
}
body {
    background:white
}
.invoice {
    margin:0;
    max-width:100%;
    box-shadow:none
}
}
</style>
</head>

<body>

<nav class="navbar p-3 no-print">
<div class="container">
<a class="navbar-brand" href="index.php">☕ Cafe Corner</a>
<div>
<a href="<?php echo $_SESSION['role']=='admin'?'dashboard.php':'staff_dashboard.php'; ?>" class="btn btn-outline-light btn-sm">Dashboard</a>
<a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container py-4 no-print">
<h2 class="page-title">Billing Management</h2>
<p class="text-muted">Generate, view and print customer bills.</p>

<div class="card main-card shadow-sm p-4">
<h4>📋 All Customer Orders</h4>

<div class="table-responsive">
<table class="table table-bordered table-hover mt-3">
<thead><tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Action</th></tr></thead>
<tbody>

<?php while ($o=mysqli_fetch_assoc($orders)) { ?>
<tr>
<td>#<?php echo $o['id']; ?></td>
<td><?php echo htmlspecialchars($o['customer_name']??''); ?></td>
<td><?php echo htmlspecialchars($o['order_date']); ?></td>
<td>₹<?php echo number_format($o['total_amount'],2); ?></td>
<td><a href="billing.php?id=<?php echo $o['id']; ?>" class="btn btn-coffee btn-sm">Generate Bill</a></td>
</tr>
<?php } ?>

</tbody>
</table>
</div>
</div>
</div>

<?php if ($error) { ?>
<div class="container"><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div></div>
<?php } ?>

<?php if ($order) {
$subtotal=(float)$order['total_amount'];
$gst=$subtotal*0.05;
$grandTotal=$subtotal+$gst;
?>

<div class="invoice shadow">

<div class="invoice-header">
<h2>☕ Cafe Corner</h2>
<p>Fresh Food | Fresh Moments</p>
<h4>CUSTOMER INVOICE</h4>
</div>

<div class="row mt-4">
<div class="col-sm-6">
<h6>BILL TO</h6>
<h5><?php echo htmlspecialchars($order['customer_name']??''); ?></h5>
<p>Phone: <?php echo htmlspecialchars($order['phone']??''); ?></p>
</div>

<div class="col-sm-6 text-sm-end">
<h6>INVOICE DETAILS</h6>
<p>Bill Number: #<?php echo $order['id']; ?></p>
<p>Date: <?php echo htmlspecialchars($order['order_date']); ?></p>
</div>
</div>

<hr>
<h5>Order Details</h5>

<div class="table-responsive">
<table class="table table-bordered">
<thead><tr><th>Food Item</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead>
<tbody>

<?php foreach ($items as $item) { ?>
<tr>
<td><?php echo htmlspecialchars($item['item_name']); ?></td>
<td>₹<?php echo number_format($item['price'],2); ?></td>
<td><?php echo $item['quantity']; ?></td>
<td>₹<?php echo number_format($item['price']*$item['quantity'],2); ?></td>
</tr>
<?php } ?>

</tbody>
</table>
</div>

<div class="row justify-content-end">
<div class="col-md-5">
<table class="table">
<tr><th>Subtotal</th><td class="text-end">₹<?php echo number_format($subtotal,2); ?></td></tr>
<tr><th>GST (5%)</th><td class="text-end">₹<?php echo number_format($gst,2); ?></td></tr>
<tr class="invoice-total"><th>Grand Total</th><th class="text-end">₹<?php echo number_format($grandTotal,2); ?></th></tr>
</table>
</div>
</div>

<hr>
<div class="text-center mt-4">
<h5 class="text-success">Thank You!</h5>
<p>Thank you for visiting Cafe Corner. We hope to serve you again!</p>
</div>

<div class="text-center mt-4 no-print">
<button onclick="window.print()" class="btn btn-success btn-lg">🖨 Print Bill</button>
<a href="billing.php" class="btn btn-secondary btn-lg">Back to Orders</a>
</div>

</div>
<?php } ?>

</body>
</html>
