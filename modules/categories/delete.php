<?php
require '../../config/db.php';

$id = $_GET['id'];
$pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);

header("Location: index.php");