<?php
session_start();
include("sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];
$msg = "";

/* ---------- UPDATE PASSWORD ---------- */
if(isset($_POST['update_password'])){

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    // check old password
    $check = mysqli_query($conn,"SELECT password FROM students WHERE student_id=$id");
    $row = mysqli_fetch_assoc($check);

    if($row['password'] == $old){

        mysqli_query($conn,"UPDATE students SET password='$new' WHERE student_id=$id");
        $msg = "Password Updated Successfully!";

    } else {
        $msg = "Old Password is Incorrect!";
    }
}


/* ---------- UPDATE PHOTO ---------- */
if(isset($_POST['update_photo'])){
    $img = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
    $path = "uploads/".$img;

    if(move_uploaded_file($tmp,$path)){
        mysqli_query($conn,"UPDATE students SET photo='$img' WHERE student_id=$id");
        $msg = "Profile Photo Updated!";
    }
}

$student = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE student_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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


.profile-box{
    background:#fff;padding:30px;border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
    max-width:500px;margin:auto;
}
.profile-box img{
    width:130px;height:130px;border-radius:50%;
    object-fit:cover;margin-bottom:15px;
}
input,button{
    width:100%;padding:12px;border-radius:8px;
    border:1px solid #ddd;margin:10px 0;
}
button{
    background:#2563eb;color:#fff;border:none;font-weight:600;
}

.msg{background:#e0f2fe;padding:10px;border-radius:8px;color:#0369a1;}

@media(max-width:700px){
    .sidebar{
        width:100%;height:auto;position:fixed;
        bottom:0;top:auto;display:flex;
        justify-content:space-around;border-radius:20px 20px 0 0;
    }
    .sidebar h2{display:none;}
    .sidebar a{flex-direction:column;font-size:13px;margin:0;}
    .main{margin-left:0;margin-bottom:120px;padding:20px;}
}
</style>
</head>

<body>



<div class="main">

<div class="profile-box">
    <h2>Welcome <?php echo $student['name']; ?> 👋</h2>

    <img src="uploads/<?php echo $student['photo'] ?: 'default.png'; ?>">

    <?php if($msg!=""){ echo "<div class='msg'>$msg</div>"; } ?>

    <!-- UPDATE PHOTO -->
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="photo" accept="image/*" required>
        <button name="update_photo">Update Photo</button>
    </form>

    <hr>

    <!-- UPDATE PASSWORD -->
    <form method="post">
        <input type="password" name="old_password" placeholder="Old Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <button name="update_password">Change Password</button>
    </form>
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
