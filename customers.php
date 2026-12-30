
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$msg = "";
$type = "success";

// Add customer
if (isset($_POST['add'])) {
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);

    if ($name != "" && preg_match('/^[0-9]{10}$/', $phone)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO customers(customer_name, phone) VALUES(?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $phone);
        $msg = mysqli_stmt_execute($stmt) ? "Customer added successfully!" : "Error adding customer.";
        if (str_starts_with($msg, "Error")) $type = "danger";
    } else {
        $msg = "Enter a valid name and 10-digit phone number.";
        $type = "danger";
    }
}

// Update customer
if (isset($_POST['update']) && $role == 'admin') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);

    if ($name != "" && preg_match('/^[0-9]{10}$/', $phone)) {
        $stmt = mysqli_prepare($conn, "UPDATE customers SET customer_name=?, phone=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $id);
        $msg = mysqli_stmt_execute($stmt) ? "Customer updated successfully!" : "Error updating customer.";
        if (str_starts_with($msg, "Error")) $type = "danger";
    } else {
        $msg = "Enter a valid name and 10-digit phone number.";
        $type = "danger";
    }
}

// Delete customer
if (isset($_GET['delete']) && $role == 'admin') {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM customers WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        $msg = "Customer deleted successfully!";
    } else {
        $msg = "Customer cannot be deleted because orders are linked.";
        $type = "danger";
    }
}

// Edit customer
$edit = null;
if (isset($_GET['edit']) && $role == 'admin') {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$result = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#f8f5f0;
            font-family:Arial
        }
        .navbar{
            background:#38251c
        }
        .navbar-brand,.title{
            color:#674632;
            font-weight:bold
        }
        .navbar-brand{
            color:#f5c16c!important;
            font-size:23px
        }
        .card{
            border:0;
            border-radius:15px;
            padding:25px
        }
        .count{
            background:#674632;
            color:white;
            border-radius:15px;
            padding:22px
        }
        .btn-coffee{
            background:#674632;
            color:white
        }
        .btn-coffee:hover{
            background:#38251c;
            color:white
        }
        .form-control{
            padding:11px
        }
        thead th{
            background:#38251c!important;
            color:white!important
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">☕ Cafe Corner</a>
        <div>
            <a href="<?php echo $role == 'admin' ? 'dashboard.php' : 'staff_dashboard.php'; ?>" class="btn btn-outline-light">Dashboard</a>
            <a href="logout.php" class="btn btn-warning">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="title">👥 Customer Management</h2>
    <p class="text-muted">Manage your cafe customers.</p>

    <?php if ($msg != "") { ?>
        <div class="alert alert-<?php echo $type; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php } ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="count shadow">
                <h5>Total Customers</h5>
                <h2><?php echo $total; ?></h2>
                <p class="mb-0">Registered customers</p>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <h4 class="title mb-4"><?php echo $edit ? "✏️ Edit Customer" : "➕ Add New Customer"; ?></h4>

        <form method="POST">
            <?php if ($edit) { ?>
                <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
            <?php } ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Enter customer name" required value="<?php echo htmlspecialchars($edit['customer_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit phone number" required value="<?php echo htmlspecialchars($edit['phone'] ?? ''); ?>">
                </div>
            </div>

            <?php if ($edit) { ?>
                <button name="update" class="btn btn-success">Update Customer</button>
                <a href="customers.php" class="btn btn-secondary">Cancel</a>
            <?php } else { ?>
                <button name="add" class="btn btn-coffee">Add Customer</button>
            <?php } ?>
        </form>
    </div>

    <div class="card shadow">
        <h4 class="title mb-4">📋 Customer List</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr><th>ID</th><th>Customer Name</th><th>Phone</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if ($total > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td>
                                <?php if ($role == 'admin') { ?>
                                    <a href="customers.php?edit=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                    <a href="customers.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">Delete</a>
                                <?php } else { ?>
                                    <span class="badge bg-info">View Only</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr><td colspan="4" class="text-center">No customers found.</td></tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center text-muted mt-4">© 2026 Cafe Corner | Customer Management</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
