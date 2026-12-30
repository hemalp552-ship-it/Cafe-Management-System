

<?php
session_start();
include "config/database.php";

$msg = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (!$name || !$email || !$phone || strlen($password) < 8) {
        $msg = "Please enter all details. Password must be at least 8 characters.";
    } else {
        $check = mysqli_prepare($conn,
            "SELECT id FROM customer_users WHERE email=?");

        if (!$check) {
            $msg = "Database error: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($check, "s", $email);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                $msg = "Email already registered!";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO customer_users (name,email,password,phone) VALUES (?,?,?,?)");

                if (!$stmt) {
                    $msg = "Insert error: " . mysqli_error($conn);
                } else {
                    mysqli_stmt_bind_param($stmt, "ssss",
                        $name, $email, $hash, $phone);

                    if (mysqli_stmt_execute($stmt)) {
                        header("Location: customer_login.php?registered=1");
                        exit();
                    } else {
                        $msg = "Insert failed: " . mysqli_stmt_error($stmt);
                    }
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Register - Cafe Corner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/login.css" rel="stylesheet">
</head>
<body>

<div class="login-card">
    <h2>☕ Cafe Corner</h2>
    <p class="subtitle">Create Your Account</p>

   <?php if (!empty($msg)) { ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($msg); ?>
    </div>
<?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="register" class="login-btn">Register</button>
    </form>

    <a href="customer_login.php" class="login-link">Already registered? Login</a>
    <a href="index.php" class="login-link">Back to Home</a>
</div>

</body>
</html>
