<?php
session_start();
require '../../../config/db.php';

$consumerKey = "uEWApsgB5NFs9FiedApURKPVDzB3fOzBlFyDwMxG7AdA26YM";
$consumerSecret = "KiItsROrqWTmygwnHAZA6QpJuzCHvWz2S8QV2nUZIheG3bJJXThjNSgW8X2ZSBAv";
//$shortCode = "5680422";174379
$shortCode = "174379";
$passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

$order_id = $_POST['order_id'];
$phone = trim($_POST['phone']);

/* FORMAT PHONE */
$phone = str_replace([' ','+'], '', $phone);

if(substr($phone,0,1) == '0'){
    $phone = '254' . substr($phone,1);
}

if(substr($phone,0,1) == '7'){
    $phone = '254' . $phone;
}

/* ORDER */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

$amount = ceil($order['total_amount']);

/* TOKEN */
$credentials = base64_encode($consumerKey.":".$consumerSecret);

$ch = curl_init("https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($ch,CURLOPT_HTTPHEADER,["Authorization: Basic ".$credentials]);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

$token = json_decode(curl_exec($ch))->access_token;

/* PUSH */
$timestamp = date("YmdHis");
$password = base64_encode($shortCode.$passkey.$timestamp);

$data = [
"BusinessShortCode"=>$shortCode,
"Password"=>$password,
"Timestamp"=>$timestamp,
"TransactionType"=>"CustomerPayBillOnline",
"Amount"=>$amount,
"PartyA"=>$phone,
"PartyB"=>$shortCode,
"PhoneNumber"=>$phone,
"CallBackURL"=>"https://acf7-102-217-7-152.ngrok-free.app/restaurant_system/modules/payments/mpesa/callback.php",
"AccountReference"=>$order['order_number'],
"TransactionDesc"=>"Restaurant Payment"
];

$ch = curl_init("https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest");

curl_setopt($ch,CURLOPT_HTTPHEADER,[
"Authorization: Bearer ".$token,
"Content-Type: application/json"
]);

curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

$res = curl_exec($ch);
$response = json_decode($res,true);

/* CHECK */
if(isset($response['ResponseCode']) && $response['ResponseCode']=="0"){

$pdo->prepare("
INSERT INTO payments(order_id,amount,method,phone,status)
VALUES(?,?,?,?,?)
")->execute([$order_id,$amount,'mpesa',$phone,'pending']);

$_SESSION['flash_success']="STK Push Sent. Check phone.";

}else{

$_SESSION['flash_error']="STK Push Failed.";

}

header("Location: ../../../dashboard/admin.php");
exit;
?>
