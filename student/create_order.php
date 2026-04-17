<?php
$keyId     = "rzp_live_xxxxx";
$keySecret = "rzp_live_secret_xxxxx";

$amount = $_POST['amount'] * 100;

$ch = curl_init("https://api.razorpay.com/v1/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, "$keyId:$keySecret");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'amount' => $amount,
    'currency' => 'INR',
    'receipt' => uniqid(),
    'payment_capture' => 1
]));

echo curl_exec($ch);
