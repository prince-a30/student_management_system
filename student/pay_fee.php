<?php
session_start();
include("sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];
$student = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM students WHERE student_id=$id")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fee</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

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


/* ===== HEADER ===== */
.header{
    background:#fff;
    padding:22px 28px;
    border-radius:16px;
    box-shadow:0 10px 22px rgba(0,0,0,.12);
}
.header h2{
    margin:0;
    color:#1e3a8a;
    font-size:22px;
    font-weight:600;
}

.pay-card{
    background:#fff;
    padding:35px;
    border-radius:20px;
    box-shadow:0 14px 30px rgba(0,0,0,.12);
    max-width:480px;
    margin:40px auto;
    text-align:center;
}

input,select,button{
    width:100%;
    padding:14px;
    border-radius:12px;
    margin-bottom:18px;
    font-size:15px;
}

button{
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:30px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="main">

<div class="header">
    <h2>💳 Pay Your Fee</h2>
</div>

<div class="pay-card">
    <h2>Hello <?= $student['name']; ?></h2>

    <input type="number" id="amount" placeholder="Enter Amount">

    <select id="mode">
        <option value="">Select Payment Mode</option>
        <option value="Cash">Cash</option>
        <option value="Online">Online</option>
    </select>

    <button onclick="handlePayment()">Pay Now</button>
</div>

</div>

<script>
function handlePayment(){
    let amount = document.getElementById("amount").value;
    let mode   = document.getElementById("mode").value;

    if(amount=="" || mode==""){
        alert("Please fill all fields");
        return;
    }

    if(mode === "Cash"){
        window.location.href =
        "payment_success.php?mode=Cash&amount=" + amount;
        return;
    }

    // ✅ RAZORPAY ONLINE PAYMENT
    var options = {
        "key": "rzp_live_SBGSBL4kqACo8p", // 🔴 YOUR REAL KEY
        "amount": amount * 100,
        "currency": "INR",
        "name": "CIMAGE College",
        "description": "Student Fee Payment",
        "handler": function (response){
            window.location.href =
            "payment_success.php?mode=Online"
            + "&amount=" + amount
            + "&payment_id=" + response.razorpay_payment_id;
        },
        "theme": { "color": "#2563eb" }
    };

    var rzp = new Razorpay(options);
    rzp.open();
}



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
