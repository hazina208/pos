<?php
require '../../includes/auth_check.php';
require '../../config/db.php';


$msg = "";


if(isset($_POST['save'])){
    $name = $_POST['name'];

    $stmt = $pdo->prepare("INSERT INTO categories(name) VALUES(?)");
    $stmt->execute([$name]);

    $msg = "Category created successfully!";
}

?>


<!DOCTYPE html>
<html>
<head>
<title>Create Category</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<!-- Navbar -->
<?php require '../../dashboard/navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/sidebar.php'; ?>

<div class="content-wrapper" style="margin-left:0px; min-height:100vh;">

<section class="content pt-4">
<div class="container">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card card-primary shadow">

<div class="card-header">
<h3 class="card-title">
<i class="fas fa-plus-circle"></i> Create Category
</h3>
</div>

<div class="card-body">

<?php if($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Category Name</label>
<input type="text" name="name" placeholder="Category Name" required>
</div>


<button class="btn btn-primary btn-block" name="save">
<i class="fas fa-save"></i> Save Category
</button>

<a href="index.php" class="btn btn-secondary btn-block mt-2">
<i class="fas fa-arrow-left"></i> Back
</a>

</form>

</div>
</div>

</div>
</div>

</div>
</section>

</div>
</div>

</body>
</html>