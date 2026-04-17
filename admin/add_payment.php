<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit_payment'])){
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $mode = $_POST['payment_mode'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    // Insert payment
    mysqli_query($conn,"INSERT INTO payments(student_id,amount,payment_mode,payment_status,payment_date)
    VALUES('$student_id','$amount','$mode','$status','$date')");

    // 🔔 ADD NOTIFICATION IF PAYMENT IS PENDING
    if($status == 'Pending'){
        mysqli_query($conn,"
            INSERT INTO notifications(student_id,title,message,notify_date)
            VALUES(
                '$student_id',
                'Fee Pending',
                'Your fee is still pending. Please pay as soon as possible.',
                NOW()
            )
        ");
    }

    $success="Payment Added Successfully!";
}

$students = mysqli_query($conn,"SELECT student_id,name FROM students");
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Payment</title>
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
<style>
body{
background: linear-gradient(135deg,#667eea,#764ba2);
font-family: Montserrat;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.card{
background:#fff;
border-radius:20px;
box-shadow:0 25px 60px rgba(0,0,0,0.4);
padding:40px;
width:420px;
}
h2{text-align:center;margin-bottom:20px}
input,select{
width:100%;
padding:14px;
border-radius:10px;
border:none;
background:#f1f1f1;
margin-bottom:15px;
font-size:15px;
}
button{
width:100%;
padding:14px;
border:none;
border-radius:30px;
background:linear-gradient(to right,#FF4B2B,#FF416C);
color:#fff;
font-size:15px;
font-weight:bold;
cursor:pointer;
}
.success{
background:#d4edda;
padding:10px;
color:#155724;
border-radius:8px;
text-align:center;
margin-bottom:15px;
}
.back{
text-align:center;margin-top:15px}
.back a{color:#444;text-decoration:none;font-size:14px}
</style>
</head>
<body>

<div class="card">
<h2>Add Fee Payment</h2>

<?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

<form method="post">
<select name="student_id" required>
<option value="">Select Student</option>
<?php while($s=mysqli_fetch_assoc($students)){ ?>
<option value="<?php echo $s['student_id']; ?>"><?php echo $s['name']; ?></option>
<?php } ?>
</select>

<input type="number" name="amount" placeholder="Enter Amount" required>

<select name="payment_mode">
<option>Cash</option>
<option>Online</option>
</select>

<select name="status">
<option value="Paid">Paid</option>
<option value="Pending">Pending</option>
<option value="Pending">Rejected</option>

</select>

<button name="submit_payment">Submit Payment</button>
</form>

<div class="back">
   <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</div>

</body>
</html>
