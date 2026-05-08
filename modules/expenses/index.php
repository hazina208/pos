
<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* =========================
   SEARCH + FETCH expenses
========================= */
$search = $_GET['search'] ?? '';

if ($search != '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM expenses
        WHERE title LIKE ?
        ORDER BY id DESC
    ");

    $stmt->execute(["%$search%"]);

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM expenses
        ORDER BY id DESC
    ");
}

$expenses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Expenses</title>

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
<?php require '../../dashboard/navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/sidebar.php'; ?>

<!-- Main Content -->
<div class="content-wrapper">

<section class="content pt-4">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<h3 class="card-title mb-2">
<i class="fas fa-list"></i> Expenses Management
</h3>

<a href="create.php" class="btn btn-light btn-sm">
<i class="fas fa-plus"></i> Add Expense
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
placeholder="Search Expense..."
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
<th>Title</th>
<th>Amount</th>
<th>Notes</th>
<th width="200">Action</th>
</tr>
</thead>

<tbody>

<?php if(count($expenses) > 0): ?>

<?php foreach($expenses as $exp): ?>

<tr>

<td><?= $exp['id'] ?></td>

<td><?= $exp['title'] ?></td>
<td><?= $exp['amount'] ?></td>
<td><?= $exp['notes'] ?></td>


<td>

<a href="edit.php?id=<?= $exp['id'] ?>"
class="btn btn-info btn-sm">
<i class="fas fa-edit"></i> Edit
</a>

<a href="delete.php?id=<?= $exp['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this expense?')">
<i class="fas fa-trash"></i> Delete
</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="3" class="text-center text-muted">
No expense found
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