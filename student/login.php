<?php
session_start();
include("../config/db.php");

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔐 FETCH USER BY EMAIL ONLY
    $res = mysqli_query($conn,"SELECT * FROM students WHERE email='$email'");

    if(mysqli_num_rows($res) == 1){
        $row = mysqli_fetch_assoc($res);

        // 🔐 VERIFY HASHED PASSWORD
        if(password_verify($password, $row['password'])){
            $_SESSION['student_id'] = $row['student_id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid Email or Password!";
        }
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">

<style>
*{box-sizing:border-box;}

body{
    margin:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Montserrat',sans-serif;
    background:linear-gradient(135deg,#1d4ed8,#9333ea,#ec4899);
    background-size:400% 400%;
    animation:bgmove 12s ease infinite;
}

@keyframes bgmove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.login-box{
    width:90%;
    max-width:900px;
    min-height:480px;
    background:#fff;
    border-radius:14px;
    display:flex;
    box-shadow:0 25px 60px rgba(0,0,0,0.35);
    overflow:hidden;
}

.left, .right{
    width:50%;
    padding:60px;
}

.left h2{
    font-size:32px;
    margin-bottom:25px;
}

.left input{
    width:100%;
    padding:14px;
    margin-bottom:18px;
    border:none;
    background:#eee;
    border-radius:6px;
    font-size:16px;
}

.left button{
    background:#1d72f3;
    border:none;
    color:#fff;
    padding:12px 40px;
    border-radius:25px;
    font-size:14px;
    font-weight:bold;
    cursor:pointer;
}

.right{
    background:linear-gradient(to right,#1d72f3,#3b9cff);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.right h1{
    font-size:34px;
}

.right p{
    font-size:15px;
    margin-top:10px;
}

.error{
    background:#ffdddd;
    color:red;
    padding:10px;
    border-radius:6px;
    margin-bottom:10px;
}

@media(max-width:768px){
    .login-box{flex-direction:column;}
    .left, .right{width:100%;padding:40px 30px;}
    .right h1{font-size:26px;}
}
</style>
</head>

<body>

<div class="login-box">
    <div class="left">
        <h2>Student Sign In</h2>

        <?php if($error!=""){ ?>
        <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="post">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login</button>
            <a href="forget_password.php" style="text-decoration:none;color:#1d72f3;font-size:14px;">
                Forgot Password?
            </a>
        </form>
    </div>

    <div class="right">
        <h1>Hello Student!</h1>
        <p>Login to view your course, fees and profile details</p>
    </div>
</div>

</body>
</html>
