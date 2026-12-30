
<?php
session_start();
include "config/database.php";
$menu_items = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Cafe Corner - Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#fffaf3;
    font-family:Arial
}
.navbar,footer{
    background:#38251c
}
.navbar-brand{
    color:#f5c16c!important;
    font-size:23px;
    font-weight:bold
}
.nav-link{
    color:white!important
}
.nav-link:hover{
    color:#f5c16c!important
}
.hero{
    background:linear-gradient(#0009,#000a),url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1600') center/cover;
    min-height:550px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white
}
.hero h1{
    font-size:55px;
    font-weight:bold
}
.main-btn{
    background:#f5c16c;
    color:#38251c;
    font-weight:bold;
    border:0;
    padding:12px 28px
}
.main-btn:hover{
    background:#e6a83e;
    color:#38251c
}
.title{
    color:#513626;
    font-weight:bold
}
.about,.contact{
    background:white;
    border-radius:15px;
    padding:35px
}
.food-card{
    border:0;
    border-radius:15px;
    overflow:hidden;
    transition:.3s
}
.food-card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px #0003
}
.food-card img{
    height:230px;
    width:100%;
    object-fit:cover
}
.offer{
    background:#674632;
    color:white;
    border-radius:15px;
    padding:40px;
    text-align:center
}
.contact{
    background:#f3e5d5
}
footer{
    color:white
}
@media(max-width:768px){
    .hero h1{
        font-size:36px
        }
        }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand" href="index.php">☕ Cafe Corner</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto align-items-lg-center">
<?php foreach(['Home'=>'index.php','About'=>'#about','Our Menu'=>'#menu','Offers'=>'#offers','Contact'=>'#contact'] as $name=>$link){ ?>
<li class="nav-item"><a class="nav-link" href="<?= $link ?>"><?= $name ?></a></li>
<?php } ?>

<li class="nav-item ms-lg-2 mt-2 mt-lg-0">
<a href="customer_login.php" class="btn btn-warning btn-sm w-100">Customer Login</a>
</li>

<li class="nav-item ms-lg-2 mt-2 mt-lg-0">
<a href="register.php" class="btn btn-outline-light btn-sm w-100">Register</a>
</li>

<li class="nav-item ms-lg-2 mt-2 mt-lg-0">
<a href="login.php" class="btn main-btn btn-sm w-100">Admin / Staff Login</a>
</li>
</ul>
</div>
</div>
</nav>

<!-- Hero -->
<section class="hero">
<div class="container">
<h1>Welcome to Cafe Corner</h1>
<p class="fs-5 mt-3">Fresh Coffee, Delicious Food, Happy Moments!</p>
<a href="#menu" class="btn main-btn btn-lg mt-3">Explore Our Menu</a>
</div>
</section>

<!-- About -->
<section class="container py-5" id="about">
<div class="about shadow-sm text-center">
<h2 class="title">About Our Cafe</h2>
<p class="text-muted mt-4 mb-0">Welcome to Cafe Corner! We are a friendly cafe where you can enjoy delicious food, fresh coffee and wonderful moments with your loved ones. Our aim is to provide tasty food, quality service and a comfortable atmosphere for everyone.</p>
</div>
</section>

<!-- Menu -->
<section class="container py-4" id="menu">
<h2 class="title text-center">Our Popular Menu</h2>
<p class="text-center text-muted mb-5">Enjoy our delicious and freshly prepared food.</p>
<div class="row">
<?php if($menu_items && mysqli_num_rows($menu_items)>0){
while($item=mysqli_fetch_assoc($menu_items)){ ?>
<div class="col-md-4 mb-4">
<div class="card food-card shadow-sm h-100">
<?php if(!empty($item['image'])){ ?>
<img src="images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
<?php }else{ ?>
<div class="bg-light text-center p-5">No Image Available</div>
<?php } ?>
<div class="card-body text-center">
<h5 class="fw-bold"><?= htmlspecialchars($item['item_name']) ?></h5>
<p class="text-muted"><?= htmlspecialchars($item['description']) ?></p>
<h5 class="text-success fw-bold">₹<?= number_format((float)$item['price'],2) ?></h5>
</div>
</div>
</div>
<?php }}else{ ?>
<div class="col-12 text-center">Menu items will be available soon!</div>
<?php } ?>
</div>
</section>

<!-- Offers -->
<section class="container py-4" id="offers">
<div class="offer shadow">
<h2 class="fw-bold">🎉 Special Cafe Offers</h2>
<p class="mt-3">Visit Cafe Corner and enjoy delicious food with your friends and family!</p>
<a href="#menu" class="btn main-btn mt-3">View Our Menu</a>
</div>
</section>

<!-- Contact -->
<section class="container py-5" id="contact">
<div class="contact text-center shadow-sm">
<h2 class="title">Contact Us</h2>
<p class="mt-3">☕ Cafe Corner</p>
<p>We are happy to serve you!</p>
<p class="text-muted mb-0">For enquiries, please visit our cafe.</p>
</div>
</section>

<footer class="text-center p-4 mt-4">
<h5>☕ Cafe Corner</h5>
<p>Fresh Coffee, Delicious Food, Happy Moments!</p>
<p class="mb-0">© 2026 Cafe Corner. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
