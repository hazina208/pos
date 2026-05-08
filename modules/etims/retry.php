<?php
require 'send_invoice.php';

$order_id = $_GET['order_id'];
sendToEtims($order_id);

echo "Retry sent";