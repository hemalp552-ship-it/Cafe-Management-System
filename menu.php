<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','staff'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$msg = "";
$edit = null;

function uploadFoodImage() {
    if (empty($_FILES['image']['name'])) return "";

    $file = $_FILES['image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] != 0 || !in_array($ext, ['jpg','jpeg','png']) ||
        $file['size'] > 2 * 1024 * 1024 || !getimagesize($file['tmp_name'])) {
        return false;
    }

    if (!is_dir('images/food')) mkdir('images/food', 0777, true);

    $name = uniqid('food_') . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], 'images/food/'.$name) ? 'food/'.$name : false;
}

// Add food
if ($role == 'admin' && isset($_POST['add'])) {
    $name = trim($_POST['item_name']);
    $cat = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $img = uploadFoodImage();

    if ($name == "" || $cat <= 0 || $price <= 0 || $img === false || $img == "") {
        $msg = "Enter valid details and upload a JPG or PNG image (max 2MB).";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO menu (item_name,category_id,price,description,image) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sidss", $name, $cat, $price, $desc, $img);

        if (mysqli_stmt_execute($stmt)) $msg = "Food added successfully!";
        else {
            unlink('images/'.$img);
            $msg = "Unable to add food.";
        }
    }
}

// Update food
if ($role == 'admin' && isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['item_name']);
    $cat = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $newImg = uploadFoodImage();

    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM menu WHERE id=$id"));

    if (!$old || $name == "" || $cat <= 0 || $price <= 0 || $newImg === false) {
        $msg = "Please enter valid details.";
    } else {
        $img = $newImg ?: $old['image'];
        $stmt = mysqli_prepare($conn, "UPDATE menu SET item_name=?,category_id=?,price=?,description=?,image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sidssi", $name, $cat, $price, $desc, $img, $id);

        if (mysqli_stmt_execute($stmt)) $msg = "Food updated successfully!";
        else $msg = "Unable to update food.";
    }
}

// Delete food
if ($role == 'admin' && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM menu WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $msg = mysqli_stmt_execute($stmt) ? "Food deleted successfully!" : "Cannot delete food linked to an order.";
}

// Edit food
if ($role == 'admin' && isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM menu WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
$items = mysqli_query($conn, "SELECT menu.*,categories.category_name FROM menu LEFT JOIN categories ON menu.category_id=categories.id ORDER BY menu.id DESC");
$total = mysqli_num_rows($items);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<title>Menu Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f8f1e8;
    color:#432818
}
.navbar,.food-title{
    background:#432818;
    color:white
}
.card{
    border:0;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 3px 12px #0001
}
.food-img {
    width: 100%;
    height: 140px;
    object-fit: contain;
    padding: 8px;
    background: white;
}
.btn-coffee{
    background:#7f4f24;
    color:white
}
.btn-coffee:hover{
    background:#432818;
    color:white
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark px-3">
<a class="navbar-brand" href="#">☕ Cafe Corner</a>
<div>
<a class="btn btn-light btn-sm" href="<?php echo $role=='admin'?'dashboard.php':'staff_dashboard.php'; ?>">Dashboard</a>
<?php if($role=='admin'): ?>
<a class="btn btn-warning btn-sm" href="categories.php">Categories</a>
<?php endif; ?>
<a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
</div>
</nav>

<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
<h3>🍽️ Menu Management</h3>
<span class="badge bg-dark fs-6">Total Items: <?php echo $total; ?></span>
</div>

<?php if($msg): ?>
<div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<?php if($role=='admin'): ?>
<div class="card p-3 mb-4">
<h5><?php echo $edit?'Edit Food':'Add New Food'; ?></h5>
<form method="POST" enctype="multipart/form-data" class="row g-3">
<input type="hidden" name="id" value="<?php echo $edit['id']??''; ?>">

<div class="col-md-6">
<label class="form-label">Food Name</label>
<input class="form-control" name="item_name" required value="<?php echo htmlspecialchars($edit['item_name']??''); ?>">
</div>

<div class="col-md-6">
<label class="form-label">Category</label>
<select name="category_id" class="form-select" required>
<option value="">Select Category</option>
<?php while($c=mysqli_fetch_assoc($categories)): ?>
<option value="<?php echo $c['id']; ?>" <?php echo (($edit['category_id']??'')==$c['id'])?'selected':''; ?>>
<?php echo htmlspecialchars($c['category_name']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Price</label>
<input type="number" step="0.01" min="0.01" name="price" class="form-control" required value="<?php echo $edit['price']??''; ?>">
</div>

<div class="col-md-6">
<label class="form-label">Food Image (JPG/PNG, max 2MB)</label>
<input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png" <?php echo $edit?'':'required'; ?>>
<?php if($edit && $edit['image']): ?>
<img src="images/<?php echo htmlspecialchars($edit['image']); ?>" width="80" class="mt-2">
<?php endif; ?>
</div>

<div class="col-12">
<label class="form-label">Description</label>
<textarea name="description" class="form-control"><?php echo htmlspecialchars($edit['description']??''); ?></textarea>
</div>

<div class="col-12">
<button class="btn btn-coffee" name="<?php echo $edit?'update':'add'; ?>">
<?php echo $edit?'Update Food':'Add Food'; ?>
</button>
<?php if($edit): ?>
<a href="menu.php" class="btn btn-secondary">Cancel</a>
<?php endif; ?>
</div>
</form>
</div>
<?php endif; ?>

<div class="row g-4">
<?php if($total==0): ?>
<p>No food items available.</p>
<?php endif; ?>

<?php while($row=mysqli_fetch_assoc($items)): ?>
<div class="col-md-4">
<div class="card h-100">
<?php if($row['image']): ?>
<img src="images/<?php echo htmlspecialchars($row['image']); ?>"
     class="food-img"
     alt="Food">
<?php endif; ?>
<div class="card-body">
<h5><?php echo htmlspecialchars($row['item_name']); ?></h5>
<p class="text-muted"><?php echo htmlspecialchars($row['category_name']??''); ?></p>
<p><?php echo htmlspecialchars($row['description']); ?></p>
<h5 class="text-success">₹<?php echo number_format($row['price'],2); ?></h5>

<?php if($role=='admin'): ?>
<a href="menu.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="menu.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this food item?')">Delete</a>
<?php endif; ?>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
</body>
</html>