<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ================= APPROVE PAYMENT ================= */
if(isset($_GET['approve'])){
    $pid = $_GET['approve'];

    $row = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT student_id FROM payments WHERE payment_id=$pid
    "));
    $sid = $row['student_id'];

    mysqli_query($conn,"
        UPDATE payments 
        SET payment_status='Paid' 
        WHERE payment_id=$pid
    ");

    mysqli_query($conn,"
        INSERT INTO notifications(student_id,title,message,notify_date,status)
        VALUES(
            '$sid',
            'Payment Approved',
            'Your fee payment has been approved successfully.',
            CURDATE(),
            'Unread'
        )
    ");

    header("Location: verify_payments.php");
    exit;
}

/* ================= REJECT PAYMENT ================= */
if(isset($_GET['reject'])){
    $pid = $_GET['reject'];

    $row = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT student_id FROM payments WHERE payment_id=$pid
    "));
    $sid = $row['student_id'];

    mysqli_query($conn,"
        UPDATE payments 
        SET payment_status='Rejected' 
        WHERE payment_id=$pid
    ");

    mysqli_query($conn,"
        INSERT INTO notifications(student_id,title,message,notify_date,status)
        VALUES(
            '$sid',
            'Payment Rejected',
            'Your fee payment was rejected. Please contact admin.',
            CURDATE(),
            'Unread'
        )
    ");

    header("Location: verify_payments.php");
    exit;
}

/* ================= PENDING PAYMENT ================= */
if(isset($_GET['pending'])){
    $pid = $_GET['pending'];

    $row = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT student_id FROM payments WHERE payment_id=$pid
    "));
    $sid = $row['student_id'];

    mysqli_query($conn,"
        UPDATE payments 
        SET payment_status='Pending' 
        WHERE payment_id=$pid
    ");

    mysqli_query($conn,"
        INSERT INTO notifications(student_id,title,message,notify_date,status)
        VALUES(
            '$sid',
            'Fee Pending',
            'Your fee payment is pending. Please pay as soon as possible.',
            CURDATE(),
            'Unread'
        )
    ");

    header("Location: verify_payments.php");
    exit;
}

/* ================= FETCH PAYMENTS ================= */
$res = mysqli_query($conn,"
SELECT payments.*, students.name 
FROM payments 
JOIN students ON payments.student_id = students.student_id
ORDER BY payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Payments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f4f7ff;
}

.header{
    background:linear-gradient(90deg,#1e3a8a,#2563eb);
    color:#fff;
    padding:18px 25px;
}
.header h2{margin:0;font-weight:600}

.main{padding:25px;}

.card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 15px 35px rgba(0,0,0,.12);
}

.table-wrap{overflow-x:auto}

table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:#2563eb;
    color:#fff;
    padding:14px;
    text-align:left;
    font-size:14px;
}
td{
    padding:14px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

.status-paid{color:#16a34a;font-weight:600}
.status-pending{color:#ca8a04;font-weight:600}
.status-rejected{color:#dc2626;font-weight:600}

.btn{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    text-decoration:none;
    color:#fff;
    margin:2px;
    display:inline-block;
}
.btn-approve{background:#16a34a}
.btn-reject{background:#dc2626}
.btn-pending{background:#f59e0b}
.btn-disabled{
    background:#9ca3af;
    cursor:not-allowed;
}
.back{
text-align:center;margin-top:15px}
.back a{color:#444;text-decoration:none;font-size:14px}

@media(max-width:768px){
    th,td{font-size:12px;padding:10px}
}
</style>
</head>

<body>

<div class="header">
    <h2>💳 Verify Student Payments</h2>
</div>

<div class="main">
<div class="card">

<div class="table-wrap">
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
    <td><?= $row['name']; ?></td>
    <td>₹ <?= $row['amount']; ?></td>
    <td><?= $row['payment_mode']; ?></td>
    <td><?= $row['payment_date']; ?></td>

    <!-- ✅ FIXED STATUS -->
    <td class="<?php
        $status = $row['payment_status'];
        if(empty($status) || $status=='Paid') echo 'status-paid';
        elseif($status=='Rejected') echo 'status-rejected';
        else echo 'status-pending';
    ?>">
        <?php
        if(empty($status)){
            echo 'Paid';
        } else {
            echo $status;
        }
        ?>
    </td>

    <!-- ✅ FIXED ACTION -->
    <td>
<?php
$status = $row['payment_status'];

if(empty($status) || $status == 'Paid'){ ?>
    <span style="color:#9ca3af;">Completed</span>

<?php } elseif($status == 'Pending'){ ?>
    <a class="btn btn-approve" href="?approve=<?= $row['payment_id']; ?>">Approve</a>
    <a class="btn btn-reject" href="?reject=<?= $row['payment_id']; ?>">Reject</a>

<?php } elseif($status == 'Rejected'){ ?>
    <a class="btn btn-pending" href="?pending=<?= $row['payment_id']; ?>">Pending</a>
<?php } ?>
</td>

</tr>

<?php } ?>

</table>
<div class="back">
   <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</div>

</div>
</div>

</body>
</html>