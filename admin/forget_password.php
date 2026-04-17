<?php
include("../config/db.php");

if(isset($_POST['send'])){
    $email = $_POST['email'];

    $check = mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");
    if(mysqli_num_rows($check)==0){
        die("❌ Email not found!");
    }

    $token = bin2hex(random_bytes(50));
    $expire = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    mysqli_query($conn,"INSERT INTO password_resets(email,token,expire_at)
        VALUES('$email','$token','$expire')");

    $link = "http://localhost/student_management_system/admin/reset_password.php?token=$token";

    mail($email,"Reset Admin Password",
    "Click this link:\n$link");

    echo "✅ Reset link sent";
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Admin Email" required>
    <button name="send">Send Reset Link</button>
</form>
