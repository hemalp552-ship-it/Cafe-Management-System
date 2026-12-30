
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";

if (isset($_POST['place_order'])) {
    $customer = (int)$_POST['customer_id'];
    $ids = $_POST['menu_id'] ?? [];
    $qtys = $_POST['quantity'] ?? [];
    $total = 0;
    $items = [];

    $check = mysqli_prepare($conn, "SELECT id FROM customers WHERE id=?");
    mysqli_stmt_bind_param($check, "i", $customer);
    mysqli_stmt_execute($check);

    $valid = $customer > 0 && count($ids) > 0 &&
        count($ids) == count($qtys) &&
        mysqli_fetch_assoc(mysqli_stmt_get_result($check));

    if ($valid) {
        foreach ($ids as $i => $id) {
            $id = (int)$id;
            $qty = (int)$qtys[$i];

            if ($id <= 0 || $qty <= 0 || $qty > 1000) {
                $valid = false;
                break;
            }

            $s = mysqli_prepare($conn, "SELECT price FROM menu WHERE id=?");
            mysqli_stmt_bind_param($s, "i", $id);
            mysqli_stmt_execute($s);
            $food = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

            if (!$food) {
                $valid = false;
                break;
            }

            $price = (float)$food['price'];
            $total += $price * $qty;
            $items[] = [$id, $qty, $price];
        }
    }

    if ($valid && $total > 0) {
        mysqli_begin_transaction($conn);

        try {
            $s = mysqli_prepare($conn, "INSERT INTO orders (customer_id,total_amount) VALUES (?,?)");
            mysqli_stmt_bind_param($s, "id", $customer, $total);
            mysqli_stmt_execute($s);
            $order = mysqli_insert_id($conn);

            $s = mysqli_prepare($conn, "INSERT INTO order_items (order_id,menu_id,quantity,price) VALUES (?,?,?,?)");

            foreach ($items as [$id, $qty, $price]) {
                mysqli_stmt_bind_param($s, "iiid", $order, $id, $qty, $price);
                mysqli_stmt_execute($s);
            }

            mysqli_commit($conn);
            header("Location: orders.php?success=1");
            exit();

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $msg = "Unable to save order.";
        }
    } else {
        $msg = "Please select a valid customer and food items.";
    }
}

if (isset($_GET['success'])) $msg = "Order placed successfully!";

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_name");
$menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY item_name");
$foods = mysqli_fetch_all($menu, MYSQLI_ASSOC);

$orders = mysqli_query($conn, "
SELECT o.*, c.customer_name,
GROUP_CONCAT(CONCAT(m.item_name,' x ',oi.quantity) SEPARATOR ', ') AS food_items
FROM orders o
LEFT JOIN customers c ON o.customer_id=c.id
LEFT JOIN order_items oi ON o.id=oi.order_id
LEFT JOIN menu m ON oi.menu_id=m.id
GROUP BY o.id ORDER BY o.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f7f2ea;
    color:#503326
}
.navbar{
    background:#39251c
}
.navbar-brand{
    color:#f5c77e!important;
    font-weight:bold
}
.card{
    border:0;
    border-radius:15px
}
.btn-coffee{
    background:#6f4632;
    color:white
}
.btn-coffee:hover{
    background:#503326;
    color:white
}
.total-box{
    background:#fff3d9;
    padding:18px;
    border-radius:12px
}
.food-row{
    background:#faf7f2;
    padding:12px;
    margin-bottom:10px;
    border-radius:12px
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark p-3">
<div class="container">
<a class="navbar-brand" href="index.php">☕ Cafe Corner</a>
<div>
<a class="btn btn-outline-light btn-sm" href="<?php echo $_SESSION['role']=='admin'?'dashboard.php':'staff_dashboard.php'; ?>">Dashboard</a>
<a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container py-4">
<h2>Order Management</h2>
<p class="text-muted">Manage cafe orders and purchases.</p>
<a href="customers.php" class="btn btn-coffee mb-3">+ Customers</a>

<?php if($msg): ?>
<div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<div class="card shadow-sm p-4 mb-4">
<h4>Create New Order</h4>

<form method="POST">
<label class="form-label fw-bold">Select Customer</label>
<select name="customer_id" class="form-select mb-3" required>
<option value="">Choose Customer</option>
<?php while($c=mysqli_fetch_assoc($customers)): ?>
<option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['customer_name']); ?></option>
<?php endwhile; ?>
</select>

<h5>Select Food Items</h5>
<div id="foodItems"></div>

<button type="button" class="btn btn-outline-secondary btn-sm" onclick="addItem()">+ Add Food Item</button>

<div class="total-box mt-3 d-flex justify-content-between">
<h5>Grand Total</h5>
<h4>₹<span id="total">0.00</span></h4>
</div>

<button name="place_order" class="btn btn-coffee w-100 mt-3">Place Order</button>
</form>
</div>

<template id="itemTemplate">
<div class="row food-row align-items-center">
<div class="col-md-7 mb-2">
<select name="menu_id[]" class="form-select food-select" required>
<option value="">Select Food</option>
<?php foreach($foods as $f): ?>
<option value="<?php echo $f['id']; ?>" data-price="<?php echo $f['price']; ?>">
<?php echo htmlspecialchars($f['item_name']); ?> - ₹<?php echo number_format($f['price'],2); ?>
</option>
<?php endforeach; ?>
</select>
</div>
<div class="col-md-3 mb-2">
<input type="number" name="quantity[]" class="form-control food-qty" value="1" min="1" max="1000" required>
</div>
<div class="col-md-2">
<button type="button" class="btn btn-danger btn-sm w-100" onclick="removeItem(this)">Remove</button>
</div>
</div>
</template>

<div class="card shadow-sm p-4">
<h4>Order History</h4>
<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr><th>ID</th><th>Customer</th><th>Food Items</th><th>Total</th><th>Date</th></tr>
</thead>
<tbody>
<?php while($o=mysqli_fetch_assoc($orders)): ?>
<tr>
<td>#<?php echo $o['id']; ?></td>
<td><?php echo htmlspecialchars($o['customer_name']??''); ?></td>
<td><?php echo htmlspecialchars($o['food_items']??''); ?></td>
<td>₹<?php echo number_format($o['total_amount'],2); ?></td>
<td><?php echo htmlspecialchars($o['order_date']); ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>

<script>
const container=document.getElementById('foodItems');
const template=document.getElementById('itemTemplate');

function addItem(){
container.appendChild(template.content.cloneNode(true));
calculateTotal();
}

function removeItem(btn){
btn.closest('.food-row').remove();
calculateTotal();
}

function calculateTotal(){
let total=0;
document.querySelectorAll('.food-row').forEach(row=>{
let price=Number(row.querySelector('.food-select').selectedOptions[0]?.dataset.price||0);
let qty=Number(row.querySelector('.food-qty').value||0);
total+=price*qty;
});
document.getElementById('total').innerText=total.toFixed(2);
}

container.addEventListener('change',calculateTotal);
container.addEventListener('input',calculateTotal);
addItem();
</script>

</body>
</html>
