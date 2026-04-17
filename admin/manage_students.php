<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ERROR MESSAGE */
$error = "";

/* DELETE STUDENT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM attendance WHERE student_id='$id'");
    mysqli_query($conn, "DELETE FROM payments WHERE student_id='$id'");
    mysqli_query($conn, "DELETE FROM students WHERE student_id='$id'");

    header("Location: manage_students.php");
    exit;
}

/* RESET PASSWORD */
$resetInfo = "";
if(isset($_GET['reset'])){
    $sid = $_GET['reset'];

    $student = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT name,email FROM students WHERE student_id='$sid'")
    );

    if($student){
        $tempPass = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 8);
        $hash = password_hash($tempPass, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            UPDATE students 
            SET password='$hash'
            WHERE student_id='$sid'
        ");

        mysqli_query($conn,"
            INSERT INTO notifications(student_id,title,message,notify_date,status)
            VALUES(
                '$sid',
                'Password Reset',
                'Your password has been reset by admin. Temporary password provided.',
                CURDATE(),
                'Unread'
            )
        ");

        $resetInfo = "Password reset for <b>{$student['name']}</b><br>
                      Temporary Password: <b>$tempPass</b>";
    }
}

/* ADD STUDENT */
if(isset($_POST['add_student'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $semester = $_POST['semester'];
    $password_raw = $_POST['password'];

    /* 👤 NAME VALIDATION (ONLY LETTERS) */
    if(!preg_match('/^[a-zA-Z ]+$/', $name)){
        $error = "Name must contain only letters (no numbers)";
    }

    /* 📧 GMAIL VALIDATION */
    elseif(!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)){
        $error = "Only @gmail.com email is allowed";
    }

    /* 🔐 PASSWORD VALIDATION */
    elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password_raw)){
        $error = "Password must be 8+ characters with uppercase, lowercase, number and special character";
    }

    /* 📱 PHONE VALIDATION (INDIA) */
    elseif(!preg_match('/^[6-9]\d{9}$/', $phone)){
        $error = "Enter valid 10-digit Indian mobile number";
    }

    /* 📧 EMAIL DUPLICATE CHECK */
    else{
        $checkEmail = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
        if(mysqli_num_rows($checkEmail) > 0){
            $error = "Email already registered! Use another email.";
        }
    }

    /* ✅ INSERT ONLY IF NO ERROR */
    if(empty($error)){
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            INSERT INTO students(name,email,phone,course,semester,password)
            VALUES('$name','$email','$phone','$course','$semester','$password')
        ");

        header("Location: manage_students.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:linear-gradient(135deg,#4f46e5,#9333ea);
    min-height:100vh;
}
.page-wrapper{ padding:30px; }
.card-box{
    background:#fff;
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    padding:25px;
    margin-bottom:25px;
}
input{ border-radius:10px!important; }
.add-btn{
    background:#4f46e5;
    border-radius:30px;
    font-weight:600;
}
.add-btn:hover{background:#4338ca;}
.table thead{
    background:#4f46e5;
    color:white;
}
.delete-btn{
    background:#dc2626;
    border:none;
    border-radius:20px;
    padding:6px 15px;
    color:white;
}
.reset-btn{
    background:#2563eb;
    border:none;
    border-radius:20px;
    padding:6px 15px;
    color:white;
}
.reset-btn:hover{background:#1e40af;}
.back{text-align:center;margin-top:15px;}
.back a{color:#444;text-decoration:none;font-size:14px;}
@media(max-width:768px){
    .flex-row{flex-direction:column;}
}
.alert-box{
    background:#dcfce7;
    color:#166534;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
}
.error-box{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
}
</style>
</head>

<body>
<div class="page-wrapper container-fluid">

<h2 class="text-white mb-4">👨‍🎓 Student Management Panel</h2>

<?php if($resetInfo){ ?>
<div class="alert-box"><?= $resetInfo ?></div>
<?php } ?>

<div class="d-flex gap-4 flex-row">

<div class="card-box col-lg-4">
<h4>Add New Student</h4>

<?php if(!empty($error)){ ?>
<div class="error-box"><?= $error ?></div>
<?php } ?>

<form method="post">
<input class="form-control mb-3" name="name" placeholder="Student Name" required>
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="phone" placeholder="Phone" required>
<input class="form-control mb-3" name="course" placeholder="Course" required>
<input class="form-control mb-3" name="semester" placeholder="Semester" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button name="add_student" class="btn add-btn w-100 text-white">Add Student</button>

<div class="back">
   <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</form>
</div>

<div class="card-box col-lg-8">
<h4>Student Records</h4>
<div class="table-responsive mt-3">
<table class="table table-hover align-middle text-center">
<thead>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Semester</th><th>Action</th>
</tr>
</thead>
<tbody>

<?php
$res=mysqli_query($conn,"SELECT * FROM students");
while($row=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?= $row['student_id'];?></td>
<td><?= $row['name'];?></td>
<td><?= $row['email'];?></td>
<td><?= $row['course'];?></td>
<td><?= $row['semester'];?></td>
<td class="d-flex gap-2 justify-content-center">
    <a href="?reset=<?= $row['student_id'];?>" 
       onclick="return confirm('Reset password for this student?')"
       class="reset-btn text-decoration-none">Reset</a>

    <a href="?delete=<?= $row['student_id'];?>" 
       onclick="return confirm('Delete student?')"
       class="delete-btn text-decoration-none">Delete</a>
</td>
</tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</body>
</html>