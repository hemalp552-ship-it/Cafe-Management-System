
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>Customer Menu - Cafe Corner</title>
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
    border-radius:15px;
    overflow:hidden
}
.food-img{
    width:100%;
    height:190px;
    object-fit:contain;
    background:#fff
}
.btn-cafe{
    background:#432c20;
    color:white
}
.btn-cafe:hover{
    background:#654331;
    color:white
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark px-4 py-3">
<a href="customer_dashboard.php" class="navbar-brand">☕ Cafe Corner</a>
<div>
<a href="cart.php" class="btn btn-warning btn-sm">🛒 Cart</a>
<a href="customer_dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
</div>
</nav>

<div class="container py-4">
<h2 class="text-center mb-4">Our Delicious Menu</h2>

<div class="row g-4">
<?php while($item = mysqli_fetch_assoc($result)): ?>
<div class="col-md-4 col-sm-6">
<div class="card shadow h-100">
<?php if(!empty($item['image'])): ?>
<img src="images/<?= htmlspecialchars($item['image']) ?>" class="food-img" alt="Food">
<?php else: ?>
<div class="food-img d-flex align-items-center justify-content-center fs-1">🍽️</div>
<?php endif; ?>

<div class="card-body">
<h5><?= htmlspecialchars($item['item_name']) ?></h5>
<p><?= htmlspecialchars($item['description'] ?? '') ?></p>
<h5 class="text-success">₹<?= number_format($item['price'],2) ?></h5>

<form action="cart.php" method="POST">
<input type="hidden" name="menu_id" value="<?= (int)$item['id'] ?>">
<input type="hidden" name="add_to_cart" value="1">
<button class="btn btn-cafe w-100">Add to Cart 🛒</button>
</form>
</div>
</div>
</div>
<?php endwhile; ?>
</div>

<?php if(mysqli_num_rows($result)==0): ?>
<p class="text-center">No food items available.</p>
<?php endif; ?>
</div>
</body>
</html>
