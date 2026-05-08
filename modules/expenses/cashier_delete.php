<?php
require '../../config/db.php';

$id = $_GET['id'];
$pdo->prepare("DELETE FROM expenses WHERE id=?")->execute([$id]);

header("Location: cashier_index.php");