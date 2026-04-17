<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ===== PAYMENT STATS ===== */
$totalPaid = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT SUM(amount) AS total FROM payments WHERE payment_status='Paid'")
)['total'];

$pendingCount = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM payments WHERE LOWER(TRIM(payment_status))='pending'")
)['total'];

$rejectedCount = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM payments WHERE LOWER(TRIM(payment_status))='rejected'")
)['total'];
if($totalPaid=="") $totalPaid = 0;

/* ===== STUDENTS ===== */
$students = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM students")
)['total'];

/* ===== COURSES ===== */
$courses = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(DISTINCT course) AS total 
         FROM students 
         WHERE course IS NOT NULL AND course!=''"
    )
)['total'];

/* ===== FEES ===== */
$fees = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(amount) AS total 
         FROM payments 
         WHERE payment_status='Paid'"
    )
)['total'];
if($fees=="") $fees = 0;

/* ===== TODAY ATTENDANCE ===== */
$today = date("Y-m-d");
$presentToday = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total 
         FROM attendance 
         WHERE attendance_date='$today' AND status='Present'"
    )
)['total'];

/* ===== RECENT DATA ===== */
$recentStudents = mysqli_query(
    $conn,
    "SELECT name,course 
     FROM students 
     ORDER BY student_id DESC 
     LIMIT 5"
);

$recentPayments = mysqli_query(
    $conn,
    "SELECT students.name, payments.amount, payments.payment_status
     FROM payments 
     JOIN students ON payments.student_id = students.student_id
     ORDER BY payments.payment_id DESC 
     LIMIT 5"
);

/* ===== MONTHLY COLLECTION FOR CHART ===== */
$monthly = mysqli_query($conn,"
SELECT DATE_FORMAT(payment_date,'%b') AS month,
SUM(amount) AS total
FROM payments
WHERE payment_status='Paid'
GROUP BY MONTH(payment_date)
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/admin_dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.text-right{ text-align:right; }

.status{
    padding:5px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    display:inline-block;
}
.status.paid{ background:#dcfce7; color:#166534; }
.status.pending{ background:#fef3c7; color:#92400e; }
.status.rejected{ background:#fee2e2; color:#991b1b; }

.chart-box{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 14px 30px rgba(0,0,0,.12);
}

/* RESPONSIVE FIX */
@media(max-width:768px){
    .cards{grid-template-columns:repeat(auto-fit,minmax(160px,1fr));}
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Student ERP</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="manage_students.php">👨‍🎓 Students</a>
    <a href="add_payment.php">💳 Add Payment</a>
    <a href="view_payments.php">📜 Payments</a>
    <a href="manage_attendance.php">📅 Attendance</a>
    <a href="export_payments_pdf.php" class="btn">🖨️ Export PDF</a>
    <a href="ai_announcement.php">🤖 AI Announcement</a>

    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="top-bar">
    <h2>Welcome Admin ❤️</h2>
</div>

<!-- MAIN STATS -->
<div class="cards">
    <div class="card blue">
        <h4>Total Students</h4>
        <h1><?= $students ?></h1>
    </div>

    <div class="card green">
        <h4>Total Courses</h4>
        <h1><?= $courses ?></h1>
    </div>

    <div class="card orange">
        <h4>Total Fees Collected</h4>
        <h1>₹ <?= number_format($fees) ?></h1>
    </div>

    <div class="card purple">
        <h4>Today's Present</h4>
        <h1><?= $presentToday ?></h1>
    </div>
</div>

<!-- PAYMENT STATS -->
<div class="cards">
    <div class="card green">
        <h4>Payments Approved</h4>
        <h1>₹ <?= number_format($totalPaid) ?></h1>
    </div>

    <div class="card orange">
        <h4>Pending Payments</h4>
        <h1><?= $pendingCount ?></h1>
    </div>

    <!-- <div class="card blue">
        <h4>Rejected Payments</h4>
        <h1><?= $rejectedCount ?></h1>
    </div> -->
</div>

<!-- CHARTS -->
<div class="tables">

    <div class="chart-box">
        <h3>Payment Status Overview</h3>
        <canvas id="paymentChart"></canvas>
    </div>

    <div class="chart-box">
        <h3>Monthly Fee Collection</h3>
        <canvas id="monthlyChart"></canvas>
    </div>

</div>

<!-- TABLES -->
<div class="tables">

    <div class="box">
        <h3>Recent Students</h3>
        <table>
            <tr><th>Name</th><th>Course</th></tr>
            <?php while($s=mysqli_fetch_assoc($recentStudents)){ ?>
            <tr>
                <td><?= $s['name'] ?></td>
                <td><?= $s['course'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="box">
        <h3>Recent Payments</h3>
        <table>
            <tr>
                <th>Name</th>
                <th class="text-right">Amount</th>
                <th>Status</th>
            </tr>
            <?php while($p=mysqli_fetch_assoc($recentPayments)){ ?>
            <tr>
                <td><?= $p['name'] ?></td>
                <td class="text-right">₹ <?= number_format($p['amount']) ?></td>
                <td>
                    <?php if($p['payment_status']=="Paid"){ ?>
                        <span class="status paid">Paid</span>
                    <?php } elseif($p['payment_status']=="Rejected"){ ?>
                        <span class="status rejected">Rejected</span>
                    <?php } else { ?>
                        <span class="status pending">Pending</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</div>

<!-- CHART JS -->
<script>
new Chart(document.getElementById('paymentChart'), {
    type:'pie',
    data:{
        labels:['Paid','Pending','Rejected'],
        datasets:[{
            data:[<?= $totalPaid ?>,<?= $pendingCount ?>,<?= $rejectedCount ?>],
            backgroundColor:['#22c55e','#facc15','#ef4444']
        }]
    },
    options:{responsive:true,plugins:{legend:{position:'bottom'}}}
});

new Chart(document.getElementById('monthlyChart'), {
    type:'bar',
    data:{
        labels:[
            <?php mysqli_data_seek($monthly,0); while($m=mysqli_fetch_assoc($monthly)){ echo "'".$m['month']."',"; } ?>
        ],
        datasets:[{
            label:'₹ Collection',
            data:[
                <?php mysqli_data_seek($monthly,0); while($m=mysqli_fetch_assoc($monthly)){ echo $m['total'].","; } ?>
            ],
            backgroundColor:'#2563eb'
        }]
    },
    options:{responsive:true,scales:{y:{beginAtZero:true}}}
});
</script>

</body>
</html>
