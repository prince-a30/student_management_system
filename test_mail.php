<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ===== PHPMailer Files =====
require __DIR__ . '/PHPMailer/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // ===== SMTP SETTINGS =====
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // 🔹 YOUR GMAIL ID
    $mail->Username   = 'mehtaprince078@gmail.com';

    // 🔹 PASTE GMAIL APP PASSWORD HERE (NOT normal password)
    $mail->Password   = 'tneh aftw ssnu mhfc';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // ===== MAIL CONTENT =====
    $mail->setFrom('mehtaprince078@gmail.com', 'Student ERP');
    $mail->addAddress('mehtaprince078@gmail.com'); // test receiver

    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test Mail';
    $mail->Body    = '
        <h2>PHPMailer Test Successful ✅</h2>
        <p>If you received this mail, SMTP is working perfectly.</p>
        <p><b>Student Management System</b></p>
    ';

    $mail->send();
    echo "✅ Mail sent successfully!";
} 
catch (Exception $e) {
    echo "❌ Mail Error: {$mail->ErrorInfo}";
}
