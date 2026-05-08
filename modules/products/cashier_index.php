<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* SEARCH */
$search = $_GET['search'] ?? '';

if ($search != '') {

    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.name LIKE ?
        ORDER BY p.id DESC
    ");

    $stmt->execute(["%$search%"]);

} else {

    $stmt = $pdo->query("
        SELECT p.*, c.name AS category
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        ORDER BY p.id DESC
    ");
}

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Products</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}

.table td, .table th{
    vertical-align:middle;
}

.product-img{
    width:55px;
    height:55px;
    object-fit:cover;
    border-radius:10px;
}

.search-box{
    max-width:400px;
}

.card-title{
    font-weight:600;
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
<i class="fas fa-box-open"></i> Products Management
</h3>

<a href="create.php" class="btn btn-light btn-sm">
<i class="fas fa-plus"></i> Create Product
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
placeholder="Search product..."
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
<th width="60">#</th>
<th width="100">Image</th>
<th>Name</th>
<th>Category</th>
<th width="120">Price</th>
<th width="100">Stock</th>
<th width="130">Status</th>
<th width="180">Action</th>
</tr>

</thead>

<tbody>

<?php if(count($products) > 0): ?>

<?php foreach($products as $p): ?>

<tr>

<td><?= $p['id'] ?></td>

<td>

<?php if(!empty($p['image'])): ?>

<img src="../../assets/images/<?= $p['image'] ?>" class="product-img">

<?php else: ?>

<span class="text-muted">No Image</span>

<?php endif; ?>

</td>

<td><?= $p['name'] ?></td>

<td><?= $p['category'] ?? 'N/A' ?></td>

<td>Ksh <?= number_format($p['price'],2) ?></td>

<td><?= $p['stock_qty'] ?></td>

<td>

<?php if($p['stock_qty'] < 5): ?>

<span class="badge badge-danger">
Low Stock
</span>

<?php else: ?>

<span class="badge badge-success">
Available
</span>

<?php endif; ?>

</td>

<td>

<a href="edit.php?id=<?= $p['id'] ?>"
class="btn btn-info btn-sm">
<i class="fas fa-edit"></i> Edit
</a>

<a href="delete.php?id=<?= $p['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this Product?')">
<i class="fas fa-trash"></i> Delete
</a>

</td>

</tr>


<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="7" class="text-center text-muted">
No products found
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