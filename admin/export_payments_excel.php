<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=payments_report.csv");

$output = fopen("php://output", "w");

/* CSV HEADER */
fputcsv($output, [
    'Payment ID',
    'Student Name',
    'Amount',
    'Mode',
    'Status',
    'Date'
]);

$res = mysqli_query($conn,"
SELECT payments.*, students.name
FROM payments
JOIN students ON payments.student_id = students.student_id
ORDER BY payments.payment_date DESC
");

while($row = mysqli_fetch_assoc($res)){
    fputcsv($output, [
        $row['payment_id'],
        $row['name'],
        $row['amount'],
        $row['payment_mode'],
        $row['payment_status'],
        $row['payment_date']
    ]);
}

fclose($output);
exit;
