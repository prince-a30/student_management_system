<?php
session_start();
include("sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];
$res = mysqli_query($conn,"
SELECT * FROM notifications 
WHERE student_id=$id 
ORDER BY notify_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>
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


/* ===== CONTENT ===== */
.header{
    background:#fff;
    padding:22px 28px;
    border-radius:16px;
    box-shadow:0 10px 22px rgba(0,0,0,.12);
    margin-bottom:25px;
}

.notice{
    background:#fff;
    padding:18px;
    border-radius:14px;
    margin-bottom:15px;
    box-shadow:0 8px 18px rgba(0,0,0,.12);
}
.notice small{color:#64748b}
</style>
</head>
<body>

<!-- MAIN -->
<div class="main">

<div class="header">
<h2>🔔 Notifications</h2>
</div>

<?php if(mysqli_num_rows($res)==0){ ?>
    <div class="notice"><b>No notifications</b></div>
<?php } ?>

<?php while($n=mysqli_fetch_assoc($res)){ ?>
<div class="notice">
    <b><?php echo $n['title']; ?></b><br>
    <?php echo $n['message']; ?><br>
    <small><?php echo $n['notify_date']; ?></small>
</div>
<?php } ?>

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
