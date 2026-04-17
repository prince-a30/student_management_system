<?php
include("../config/db.php");

$token = $_GET['token'];

$check = mysqli_query($conn,"SELECT * FROM password_resets 
WHERE token='$token' AND expire_at >= NOW()");

if(mysqli_num_rows($check)==0){
    die("❌ Invalid or expired link");
}

if(isset($_POST['reset'])){
    $new = $_POST['new_pass'];
    $row = mysqli_fetch_assoc($check);
    $email = $row['email'];

    mysqli_query($conn,"UPDATE admins SET password='$new' WHERE email='$email'");
    mysqli_query($conn,"DELETE FROM password_resets WHERE email='$email'");

    echo "✅ Admin Password Updated";
}
?>

<form method="post">
    <input type="password" name="new_pass" placeholder="New Password">
    <button name="reset">Reset Password</button>
</form>
