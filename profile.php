
<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

$id = (int)$_SESSION['customer_id'];
$msg = "";

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $phone) {
        $check = mysqli_prepare($conn,
            "SELECT id FROM customer_users WHERE email=? AND id!=?");
        mysqli_stmt_bind_param($check, "si", $email, $id);
        mysqli_stmt_execute($check);

        if (mysqli_num_rows(mysqli_stmt_get_result($check)) > 0) {
            $msg = "Email already exists!";
        } else {
            $stmt = mysqli_prepare($conn,
                "UPDATE customer_users SET name=?,email=?,phone=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $phone, $id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['customer_name'] = $name;
                $msg = "Profile updated successfully!";
            } else {
                $msg = "Update failed!";
            }
        }
    } else {
        $msg = "Please enter valid details!";
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM customer_users WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>My Profile - Cafe Corner</title>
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
    border-radius:15px
}
.btn-cafe{
    background:#432c20;
    color:white
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark p-3">
<a href="customer_dashboard.php" class="navbar-brand">☕ Cafe Corner</a>
<a href="customer_dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
</nav>

<div class="container py-5">
<div class="card shadow p-4 mx-auto" style="max-width:500px">
<h2 class="text-center mb-4">👤 My Profile</h2>

<?php if($msg): ?>
<div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="POST">
<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($user['name']) ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($user['email']) ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Phone</label>
<input type="tel" name="phone" class="form-control"
value="<?= htmlspecialchars($user['phone']) ?>" required>
</div>

<button type="submit" name="update" class="btn btn-cafe w-100">
Update Profile
</button>
</form>
</div>
</div>
</body>
</html>
