<?php
require '../../config/db.php';
require '../../vendor/autoload.php';

use Dompdf\Dompdf;

$from = $_GET['from'] ?? date('Y-m-d');
$to   = $_GET['to'] ?? date('Y-m-d');

/* =========================
   REVENUE
========================= */
$stmt = $pdo->prepare("
SELECT SUM(total_amount) total
FROM orders
WHERE status='paid'
AND DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$from,$to]);
$revenue = $stmt->fetch()['total'] ?? 0;

/* =========================
   EXPENSES
========================= */
$stmt = $pdo->prepare("
SELECT SUM(amount) total
FROM expenses
WHERE DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$from,$to]);
$expenses = $stmt->fetch()['total'] ?? 0;

/* PROFIT */
$profit = $revenue - $expenses;

/* =========================
   ORDERS
========================= */
$stmt = $pdo->prepare("
SELECT order_number,total_amount,payment_method,order_type,created_at
FROM orders
WHERE status='paid'
AND DATE(created_at) BETWEEN ? AND ?
ORDER BY id DESC
");
$stmt->execute([$from,$to]);
$orders = $stmt->fetchAll();

/* =========================
   EXPENSE LIST
========================= */
$stmt = $pdo->prepare("
SELECT title,amount,notes,created_at
FROM expenses
WHERE DATE(created_at) BETWEEN ? AND ?
ORDER BY id DESC
");
$stmt->execute([$from,$to]);
$expenseRows = $stmt->fetchAll();

/* =========================
   HTML REPORT
========================= */

$html = "
<h2 style='text-align:center;'>Restaurant Management Report</h2>
<p style='text-align:center;'>From: $from | To: $to</p>
<hr>

<h3>Financial Summary</h3>
<p><b>Revenue:</b> Ksh $revenue</p>
<p><b>Expenses:</b> Ksh $expenses</p>
<p><b>Profit:</b> Ksh $profit</p>

<hr>

<h3>Paid Orders</h3>
<table border='1' width='100%' cellpadding='5'>
<tr>
<th>#</th>
<th>Order</th>
<th>Amount</th>
<th>Method</th>
<th>Type</th>
<th>Date</th>
</tr>";

$i = 1;
foreach($orders as $o){
$html .= "
<tr>
<td>$i</td>
<td>{$o['order_number']}</td>
<td>{$o['total_amount']}</td>
<td>{$o['payment_method']}</td>
<td>{$o['order_type']}</td>
<td>{$o['created_at']}</td>
</tr>";
$i++;
}

$html .= "
</table>

<br>

<h3>Expenses</h3>
<table border='1' width='100%' cellpadding='5'>
<tr>
<th>#</th>
<th>Title</th>
<th>Amount</th>
<th>Notes</th>
<th>Date</th>
</tr>";

$x = 1;
foreach($expenseRows as $e){
$html .= "
<tr>
<td>$x</td>
<td>{$e['title']}</td>
<td>{$e['amount']}</td>
<td>{$e['notes']}</td>
<td>{$e['created_at']}</td>
</tr>";
$x++;
}

$html .= "</table>";

/* =========================
   GENERATE PDF
========================= */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("report_$from-$to.pdf", ["Attachment" => 1]);