<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* DATE FILTER */
$from = $_GET['from'] ?? date('Y-m-d');
$to   = $_GET['to'] ?? date('Y-m-d');

/* REVENUE */
$stmt = $pdo->prepare("
SELECT SUM(total_amount) total
FROM orders
WHERE status='paid'
AND DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$from,$to]);
$revenue = $stmt->fetch()['total'] ?? 0;

/* EXPENSES */
$stmt = $pdo->prepare("
SELECT SUM(amount) total
FROM expenses
WHERE DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$from,$to]);
$expenses = $stmt->fetch()['total'] ?? 0;

/* PROFIT */
$profit = $revenue - $expenses;

/* ORDERS */
$stmt = $pdo->prepare("
SELECT order_number,total_amount,payment_method,order_type,created_at
FROM orders
WHERE status='paid'
AND DATE(created_at) BETWEEN ? AND ?
ORDER BY id DESC
");
$stmt->execute([$from,$to]);
$orders = $stmt->fetchAll();

/* EXPENSES */
$stmt = $pdo->prepare("
SELECT title,amount,notes,created_at
FROM expenses
WHERE DATE(created_at) BETWEEN ? AND ?
ORDER BY id DESC
");
$stmt->execute([$from,$to]);
$expenseRows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}

.print-header{
    display:none;
    text-align:center;
    margin-bottom:20px;
}

.print-header h2{
    margin:0;
    font-weight:700;
}

.print-header p{
    margin:0;
    font-size:14px;
}

/* PRINT STYLE */
@media print{

    .no-print,
    .main-sidebar,
    .main-header,
    .btn,
    form{
        display:none !important;
    }

    .content-wrapper{
        margin:0 !important;
    }

    body{
        background:#fff;
        -webkit-print-color-adjust: exact;
    }

    .print-header{
        display:block !important;
    }
}

</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<?php require '../../dashboard/navbar.php'; ?>
<?php require '../../dashboard/sidebar.php'; ?>

<div class="content-wrapper">

<section class="content pt-4">
<div class="container-fluid">

<!-- PRINT HEADER -->
<div class="print-header">
    <h2>Restaurant Management System Report</h2>
    <p id="printDate"></p>
</div>

<!-- TOP -->
<div class="d-flex justify-content-between align-items-center mb-3 no-print">

<h3><i class="fas fa-chart-line text-primary"></i> Reports & Analysis</h3>

<button onclick="window.print()" class="btn btn-dark">
<i class="fas fa-print"></i> Print Report
</button>


<a href="export_pdf.php?from=<?= $from ?>&to=<?= $to ?>"
   class="btn btn-danger no-print">
   <i class="fas fa-file-pdf"></i> Export PDF
</a>

</div>

<!-- FILTER -->
<div class="card no-print">
<div class="card-header bg-primary">
<h5 class="mb-0">Filter By Date</h5>
</div>

<div class="card-body">

<form method="GET">
<div class="row">

<div class="col-md-4">
<label>From</label>
<input type="date" name="from" class="form-control" value="<?= $from ?>">
</div>

<div class="col-md-4">
<label>To</label>
<input type="date" name="to" class="form-control" value="<?= $to ?>">
</div>

<div class="col-md-4">
<br>
<button class="btn btn-primary btn-block">
Generate Report
</button>
</div>

</div>
</form>

</div>
</div>

<!-- SUMMARY -->
<div class="row">

<div class="col-md-4">
<div class="small-box bg-success">
<div class="inner">
<h3>Ksh <?= number_format($revenue,2) ?></h3>
<p>Revenue</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="small-box bg-danger">
<div class="inner">
<h3>Ksh <?= number_format($expenses,2) ?></h3>
<p>Expenses</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="small-box bg-primary">
<div class="inner">
<h3>Ksh <?= number_format($profit,2) ?></h3>
<p>Profit</p>
</div>
</div>
</div>

</div>

<!-- ORDERS -->
<div class="card">
<div class="card-header bg-success">
<h5>Paid Orders</h5>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Order</th>
<th>Amount</th>
<th>Method</th>
<th>Type</th>
<th>Date</th>
</tr>
</thead>

<tbody>
<?php $n=1; foreach($orders as $o): ?>
<tr>
<td><?= $n++ ?></td>
<td><?= $o['order_number'] ?></td>
<td>Ksh <?= number_format($o['total_amount'],2) ?></td>
<td><?= $o['payment_method'] ?></td>
<td><?= $o['order_type'] ?></td>
<td><?= $o['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

<!-- EXPENSES -->
<div class="card">
<div class="card-header bg-danger">
<h5>Expenses</h5>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Expense</th>
<th>Amount</th>
<th>Notes</th>
<th>Date</th>
</tr>
</thead>

<tbody>
<?php $x=1; foreach($expenseRows as $e): ?>
<tr>
<td><?= $x++ ?></td>
<td><?= $e['title'] ?></td>
<td>Ksh <?= number_format($e['amount'],2) ?></td>
<td><?= $e['notes'] ?></td>
<td><?= $e['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</div>
</section>

</div>

</div>

<script>
/* PRINT DATE (REAL TIME) */
document.getElementById("printDate").innerText =
"Printed on: " + new Date().toLocaleString();
</script>

</body>
</html>