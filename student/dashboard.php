<?php
session_start();
include("sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}


$id = $_SESSION['student_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE student_id=$id"));

$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as t FROM attendance WHERE student_id=$id"))['t'];

$present = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as p FROM attendance WHERE student_id=$id AND status='Present'"))['p'];

$absent = $total - $present;
$percent = ($total>0)? round(($present/$total)*100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f4f7ff;
}

/* TOPBAR */
.topbar{
    position:fixed;
    top:0; left:0;
    width:100%;
    height:60px;
    background:linear-gradient(90deg,#2563eb,#1e40af);
    color:#fff;
    display:flex;
    align-items:center;
    padding:0 20px;
    z-index:1001;
}
.menu-btn{
    font-size:28px;
    cursor:pointer;
}
.topbar h3{
    margin-left:15px;
    font-weight:600;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#020617,#1e3a8a);
    position:fixed;
    top:0; left:0;
    padding:25px;
    color:#fff;
    transform:translateX(-100%);
    transition:.3s ease;
    z-index:1002;
}
.sidebar.open{transform:translateX(0)}
.sidebar h2{text-align:center;margin-bottom:35px}
.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 15px;
    color:#e0e7ff;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:10px;
}
.sidebar a:hover{background:#2563eb}

/* OVERLAY */
.overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    display:none;
    z-index:1000;
}
.overlay.show{display:block}

/* MAIN */
.main{
    padding:90px 30px 30px;
}


.header{
    background:#fff;
    padding:22px 28px;
    border-radius:16px;
    box-shadow:0 10px 22px rgba(0,0,0,.12);
}
.header h2{margin:0;color:#1e3a8a}
.header img{
    width:120px;height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-top:15px;
}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:25px;
    margin-top:30px;
}
.card{
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 14px 30px rgba(0,0,0,.12);
}
.card h4{color:#64748b;margin-bottom:8px}
.card h2{font-size:36px;margin:0;color:#1e40af}
.card.green h2{color:#16a34a}
.card.red h2{color:#dc2626}

/* ===== RESPONSIVE ===== */
@media(max-width:600px){
    .main{padding:85px 15px 20px}
    .header img{width:90px;height:90px}
}
</style>
</head>

<body>



<!-- MAIN -->
<div class="main">
<div class="header">
<h2>Welcome <?php echo $student['name']; ?> 👋</h2>
<img src="uploads/<?php echo $student['photo'] ?: 'default.png'; ?>">
<p><?php echo $student['course']; ?> | Semester <?php echo $student['semester']; ?></p>
</div>

<div class="cards">
<div class="card">
<h4>Present Days</h4>
<h2><?php echo $present; ?></h2>
</div>

<div class="card red">
<h4>Absent Days</h4>
<h2><?php echo $absent; ?></h2>
</div>

<div class="card green">
<h4>Attendance %</h4>
<h2><?php echo $percent; ?>%</h2>
</div>
</div>
</div>

<script>
function openMenu(){
    document.getElementById("sidebar").classList.add("open");
    document.querySelector(".overlay").classList.add("show");
}
function closeMenu(){
    document.getElementById("sidebar").classList.remove("open");
    document.querySelector(".overlay").classList.remove("show");
}
</script>

</body>
</html>
