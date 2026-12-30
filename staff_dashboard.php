
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

$orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$customers = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'];
$menu = $conn->query("SELECT COUNT(*) AS total FROM menu")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Dashboard | Cafe Corner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f7f3ee
}
.navbar{
    background:#3e2723
}
.navbar-brand{
    color:white!important;
    font-weight:bold
}
.sidebar{
    background:white;
    min-height:calc(100vh - 65px);
    padding:25px 15px;
    box-shadow:2px 0 10px #0001
}
.sidebar h5{
    color:#b8860b;
    font-weight:bold
}
.sidebar a{
    display:block;
    text-decoration:none;
    color:#4e342e;
    padding:12px;
    margin-bottom:9px;
    border-radius:8px
}
.sidebar a:hover,.sidebar .active{
    background:#6d4c41;
    color:white
}
.main-content{
    padding:30px
}
.welcome-title{
    color:#4e342e;
    font-weight:bold
}
.stat-card,.quick-card{
    background:white;
    border:0;
    border-radius:15px;
    padding:23px;
    box-shadow:0 4px 14px #0001
}
.stat-card{
    height:100%;
    transition:.2s
}
.stat-card:hover{
    transform:translateY(-4px)
}
.stat-card h2{
    color:#3e2723;
    font-weight:bold
}
.quick-btn{
    display:block;
    background:#6d4c41;
    color:white;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    text-align:center
}
.quick-btn:hover{
    background:#3e2723;
    color:white
}
@media(max-width:767px){
.sidebar{
    min-height:auto
}
.main-content{
    padding:18px
}
}
</style>
</head>

<body>

<nav class="navbar navbar-dark p-3">
<div class="container-fluid">
<a class="navbar-brand" href="staff_dashboard.php">☕ Cafe Corner - Staff Panel</a>
<a href="logout.php" class="btn btn-warning">Logout</a>
</div>
</nav>

<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar">
<h5 class="mb-4">STAFF MENU</h5>
<a href="staff_dashboard.php" class="active">🏠 Dashboard</a>
<a href="orders.php">🛒 Manage Orders</a>
<a href="customers.php">👥 Customers</a>
<a href="menu.php">🍕 View Menu</a>
<a href="billing.php">🧾 Billing</a>
</div>

<div class="col-md-10 main-content">

<h2 class="welcome-title">Welcome to Staff Dashboard! ☕</h2>
<p class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>! Manage your daily cafe activities here.</p>

<div class="row g-4 mt-2">
<?php
$cards = [
    ['🛒','Total Orders',$orders],
    ['👥','Total Customers',$customers],
    ['🍕','Total Menu Items',$menu]
];

foreach($cards as $card):
?>
<div class="col-sm-6 col-xl-4">
<div class="stat-card">
<h3><?php echo $card[0]; ?></h3>
<h6><?php echo $card[1]; ?></h6>
<h2><?php echo $card[2]; ?></h2>
</div>
</div>
<?php endforeach; ?>
</div>

<div class="card quick-card mt-5">
<h4 class="welcome-title mb-4">Quick Actions</h4>
<div class="row g-3">
<?php
$links = [
    ['🛒 Manage Orders','orders.php'],
    ['👥 Manage Customers','customers.php'],
    ['🍕 View Menu','menu.php'],
    ['🧾 View Billing','billing.php']
];

foreach($links as $link):
?>
<div class="col-sm-6 col-lg-3">
<a href="<?php echo $link[1]; ?>" class="quick-btn"><?php echo $link[0]; ?></a>
</div>
<?php endforeach; ?>
</div>
</div>

<p class="text-center text-muted mt-5">© 2026 Cafe Corner | Staff Dashboard</p>

</div>
</div>
</div>

</body>
</html>
