
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
$type = "success";

if (isset($_POST['add_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $plain = $_POST['password'];

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($plain) < 8) {
        $msg = "Enter valid details. Password must be at least 8 characters.";
        $type = "danger";
    } else {
        $password = password_hash($plain, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'staff')");
        $stmt->bind_param("sss", $name, $email, $password);

        if ($stmt->execute()) $msg = "Staff added successfully!";
        else {
            $msg = "Email already exists or staff could not be added.";
            $type = "danger";
        }
    }
}

if (isset($_POST['delete_staff'])) {
    $id = (int)$_POST['staff_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='staff'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $msg = "Staff deleted successfully!";
    } else {
        $msg = "Staff could not be deleted.";
        $type = "danger";
    }
}

$result = $conn->query("SELECT id,name,email FROM users WHERE role='staff' ORDER BY id DESC");
$total = $result->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f8f5f0
}
.navbar{
    background:#38251c
}
.navbar-brand{
    color:#f5c16c!important;
    font-weight:bold
}
h2,h4{
    color:#513626;
    font-weight:bold
}
.card,.staff-count{
    border:0;
    border-radius:15px;
    padding:25px
}
.staff-count{
    background:#674632;
    color:white
}
.btn-coffee{
    background:#674632;
    color:white
}
.btn-coffee:hover{
    background:#38251c;
    color:white
}
.table thead th{
    background:#38251c;
    color:white
}
</style>
</head>

<body>

<nav class="navbar navbar-dark p-3">
<div class="container">
<a class="navbar-brand" href="dashboard.php">☕ Cafe Corner</a>
<div>
<a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
<a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container py-5">
<h2>👥 Staff Management</h2>
<p class="text-muted">Manage your cafe staff members.</p>

<?php if($msg): ?>
<div class="alert alert-<?php echo $type; ?> alert-dismissible fade show">
<?php echo htmlspecialchars($msg); ?>
<button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row mb-4">
<div class="col-md-4">
<div class="staff-count shadow">
<h5>Total Staff Members</h5>
<h2 class="text-white"><?php echo $total; ?></h2>
</div>
</div>
</div>

<div class="card shadow mb-4">
<h4 class="mb-4">➕ Add New Staff</h4>
<form method="POST" class="row g-3">
<div class="col-md-4">
<label class="form-label">Staff Name</label>
<input type="text" name="name" class="form-control" required>
</div>
<div class="col-md-4">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>
<div class="col-md-4">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" minlength="8" required>
</div>
<div class="col-12">
<button name="add_staff" class="btn btn-coffee">Add Staff</button>
</div>
</form>
</div>

<div class="card shadow">
<h4 class="mb-4">📋 Staff List</h4>
<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
</thead>
<tbody>
<?php if($total>0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td>
<form method="POST" onsubmit="return confirm('Delete this staff member?')">
<input type="hidden" name="staff_id" value="<?php echo $row['id']; ?>">
<button name="delete_staff" class="btn btn-danger btn-sm">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="4" class="text-center">No staff members found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<p class="text-center text-muted mt-4">© 2026 Cafe Corner | Staff Management</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
