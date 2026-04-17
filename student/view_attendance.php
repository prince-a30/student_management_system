<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit; }

$id=$_SESSION['student_id'];
$res=mysqli_query($conn,"SELECT * FROM attendance WHERE student_id=$id ORDER BY attendance_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f9ff;}
.present{color:green;font-weight:bold;}
.absent{color:red;font-weight:bold;}
</style>
</head>
<body>

<div class="container mt-4">
<h3>📊 My Attendance</h3>

<table class="table table-striped table-bordered">
<tr>
<th>Date</th><th>Status</th>
</tr>
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $row['attendance_date']; ?></td>
<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
