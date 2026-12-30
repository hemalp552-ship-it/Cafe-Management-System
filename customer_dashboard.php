
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

$name = htmlspecialchars($_SESSION['customer_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>Customer Dashboard - Cafe Corner</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f7f0e7;
    color:#432c20
}
.navbar,.footer{
    background:#432c20;
    color:white
}
.hero{
    background:linear-gradient(90deg,#432c20dd,#432c2080),url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1400') center/cover;
    color:white;
    padding:90px 20px;
    border-radius:18px
}
.card{
    border:0;
    border-radius:15px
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

<nav class="navbar navbar-dark px-4">
<a class="navbar-brand fw-bold" href="customer_dashboard.php">☕ Cafe Corner</a>
<div>
<a href="customer_menu.php" class="btn btn-outline-light btn-sm">Menu</a>
<a href="my_orders.php" class="btn btn-outline-light btn-sm">My Orders</a>
<a href="profile.php" class="btn btn-outline-light btn-sm">Profile</a>
<a href="customer_logout.php" class="btn btn-warning btn-sm">Logout</a>
</div>
</nav>

<div class="container my-4">
<div class="hero text-center">
<h1>Welcome, <?= $name ?>!</h1>
<h4>Fresh Coffee, Delicious Food, Happy Moments!</h4>
<a href="customer_menu.php" class="btn btn-warning mt-3">Order Now</a>
</div>

<h3 class="text-center my-4">What Would You Like Today?</h3>

<div class="row g-4">
<div class="col-md-4">
<div class="card shadow p-4 text-center h-100">
<h1>🍔</h1>
<h4>Explore Menu</h4>
<p>Discover delicious food and drinks.</p>
<a href="customer_menu.php" class="btn btn-cafe">View Menu</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4 text-center h-100">
<h1>🛒</h1>
<h4>My Cart</h4>
<p>Check your selected food items.</p>
<a href="cart.php" class="btn btn-cafe">View Cart</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4 text-center h-100">
<h1>📦</h1>
<h4>My Orders</h4>
<p>Check your previous orders.</p>
<a href="my_orders.php" class="btn btn-cafe">View Orders</a>
</div>
</div>
</div>
</div>

<footer class="footer text-center p-3 mt-5">
© 2026 Cafe Corner | All Rights Reserved
</footer>

</body>
</html>
