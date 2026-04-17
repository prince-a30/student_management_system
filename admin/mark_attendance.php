<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['mark'])){
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    mysqli_query($conn,"INSERT INTO attendance(student_id,date,status)
    VALUES('$student_id','$date','$status')");
}
$students = mysqli_query($conn,"SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4>Mark Student Attendance</h4>

<form method="post" class="card p-4 shadow col-md-6">
<select name="student_id" class="form-control mb-2" required>
<option value="">Select Student</option>
<?php while($s=mysqli_fetch_assoc($students)){ ?>
<option value="<?= $s['student_id']; ?>"><?= $s['name']; ?></option>
<?php } ?>
</select>

<input type="date" name="date" class="form-control mb-2" required>

<select name="status" class="form-control mb-3">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

<button class="btn btn-success" name="mark">Save Attendance</button>
</form>
</div>
</body>
</html>
