 <?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");
    $admin = mysqli_fetch_assoc($res);

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION['admin']=$email;
        header("Location: dashboard.php");
        exit;
    } else {
        $error="Invalid Email or Password";
    }
}
?> 
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">

<style>
*{box-sizing:border-box;}

body{
    background:#f6f5f7;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
    font-family:'Montserrat',sans-serif;
}

.container{
    background:#fff;
    border-radius:20px;
    box-shadow:0 25px 60px rgba(0,0,0,0.35);
    position:relative;
    overflow:hidden;
    width:1000px;
    max-width:95%;
    min-height:550px;
    display:flex;
}

.form-container{
    width:50%;
    padding:70px;
}

.form-container h1{
    font-size:30px;
    margin-bottom:25px;
}

.form-container input{
    width:100%;
    padding:14px;
    margin-bottom:18px;
    border:none;
    background:#eee;
    border-radius:6px;
    font-size:15px;
}

.form-container button{
    background:#FF4B2B;
    border:none;
    color:#fff;
    padding:14px 55px;
    border-radius:30px;
    font-size:14px;
    font-weight:bold;
    cursor:pointer;
}

.overlay-container{
    width:50%;
    background:linear-gradient(to right,#FF4B2B,#FF416C);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.overlay-container h1{
    font-size:34px;
}

.overlay-container p{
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

/* -------- MOBILE RESPONSIVE -------- */
@media(max-width:768px){
    .container{
        flex-direction:column;
        min-height:auto;
    }
    .form-container,.overlay-container{
        width:100%;
        padding:40px 30px;
    }
    .overlay-container h1{
        font-size:26px;
    }
}
</style>
</head>
<body>

<div class="container">

    <div class="form-container">
        <h1>Admin Sign In</h1>

        <?php if(isset($error)){ ?>
        <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="post">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

    <div class="overlay-container">
        <div>
            <h1>Hello Admin!</h1>
            <p>Login to manage student records</p>
        </div>
    </div>

</div>

</body>
</html>
