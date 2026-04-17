<?php
session_start();
include("sidebar.php");
include("../config/db.php");
include("../config/open_ai.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];

/* ================= STUDENT INFO ================= */
$student = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT name, course FROM students WHERE student_id=$id")
);

/* ================= ATTENDANCE ================= */
$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS t FROM attendance WHERE student_id=$id"
))['t'];

$present = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS p FROM attendance WHERE student_id=$id AND status='Present'"
))['p'];

$attendance = ($total > 0) ? round(($present / $total) * 100) : 0;

/* ================= FEE STATUS ================= */
$feeRow = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT payment_status 
    FROM payments 
    WHERE student_id=$id 
    ORDER BY payment_id DESC 
    LIMIT 1
"));
$feeStatus = $feeRow['payment_status'] ?? "No record";

/* ================= UNREAD NOTIFICATIONS ================= */
$notify = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total 
    FROM notifications 
    WHERE student_id=$id AND status='Unread'
"))['total'];

$reply = "";

/* ================= AI ASK ================= */
if(isset($_POST['ask_ai'])){
    $question = trim($_POST['question']);

    if($question !== ""){

        // 🔥 IMPORTANT CONTEXT (THIS FIXES EVERYTHING)
        $context = "
You are an AI Student Assistant of a College ERP System.

Student Details:
Name: {$student['name']}
Course: {$student['course']}
Attendance Percentage: {$attendance}%
Fee Status: {$feeStatus}
Unread Notifications: {$notify}

Rules:
- NEVER say you don't have access to student data
- NEVER redirect to admin or office
- Answer strictly using the above data
- Be friendly and clear

Student Question:
{$question}
";

        $reply = ai_generate($context);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>AI Assistant</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
.chat-card{
    max-width:750px;
    margin:auto;
    background:#fff;
    border-radius:22px;
    box-shadow:0 18px 40px rgba(0,0,0,.15);
    padding:30px;
}
.chat-card h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}
textarea{
    width:100%;
    height:120px;
    border-radius:14px;
    padding:15px;
    border:1px solid #ddd;
    font-size:15px;
}
button{
    width:100%;
    margin-top:15px;
    background:#2563eb;
    color:#fff;
    border:none;
    padding:14px;
    border-radius:30px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
button:hover{
    background:#1d4ed8;
}
.response{
    margin-top:25px;
    background:#eef2ff;
    padding:22px;
    border-radius:16px;
    white-space:pre-wrap;
    font-size:15px;
    line-height:1.6;
}
</style>
</head>

<body>

<div class="main">
<div class="chat-card">

<h2>🤖 AI Student Assistant</h2>

<form method="post">
    <textarea name="question" placeholder="Ask about fee, attendance, notifications, course..." required></textarea>
    <button name="ask_ai">Ask AI</button>
</form>

<?php if($reply){ ?>
<div class="response">
    <b>AI Reply:</b><br><br>
    <?= htmlspecialchars($reply) ?>
</div>
<?php } ?>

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
