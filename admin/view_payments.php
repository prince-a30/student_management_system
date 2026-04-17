<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ✅ APPROVE PAYMENT */
if(isset($_GET['approve'])){
    $pid = $_GET['approve'];

    $row = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT p.student_id, p.amount, s.name
        FROM payments p
        JOIN students s ON p.student_id=s.student_id
        WHERE p.payment_id=$pid
    "));

    mysqli_query($conn,"
        UPDATE payments
        SET payment_status='Paid'
        WHERE payment_id=$pid
    ");

    mysqli_query($conn,"
        INSERT INTO notifications(student_id,title,message,notify_date,status)
        VALUES(
            '{$row['student_id']}',
            'Payment Approved',
            'Your payment of ₹{$row['amount']} has been approved.',
            CURDATE(),
            'Unread'
        )
    ");

    header("Location: verify_payments.php");
    exit;
}

/* ❌ REJECT PAYMENT */
if(isset($_GET['reject'])){
    $pid = $_GET['reject'];

    $row = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT p.student_id, p.amount, s.name
        FROM payments p
        JOIN students s ON p.student_id=s.student_id
        WHERE p.payment_id=$pid
    "));

    mysqli_query($conn,"
        UPDATE payments
        SET payment_status='Rejected'
        WHERE payment_id=$pid
    ");

    mysqli_query($conn,"
        INSERT INTO notifications(student_id,title,message,notify_date,status)
        VALUES(
            '{$row['student_id']}',
            'Payment Rejected',
            'Your payment of ₹{$row['amount']} has been rejected. Please contact admin.',
            CURDATE(),
            'Unread'
        )
    ");

    header("Location: verify_payments.php");
    exit;
}

/* 📋 FETCH PAYMENTS */
$res = mysqli_query($conn,"
SELECT p.*, s.name
FROM payments p
JOIN students s ON p.student_id=s.student_id
ORDER BY p.payment_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Verify Payments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:Poppins;
    background:#f4f7ff;
}
.main{padding:25px}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
}
th,td{
    padding:14px;
    text-align:left;
}
th{
    background:#2563eb;
    color:#fff;
}
.status-paid{color:#16a34a;font-weight:600}
.status-pending{color:#ca8a04;font-weight:600}
.status-rejected{color:#dc2626;font-weight:600}
.btn{
    padding:6px 12px;
    border-radius:20px;
    color:#fff;
    text-decoration:none;
    font-size:13px;
}
.approve{background:#16a34a}
.reject{background:#dc2626}
</style>
</head>

<body>
<div class="main">
<h2>💳 Verify Student Payments</h2>

<table>
<tr>
    <th>Student</th>
    <th>Amount</th>
    <th>Mode</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td>₹<?= $row['amount'] ?></td>
    <td><?= $row['payment_mode'] ?></td>
    <td><?= $row['payment_date'] ?></td>
    <td class="status-<?= strtolower($row['payment_status']) ?>">
        <?= $row['payment_status'] ?>
    </td>
    <td>
        <?php if($row['payment_status']=='Pending'){ ?>
            <a class="btn approve" href="?approve=<?= $row['payment_id'] ?>">Approve</a>
            <a class="btn reject" href="?reject=<?= $row['payment_id'] ?>">Reject</a>
        <?php } else { ?>
            —
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
