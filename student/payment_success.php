<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

/* ✅ SAFE GET VALUES */
$amount = $_GET['amount'] ?? null;
$mode   = $_GET['mode'] ?? null;
$razorpay_id = $_GET['payment_id'] ?? null;

if($amount === null || $mode === null){
    die("Invalid payment access");
}

/* STUDENT INFO */
$student = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT name FROM students WHERE student_id=$student_id")
);

$date = date("Y-m-d");

/* 🔹 INSERT PAYMENT */
mysqli_query($conn,"
INSERT INTO payments(student_id,amount,payment_mode,payment_status,payment_date,transaction_id)
VALUES(
    '$student_id',
    '$amount',
    '$mode',
    'Pending',
    '$date',
    '".mysqli_real_escape_string($conn,$razorpay_id)."'
)
");

/* 🔔 ADMIN NOTIFICATION */
mysqli_query($conn,"
INSERT INTO notifications(student_id,title,message,notify_date,status)
VALUES(
    0,
    'New Payment Received',
    'Student {$student['name']} paid ₹{$amount} via {$mode}. Please verify.',
    '$date',
    'Unread'
)
");

/* 🔔 STUDENT NOTIFICATION */
mysqli_query($conn,"
INSERT INTO notifications(student_id,title,message,notify_date,status)
VALUES(
    '$student_id',
    'Payment Submitted',
    'Your payment of ₹{$amount} has been submitted successfully and is pending approval.',
    '$date',
    'Unread'
)
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Success</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:Poppins;
    background:#f4f7ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    background:#fff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,.2);
    text-align:center;
}
.success{
    color:#16a34a;
    font-size:22px;
    margin-bottom:10px;
}
a{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#2563eb;
    font-weight:600;
}
</style>
</head>

<body>
<div class="card">
    <div class="success">✅ Payment Successful</div>
    <p>Amount: ₹<?= htmlspecialchars($amount) ?></p>
    <p>Mode: <?= htmlspecialchars($mode) ?></p>

    <?php if($razorpay_id){ ?>
        <p>Transaction ID: <?= htmlspecialchars($razorpay_id) ?></p>
    <?php } ?>

    <a href="payments.php">View Payment History</a>
</div>
</body>
</html>
