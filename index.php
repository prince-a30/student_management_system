<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
}
.container{
    background:#fff;
    color:#000;
    padding:40px;
    border-radius:18px;
    width:90%;
    max-width:420px;
    text-align:center;
    box-shadow:0 25px 60px rgba(0,0,0,.35);
}
h1{
    margin-bottom:10px;
    color:#1e3a8a;
}
p{
    font-size:14px;
    color:#555;
    margin-bottom:25px;
}
.btn{
    display:block;
    width:100%;
    padding:14px;
    margin:12px 0;
    border-radius:30px;
    font-size:16px;
    font-weight:600;
    text-decoration:none;
    color:#fff;
}
.admin{background:#2563eb}
.student{background:#16a34a}
.admin:hover{background:#1e40af}
.student:hover{background:#15803d}

footer{
    margin-top:20px;
    font-size:12px;
    color:#666;
}
</style>
</head>

<body>

<div class="container">
    <h1>🎓 Student ERP</h1>
    <p>Web-based Student Management System<br>
       Attendance • Fees • Payments • Notifications</p>

    <a href="admin/login.php" class="btn admin">👨‍💼 Admin Login</a>
    <a href="student/login.php" class="btn student">🎓 Student Login</a>

    <footer>
        © <?php echo date("Y"); ?> Student Management System
    </footer>
</div>

</body>
</html>
