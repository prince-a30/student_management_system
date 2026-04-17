<?php
session_start();
include("../config/db.php");
include("../config/open_ai.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$aiText = "";
$success = "";

/* ===== AI GENERATE ===== */
if(isset($_POST['generate'])){
    $input = trim($_POST['idea']);

    if($input != ""){
        $prompt = "
You are an admin announcement writer for CIMAGE College.

Convert the following idea into a professional, clear, and polite
student announcement.

Keep it short and formal.

Idea:
$input
";

        $aiText = ai_generate($prompt);

        // ✅ AUTO DATE (FIX)
        $today = date("d F Y");
        $aiText =
            "**CIMAGE College Announcement**\n" .
            "**Date: $today**\n\n" .
            trim($aiText);
    }
}


/* ===== SEND ANNOUNCEMENT (FIXED) ===== */
if(isset($_POST['send'])){

    $title = "📢 Admin Announcement";
    $message = mysqli_real_escape_string($conn, trim($_POST['final_message']));
    $date = date("Y-m-d");

    // 🔐 SAFE CHECK
    $type = $_POST['announce_type'] ?? "all";

    if($type === "single" && !empty($_POST['student_id'])){
        // ✅ SELECTED STUDENT
        $sid = $_POST['student_id'];

        mysqli_query($conn,"
            INSERT INTO notifications
            (student_id,title,message,notify_date,status)
            VALUES
            ('$sid','$title','$message','$date','Unread')
        ");
    }
    else{
        // ✅ ALL STUDENTS (GLOBAL)
        mysqli_query($conn,"
            INSERT INTO notifications
            (student_id,title,message,notify_date,status)
            VALUES
            (0,'$title','$message','$date','Unread')
        ");
    }

    $success = "Announcement sent successfully!";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>AI Announcement</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:Poppins;
    background:#f4f7ff;
}
.card{
    max-width:750px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 40px rgba(0,0,0,.15);
}
h2{text-align:center;color:#1e3a8a}
textarea,select{
    width:100%;
    padding:15px;
    border-radius:14px;
    border:1px solid #ddd;
    margin-bottom:15px;
}
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:#2563eb;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:12px;
    text-align:center;
    margin-bottom:15px;
}
.back{
text-align:center;margin-top:15px}
.back a{color:#444;text-decoration:none;font-size:14px}
</style>

<script>
function toggleStudent(val){
    document.getElementById("studentBox").style.display =
        (val === "single") ? "block" : "none";
}
</script>
</head>

<body>

<div class="card">
<h2>🤖 AI Announcement Writer</h2>

<?php if($success){ ?>
<div class="success"><?= $success ?></div>
<?php } ?>

<!-- AI GENERATE -->
<form method="post">
    <textarea name="idea" placeholder="Write announcement idea..." required></textarea>
    <button name="generate">Generate with AI</button>
</form>

<?php if($aiText){ ?>
<form method="post">

    <!-- SEND TO -->
    <select name="announce_type" required onchange="toggleStudent(this.value)">
        <option value="">Send To</option>
        <option value="all">All Students</option>
        <option value="single">Selected Student</option>
    </select>

    <!-- STUDENT SELECT -->
    <div id="studentBox" style="display:none;">
        <select name="student_id">
            <option value="">Select Student</option>
            <?php
            $students = mysqli_query($conn,"SELECT student_id,name FROM students");
            while($s=mysqli_fetch_assoc($students)){
            ?>
                <option value="<?= $s['student_id'] ?>">
                    <?= $s['name'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <textarea name="final_message"><?= htmlspecialchars($aiText) ?></textarea>
    <button name="send">Send Announcement</button>
    <div class="back">
   <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</form>
<?php } ?>

</div>

</body>
</html>
