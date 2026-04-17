<?php
session_start();
include("../config/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/PHPMailer-master/src/Exception.php';
require __DIR__ . '/../PHPMailer/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/PHPMailer-master/src/SMTP.php';

$msg = "";

if(isset($_POST['send_otp'])){
    $email = $_POST['email'];

    $res = mysqli_query($conn,"SELECT * FROM students WHERE email='$email'");
    if(mysqli_num_rows($res)==1){

        $otp = rand(100000,999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        mysqli_query($conn,"
            UPDATE students 
            SET reset_token='$otp', token_expiry='$expiry' 
            WHERE email='$email'
        ");

        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mehtaprince078@gmail.com';
            $mail->Password = 'tneh aftw ssnu mhfc';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('mehtaprince078@gmail.com','Campus Portal');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "
                <h2>Password Reset</h2>
                <p>Your OTP is:</p>
                <h1>$otp</h1>
                <p>OTP valid for 10 minutes only</p>
            ";

            $mail->send();

            $_SESSION['reset_email'] = $email;
            header("Location: verify_otp.php");
            exit;

        }catch(Exception $e){
            $msg = "Mail Error!";
        }

    } else {
        $msg = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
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
    font-size:15px;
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
button:hover{
    background:#1d4ed8;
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
    <h2>Forgot Password</h2>
    <p>Enter your registered email to receive OTP</p>

    <form method="post">
        <input type="email" name="email" placeholder="Registered Email" required>
        <button type="submit" name="send_otp">Send OTP</button>
    </form>

    <?php if($msg!=""){ ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>
</div>

</body>
</html>
