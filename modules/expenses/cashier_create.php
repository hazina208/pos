<?php
require '../../includes/auth_check.php';
require '../../config/db.php';


$msg = "";


if(isset($_POST['save'])){

    $title  = $_POST['title'];
    $amount = $_POST['amount'];
    $notes  = $_POST['notes'];

    $stmt = $pdo->prepare("
        INSERT INTO expenses(title,amount,notes)
        VALUES(?,?,?)
    ");

    $stmt->execute([$title,$amount,$notes]);

    $msg = "Expense added successfully.";
}

?>


<!DOCTYPE html>
<html>
<head>
<title>Create Expense</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<!-- Navbar -->
<?php require '../../dashboard/cashier_navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/cashier_sidebar.php'; ?>

<div class="content-wrapper" style="margin-left:0px; min-height:100vh;">

<section class="content pt-4">
<div class="container">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card card-primary shadow">

<div class="card-header">
<h3 class="card-title">
<i class="fas fa-plus-circle"></i> Create Expense
</h3>
</div>

<div class="card-body">

<?php if($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Expense Name</label>
<input type="text" name="title" placeholder="Expense Name" required>
</div>

<div class="form-group">
<label>Amount</label>
<input type="number" step="0.01" name="amount" class="form-control" required>
</div>

<div class="form-group">
<label>Notes</label>
<textarea name="notes" class="form-control"></textarea>
</div>


<button class="btn btn-primary btn-block" name="save">
<i class="fas fa-save"></i> Save Expense
</button>

<a href="cashier_index.php" class="btn btn-secondary btn-block mt-2">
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