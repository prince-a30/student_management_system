<?php
session_start();
include("sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];

$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as t FROM attendance WHERE student_id=$id"))['t'];

$present = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as p FROM attendance WHERE student_id=$id AND status='Present'"))['p'];

$percent = ($total>0)? round(($present/$total)*100) : 0;

$res = mysqli_query($conn,
"SELECT attendance_date,status FROM attendance WHERE student_id=$id ORDER BY attendance_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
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


.card{background:#fff;border-radius:18px;padding:25px;
box-shadow:0 15px 35px rgba(0,0,0,0.15);}

.att-cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;margin:25px 0;
}
.att-card{
background:#fff;padding:20px;border-radius:16px;
box-shadow:0 10px 25px rgba(0,0,0,.12);text-align:center;
}

.badge-present{color:#16a34a;font-weight:bold;}
.badge-absent{color:#dc2626;font-weight:bold;}

table{
  width:100%;border-collapse:collapse;
  
}
th{
    background:#2563eb;
    color:#fff;
    padding:14px;
    text-align:left;
}
td{padding:14px;border-bottom:1px solid #eee;}

/* ==== RESPONSIVE ==== */
@media(max-width:700px){
.sidebar{
    width:100%;
    height:auto;
    bottom:0;top:auto;
    display:flex;
    justify-content:space-around;
    position:fixed;
    border-radius:20px 20px 0 0;
}
.sidebar h3{display:none;}
.sidebar a{font-size:13px;flex-direction:column;margin:0;}
}
</style>
</head>

<body>
<div class="wrapper">

<div class="sidebar">
<h3>Student Panel</h3>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="profile.php">👤 My Profile</a>
<a href="notifications.php">🔔 Notifications</a>
<a href="pay_fee.php">💳 Pay Fee</a>
<a href="payments.php">📜 Payment History</a>
<a href="attendance.php">📅 Attendance</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
<div class="card">
<h2>📅 My Attendance</h2>

<div class="att-cards">
<div class="att-card"><h3>Total Days</h3><span><?php echo $total; ?></span></div>
<div class="att-card"><h3>Present Days</h3><span><?php echo $present; ?></span></div>
<div class="att-card"><h3>Attendance %</h3><span><?php echo $percent; ?>%</span></div>
</div>

<table>
<tr><th>Date</th><th>Status</th></tr>
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $row['attendance_date']; ?></td>
<td class="<?php echo ($row['status']=="Present")?'badge-present':'badge-absent'; ?>">
<?php echo $row['status']; ?>
</td>
</tr>
<?php } ?>
</table>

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
