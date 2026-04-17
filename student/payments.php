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
    SELECT * FROM payments 
    WHERE student_id=$id 
    ORDER BY payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment History</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- SAME FONT AS DASHBOARD -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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


/* ===== CARD ===== */
.card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* ===== TABLE ===== */
.table-wrapper{overflow-x:auto;}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th{
    background:#2563eb;
    color:#fff;
    padding:14px;
    text-align:left;
    font-size:14px;
}
td{
    padding:14px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

.badge-paid{
    color:#16a34a;
    font-weight:600;
}
.badge-pending{
    color:#dc2626;
    font-weight:600;
}

.btn-receipt{
    background:#2563eb;
    color:#fff;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
}
.btn-receipt:hover{
    background:#1e40af;
}

/* ===== RESPONSIVE (SAME AS DASHBOARD) ===== */
@media(max-width:700px){
    .sidebar{
        width:100%;
        height:auto;
        position:fixed;
        bottom:0;
        top:auto;
        display:flex;
        justify-content:space-around;
        border-radius:20px 20px 0 0;
        padding:12px 8px;
    }
    .sidebar h2{display:none;}
    .sidebar a{
        font-size:12px;
        flex-direction:column;
        gap:4px;
        margin:0;
        padding:8px;
    }
    
    th,td{
        font-size:12px;
        padding:10px;
    }
}
</style>
</head>

<body>



<!-- ===== MAIN ===== -->
<div class="main">

<div class="card">
    <h2>💳 My Fee Payments</h2>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Date</th>
                <th>Amount</th>
                <th>Mode</th>
                <th>Status</th>
                <th>Receipt</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($res)){ ?>
            <tr>
                <td><?php echo $row['payment_date']; ?></td>
                <td>₹ <?php echo $row['amount']; ?></td>
                <td><?php echo $row['payment_mode']; ?></td>
                <td class="<?php echo ($row['payment_status']=="Paid")?'badge-paid':'badge-pending'; ?>">
                    <?php echo $row['payment_status']; ?>
                </td>
                <td>
                    <?php if($row['payment_status']=="Paid"){ ?>
                        <a class="btn-receipt" href="receipt.php?id=<?php echo $row['payment_id']; ?>">Download</a>
                    <?php } else { echo "-"; } ?>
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
