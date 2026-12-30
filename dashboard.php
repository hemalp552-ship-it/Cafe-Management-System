
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$counts = [];
$tables = ['menu', 'categories', 'customers', 'orders'];

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
    $counts[$table] = mysqli_fetch_assoc($result)['total'];
}

$sales = mysqli_query($conn, "SELECT COALESCE(SUM(total_amount),0) AS total FROM orders");
$total_sales = mysqli_fetch_assoc($sales)['total'];

$cards = [
    ['🍕', 'Total Menu Items', $counts['menu']],
    ['📂', 'Total Categories', $counts['categories']],
    ['👥', 'Total Customers', $counts['customers']],
    ['🛒', 'Total Orders', $counts['orders']],
    ['💰', 'Total Sales', '₹'.number_format((float)$total_sales, 2)]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard | Cafe Corner</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#f7f3ee;
            font-family:Arial
        }
        .navbar{
            background:#3e2723
        }
        .navbar-brand{
            font-size:22px;
            font-weight:bold;
            color:white
        }
        .sidebar{
            background:white;
            min-height:calc(100vh - 60px);
            padding:25px 15px;
            box-shadow:2px 0 10px #ddd
        }
        .sidebar h5,.title{
            color:#6d4c41;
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
        .main{
            padding:30px
        }
        .card-box{
            background:white;
            border:0;
            border-radius:15px;
            padding:22px;
            height:100%;
            box-shadow:0 4px 14px #ddd;
            transition:.2s
        }
        .card-box:hover{
            transform:translateY(-4px)
        }
        .card-box h2{
            color:#3e2723;
            font-weight:bold
        }
        .welcome{
            background:#4e342e;
            color:white;
            padding:28px;
            border-radius:15px
        }
        @media(max-width:767px){
            .sidebar{
            min-height:auto
        }
        .main{
            padding:18px
        }
    }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">☕ Cafe Corner</a>
        <a href="logout.php" class="btn btn-warning">Logout</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h5 class="mb-4">ADMIN MENU</h5>
            <?php
            $links = [
                'dashboard.php'=>'🏠 Dashboard',
                'menu.php'=>'🍕 Menu Management',
                'categories.php'=>'📂 Categories',
                'customers.php'=>'👥 Customers',
                'orders.php'=>'🛒 Orders',
                'billing.php'=>'🧾 Billing',
                'reports.php'=>'📊 Reports',
                'staff.php'=>'👨‍🍳 Staff Management'
            ];
            foreach ($links as $url=>$label) {
                echo "<a href='$url' class='".($url=='dashboard.php'?'active':'')."'>$label</a>";
            }
            ?>
        </div>

        <div class="col-md-10 main">
            <h2 class="title">Welcome to Cafe Dashboard! ☕</h2>
            <p class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>! Here's your cafe overview.</p>

            <div class="row g-4 mt-2">
                <?php foreach ($cards as $card) { ?>
                    <div class="col-sm-6 col-xl-4">
                        <div class="card-box">
                            <h3><?php echo $card[0]; ?></h3>
                            <h6 class="text-muted"><?php echo $card[1]; ?></h6>
                            <h2><?php echo $card[2]; ?></h2>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="welcome mt-5 shadow-sm">
                <h4>Welcome to Cafe Management System ☕</h4>
                <p class="mb-0">Manage your menu, categories, customers, orders, billing, reports and staff from one place.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
