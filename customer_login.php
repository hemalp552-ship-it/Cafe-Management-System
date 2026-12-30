
<?php
session_start();
include "config/database.php";

$msg = "";



if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM customer_users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['name'];

        header("Location: customer_dashboard.php");
        exit();
    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   
    <title>Customer Login - Cafe Corner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/login.css" rel="stylesheet">
</head>
<body>

<div class="login-card">
    <h2>☕ Cafe Corner</h2>
    <p class="subtitle">Customer Login</p>

    <?php if (isset($_GET['registered'])) { ?>
        <div class="alert alert-success">Registration successful! Please login.</div>
    <?php } ?>

    <?php if (!empty($msg)) { ?>
    <div class="alert alert-info">
        <?php echo htmlspecialchars($msg); ?>
    </div>
<?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

       <button type="submit" name="login" class="login-btn">Login</button>
    </form>

    <a href="register.php" class="login-link">New Customer? Register</a>
    <a href="index.php" class="login-link">Back to Home</a>
</div>

</body>
</html>
