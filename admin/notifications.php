<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* FETCH ADMIN NOTIFICATIONS */
$res = mysqli_query($conn,"
SELECT * FROM notifications
WHERE student_id = 0
ORDER BY notify_date DESC
");

/* MARK AS READ */
mysqli_query($conn,"
UPDATE notifications
SET status='Read'
WHERE student_id = 0
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Notifications</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f4f7ff;
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#1e3a8a,#2563eb);
    color:#fff;
    padding:18px 25px;
}
.header h2{margin:0;font-weight:600}

/* MAIN */
.main{padding:25px}

/* CARD */
.card{
    background:#fff;
    border-radius:18px;
    padding:22px;
    box-shadow:0 15px 35px rgba(0,0,0,.12);
}

/* NOTIFICATION ITEM */
.notice{
    padding:16px 18px;
    border-radius:14px;
    margin-bottom:14px;
    background:#f1f5f9;
}
.notice.unread{
    border-left:6px solid #2563eb;
    background:#eef2ff;
}
.notice h4{
    margin:0 0 6px;
    font-size:15px;
    font-weight:600;
}
.notice p{
    margin:0 0 6px;
    font-size:14px;
}
.notice small{
    color:#64748b;
    font-size:12px;
}
.back-box{
    text-align:center;
    margin-top:25px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .main{padding:15px}
}
</style>
</head>

<body>

<div class="header">
    <h2>🔔 Admin Notifications</h2>
</div>

<div class="main">
<div class="card">


<?php if(mysqli_num_rows($res)==0){ ?>
    <div class="notice">
        <h4>No notifications</h4>

    </div>
<?php } ?>

<?php while($n=mysqli_fetch_assoc($res)){ ?>
<div class="notice <?php echo ($n['status']=='Unread')?'unread':''; ?>">
    <h4><?php echo $n['title']; ?></h4>
    <p><?php echo $n['message']; ?></p>
    <small><?php echo $n['notify_date']; ?></small>

</div>
<?php } ?>
                   <!-- BACK BUTTON -->
<div class="back-box">
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
