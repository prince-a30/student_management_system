<?php
session_start();
include("../config/db.php");

$msg = "";

if(!isset($_SESSION['reset_email'])){
    header("Location: forget_password.php");
    exit;
}

$email = $_SESSION['reset_email'];

if(isset($_POST['reset'])){
    $pass = $_POST['password'];
    $cpass = $_POST['cpassword'];

    if($pass !== $cpass){
        $msg = "Passwords do not match!";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            UPDATE students 
            SET password='$hash', reset_token=NULL, token_expiry=NULL 
            WHERE email='$email'
        ");

        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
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
    margin-bottom:8px;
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
    font-size:15px;
    margin-bottom:18px;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:#16a34a;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
button:hover{
    background:#15803d;
}

.msg{
    margin-top:15px;
    font-size:14px;
    color:#dc2626;
}
</style>
</head>

<body>

<div class="card">
    <h2>Reset Password</h2>
    <p>Create a new strong password for your account</p>

    <form method="post">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="cpassword" placeholder="Confirm Password" required>
        <button type="submit" name="reset">Reset Password</button>
    </form>

    <?php if($msg!=""){ ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>
</div>

</body>
</html>
