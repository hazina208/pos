<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

$search = $_GET['search'] ?? '';

if ($search != '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM categories
        WHERE name LIKE ?
        ORDER BY id DESC
    ");

    $stmt->execute(["%$search%"]);

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        ORDER BY id DESC
    ");
}

$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Categories</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}

.search-box{
    max-width:400px;
}

.card-title{
    font-weight:600;
}

.table td, .table th{
    vertical-align:middle;
}
</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<!-- Navbar -->
<?php require '../../dashboard/cashier_navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/cashier_sidebar.php'; ?>

<!-- Main Content -->
<div class="content-wrapper">

<section class="content pt-4">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<h3 class="card-title mb-2">
<i class="fas fa-list"></i> Categories Management
</h3>

<a href="create.php" class="btn btn-light btn-sm">
<i class="fas fa-plus"></i> Add Category
</a>

</div>

</div>

<div class="card-body">

<!-- SEARCH -->
<form method="GET" class="mb-4">

<div class="input-group search-box">

<input type="text"
name="search"
class="form-control"
placeholder="Search category..."
value="<?= htmlspecialchars($search) ?>">

<div class="input-group-append">
<button class="btn btn-primary">
<i class="fas fa-search"></i>
</button>
</div>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="bg-light">
<tr>
<th>ID</th>
<th>Name</th>
<th width="200">Action</th>
</tr>
</thead>

<tbody>

<?php if(count($categories) > 0): ?>

<?php foreach($categories as $cat): ?>

<tr>

<td><?= $cat['id'] ?></td>

<td><?= $cat['name'] ?></td>

<td>

<a href="edit.php?id=<?= $cat['id'] ?>"
class="btn btn-info btn-sm">
<i class="fas fa-edit"></i> Edit
</a>

<a href="delete.php?id=<?= $cat['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this category?')">
<i class="fas fa-trash"></i> Delete
</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="3" class="text-center text-muted">
No category found
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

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