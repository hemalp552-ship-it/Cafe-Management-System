
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Total sales
$sales = mysqli_query($conn,
    "SELECT SUM(total_amount) AS total FROM orders");
$totalSales = mysqli_fetch_assoc($sales)['total'] ?? 0;

// Total orders
$orders = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM orders");
$totalOrders = mysqli_fetch_assoc($orders)['total'];

// Total customers
$customers = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM customers");
$totalCustomers = mysqli_fetch_assoc($customers)['total'];

// Daily sales
$daily = mysqli_query($conn,
    "SELECT DATE(order_date) AS date,
            SUM(total_amount) AS amount,
            COUNT(*) AS orders
     FROM orders
     GROUP BY DATE(order_date)
     ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cafe Sales Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f5f0;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #38251c;
        }

        .navbar-brand {
            color: #f5c16c !important;
            font-weight: bold;
        }

        .page-title {
            color: #513626;
            font-weight: bold;
        }

        .report-card {
            border: none;
            border-radius: 15px;
            padding: 25px;
            transition: 0.3s;
        }

        .report-card:hover {
            transform: translateY(-5px);
        }

        .sales-card {
            background: #f4c46b;
            color: #38251c;
        }

        .orders-card {
            background: #674632;
            color: white;
        }

        .customers-card {
            background: #98765b;
            color: white;
        }

        .report-table {
            background: white;
            border-radius: 15px;
            padding: 25px;
        }

        .table thead {
            background: #38251c;
            color: white;
        }

        .table thead th {
            background: #38251c;
            color: white;
        }

        .section-title {
            color: #513626;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            ☕ Cafe Corner
        </a>

        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-outline-light me-2">
                Dashboard
            </a>

            <a href="logout.php" class="btn btn-warning">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <h2 class="page-title mb-2">📊 Sales Reports</h2>
    <p class="text-muted mb-4">
        Check your cafe sales, orders and customer details.
    </p>

    <!-- Summary Cards -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card report-card sales-card shadow">
                <h5>💰 Total Sales</h5>
                <h2 class="fw-bold">
                    ₹<?php echo number_format((float)$totalSales, 2); ?>
                </h2>
                <p class="mb-0">Overall cafe revenue</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card report-card orders-card shadow">
                <h5>🛒 Total Orders</h5>
                <h2 class="fw-bold">
                    <?php echo $totalOrders; ?>
                </h2>
                <p class="mb-0">Orders received</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card report-card customers-card shadow">
                <h5>👥 Total Customers</h5>
                <h2 class="fw-bold">
                    <?php echo $totalCustomers; ?>
                </h2>
                <p class="mb-0">Registered customers</p>
            </div>
        </div>

    </div>

    <!-- Daily Sales Table -->
    <div class="report-table shadow mt-5">

        <h4 class="section-title mb-4">
            📅 Daily Sales Report
        </h4>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($daily && mysqli_num_rows($daily) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($daily)) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['date']); ?>
                            </td>

                            <td>
                                <?php echo $row['orders']; ?>
                            </td>

                            <td class="fw-bold text-success">
                                ₹<?php echo number_format((float)$row['amount'], 2); ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No sales records available.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

    <p class="text-center text-muted mt-4">
        © 2026 Cafe Corner | Sales Management System
    </p>

</div>

</body>
</html>
