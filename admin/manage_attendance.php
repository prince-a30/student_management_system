<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['save_attendance'])){
    $date = $_POST['date'];

    foreach($_POST['status'] as $sid => $status){
        mysqli_query($conn,"
        INSERT INTO attendance(student_id,attendance_date,status)
        VALUES('$sid','$date','$status')
        ON DUPLICATE KEY UPDATE status='$status'
        ");
    }

    header("Location: dashboard.php");
    exit;
}

$today = date('Y-m-d');

$students = mysqli_query($conn,"SELECT student_id FROM students");

while($s = mysqli_fetch_assoc($students)){
    $sid = $s['student_id'];

    $check = mysqli_query($conn,"
        SELECT * FROM attendance 
        WHERE student_id=$sid AND attendance_date='$today'
    ");

    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"
            INSERT INTO notifications(student_id,title,message,notify_date)
            VALUES(
                $sid,
                'Attendance Missing',
                'Your attendance is not marked for today',
                NOW()
            )
        ");
    }
}



$students = mysqli_query($conn,"SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Attendance</title>
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
<style>
body{
background:linear-gradient(135deg,#667eea,#764ba2);
font-family:Montserrat;
min-height:100vh;
padding:30px;
}
.card{
background:#fff;
border-radius:20px;
box-shadow:0 25px 60px rgba(0,0,0,0.4);
padding:25px;
max-width:900px;
margin:auto;
}
h2{text-align:center;margin-bottom:20px}
table{
width:100%;
border-collapse:collapse;
}
th{
background:#ff416c;
color:#fff;
padding:12px;
}
td{padding:10px;text-align:center}
select{
padding:6px 10px;
border-radius:8px;
}
.present{background:#28a745;color:#fff}
.absent{background:#dc3545;color:#fff}
button{
width:100%;
padding:12px;
border:none;
border-radius:30px;
background:linear-gradient(to right,#FF4B2B,#FF416C);
color:#fff;
font-size:15px;
font-weight:bold;
margin-top:15px;
}
.back-btn{
display:block;
text-align:center;
margin-top:10px;
color:#555;
text-decoration:none;
font-size:14px;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{padding:15px;}
    th,td{font-size:13px;padding:8px;}
    h2{font-size:20px;}
}
</style>

<script>
function changeColor(sel){
if(sel.value=="Present"){
sel.className="present";
}else{
sel.className="absent";
}
}
</script>
</head>
<body>

<div class="card">
<h2>📅 Student Attendance</h2>

<form method="post">
<input type="date" name="date" required style="width:100%;padding:10px;border-radius:10px;margin-bottom:15px">

<table>
<tr><th>Student Name</th><th>Status</th></tr>
<?php while($s=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?php echo $s['name']; ?></td>
<td>
<select name="status[<?php echo $s['student_id']; ?>]" onchange="changeColor(this)">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</td>
</tr>
<?php } ?>
</table>

<button name="save_attendance">Save Attendance</button>
</form>

<a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
