<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$res = mysqli_query($conn,"
SELECT payments.*, students.name
FROM payments
JOIN students ON payments.student_id = students.student_id
ORDER BY payments.payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments Report</title>

<style>
body{
    font-family:Arial, sans-serif;
}
h2{
    text-align:center;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}
th,td{
    border:1px solid #000;
    padding:8px;
    text-align:left;
}
th{
    background:#f0f0f0;
}
</style>
</head>

<body onload="window.print()">

<h2>Payments Report</h2>

<table>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Amount</th>
    <th>Mode</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?= $row['payment_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td>₹ <?= $row['amount'] ?></td>
    <td><?= $row['payment_mode'] ?></td>
    <td><?= $row['payment_status'] ?></td>
    <td><?= $row['payment_date'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
