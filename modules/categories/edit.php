<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* CHECK ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/* FETCH CATEGORY */
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    header("Location: index.php");
    exit;
}

$message = "";
$error = "";

/* UPDATE CATEGORY */
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);

    if ($name == '') {
        $error = "Category name is required.";
    } else {

        /* OPTIONAL: prevent duplicate names except current row */
        $check = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $check->execute([$name, $id]);

        if ($check->fetch()) {
            $error = "Category name already exists.";
        } else {

            $update = $pdo->prepare("
                UPDATE categories
                SET name = ?
                WHERE id = ?
            ");

            $update->execute([$name, $id]);

            $message = "Category updated successfully.";

            /* refresh data shown on form */
            $category['name'] = $name;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Category</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}
.card-title{
    font-weight:600;
}
</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<!-- Navbar -->
<?php require '../../dashboard/navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/sidebar.php'; ?>

<!-- Main Content -->
<div class="content-wrapper">

<section class="content pt-4">
<div class="container-fluid">

<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-info">
<h3 class="card-title">
<i class="fas fa-edit"></i> Edit Category
</h3>
</div>

<div class="card-body">

<?php if($message): ?>
<div class="alert alert-success">
<?= $message ?>
</div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger">
<?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Category Name</label>
<input type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($category['name']) ?>"
required>
</div>

<hr>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i> Back
</a>

<button type="submit" name="update" class="btn btn-info">
<i class="fas fa-save"></i> Update Category
</button>

</div>

</form>

</div>

</div>

</div>
</div>

</div>
</section>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>