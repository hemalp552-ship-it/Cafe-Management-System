
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
$type = "success";

// Add Category
if (isset($_POST['add'])) {
    $name = trim($_POST['category_name']);

    if ($name != "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO categories (category_name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $name);

        $msg = mysqli_stmt_execute($stmt) ? "Category added successfully!" : "Unable to add category.";
        $type = $msg == "Category added successfully!" ? "success" : "danger";
        mysqli_stmt_close($stmt);
    } else {
        $msg = "Enter category name.";
        $type = "warning";
    }
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    $msg = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0
        ? "Category deleted successfully!"
        : "Category is in use or cannot be deleted.";

    $type = $msg == "Category deleted successfully!" ? "success" : "danger";
    mysqli_stmt_close($stmt);
}

$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Category Management | Cafe Corner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f7f3ee;
    font-family:Arial
}
.navbar {
    background:#3e2723
}
.navbar-brand {
    color:white!important;
    font-weight:bold
}
.page-title {
    color:#4e342e;
    font-weight:bold
}
.main-card {
    border:0;
    border-radius:15px;
    box-shadow:0 4px 15px #0001
}
.category-count {
    background:white;
    border-left:5px solid #d4a017;
    border-radius:12px;
    padding:20px
}
.btn-coffee {
    background:#6d4c41;
    color:white
}
.btn-coffee:hover {
    background:#4e342e;
    color:white
}
.table thead th {
    background:#4e342e;
    color:white
    }
</style>
</head>

<body>

<nav class="navbar p-3">
<div class="container">
<a class="navbar-brand" href="dashboard.php">☕ Cafe Corner</a>
<a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
</div>
</nav>

<div class="container py-5">

<h2 class="page-title">Category Management</h2>
<p class="text-muted">Add and manage cafe food categories.</p>

<?php if ($msg) { ?>
<div class="alert alert-<?php echo $type; ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php } ?>

<div class="category-count shadow-sm mb-4">
<h6>Total Categories</h6>
<h2 class="page-title"><?php echo $total; ?></h2>
</div>

<div class="row g-4">

<div class="col-lg-4">
<div class="card main-card p-4">
<h4 class="page-title">＋ Add Category</h4>

<form method="POST">
<input type="text" name="category_name" class="form-control my-3" placeholder="Enter category name" required>
<button type="submit" name="add" class="btn btn-coffee w-100">Add Category</button>
</form>

</div>
</div>

<div class="col-lg-8">
<div class="card main-card p-4">
<h4 class="page-title mb-3">Category List</h4>

<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr><th>ID</th>
<th>Category Name</th>
<th>Action</th></tr>
</thead>
<tbody>

<?php if ($total > 0) {
while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['category_name']); ?></td>
<td>
<a href="categories.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this category?')">Delete</a>
</td>
</tr>
<?php }
} else { ?>
<tr><td colspan="3" class="text-center">No categories found.</td></tr>
<?php } ?>

</tbody>
</table>
</div>

</div>
</div>

</div>
</div>

</body>
</html>
