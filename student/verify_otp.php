<?php
session_start();
include("../config/db.php");

$msg = "";

if (!isset($_SESSION['reset_email'])) {
    header("Location: forget_password.php");
    exit;
}

$email = $_SESSION['reset_email'];

/* VERIFY OTP */
if (isset($_POST['verify'])) {

    $user_otp = trim($_POST['otp']);

    $res = mysqli_query($conn,"SELECT reset_token, token_expiry FROM students WHERE email='$email'");
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        if ($row['reset_token'] == $user_otp && time() <= strtotime($row['token_expiry'])) {
            header("Location: reset_password.php");
            exit;
        } else {
            $msg = "Invalid or Expired OTP!";
        }
    } else {
        $msg = "Something went wrong!";
    }
}

/* RESEND OTP */
if(isset($_POST['resend'])){
    $otp = rand(100000,999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    mysqli_query($conn,"
        UPDATE students 
        SET reset_token='$otp', token_expiry='$expiry' 
        WHERE email='$email'
    ");

    // Send mail using PHP mailer (already configured in forget password)
    // Simple message here
    mail($email,"Resend OTP","Your new OTP is: $otp");

    $msg = "New OTP sent to your email!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    background:#fff;
    padding:35px 30px;
    border-radius:20px;
    width:100%;
    max-width:380px;
    box-shadow:0 20px 45px rgba(0,0,0,.25);
    text-align:center;
}

.card h2{
    margin-bottom:10px;
    color:#1e3a8a;
    font-weight:600;
}

.card p{
    font-size:14px;
    color:#64748b;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:16px;
    text-align:center;
    letter-spacing:4px;
    margin-bottom:20px;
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
button:hover{background:#1d4ed8}

.resend-btn{
    background:transparent;
    color:#2563eb;
    border:2px solid #2563eb;
    margin-top:12px;
}
.resend-btn:hover{
    background:#2563eb;
    color:#fff;
}

.msg{
    margin-top:15px;
    font-size:14px;
    color:#dc2626;
}
.success{color:#16a34a}
</style>
</head>

<body>

<div class="card">
    <h2>Verify OTP</h2>
    <p>Enter the OTP sent to your email</p>

    <form method="post">
        <input type="number" name="otp" placeholder="••••••" required>
        <button type="submit" name="verify">Verify OTP</button>
    </form>

    <form method="post">
        <button type="submit" name="resend" class="resend-btn">Resend OTP</button>
    </form>

    <?php if($msg!=""){ ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>
</div>

</body>
</html>
