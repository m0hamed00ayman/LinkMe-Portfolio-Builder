<?php
session_start();
$email = $_POST['email'] ;
$conn = new mysqli("localhost", "root", "", "linkmedb");
if(empty($email)) {
    header("Location: ../html/forgot-password.php?error=fill_fields");
    exit();
}

$stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0 ){
    header ("Location: ../html/forgot-password.php?error=no_account");
    exit();
}

$stmt->close(); 

$stmt = $conn->prepare("SELECT email, name FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$email = $user['email'];
$name = $user['name'];
$code = rand(100000, 999999);
$_SESSION['reset_code'] = $code;
$_SESSION['reset_email'] = $email;
// Send reset code email


require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
$mail=new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host='smtp.gmail.com';
    $mail->SMTPAuth=true;
    $mail->Username='your email';
    $mail->Password='your password';
    $mail->SMTPSecure='tls';
    $mail->Port=587;
    $mail->setFrom('your email', 'Link ME');
    $mail->addAddress($email , $name);
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset for Link ME';
    $mail->Body = '
<div style="background-color: #f4f7f6; padding: 40px; font-family: sans-serif;">
    <div style="max-width: 500px; margin: 0 auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div style="background-color: #8ab2d6; padding: 30px; text-align: center;">
            <h1 style="color: white; margin: 0; font-size: 28px;">Link ME</h1>
        </div>
        <div style="padding: 40px; text-align: center;">
            <h2 style="color: #333; margin-top: 0;">Password Reset Request</h2>
            <p style="color: #666; font-size: 16px;">We received a request to reset your password. Please use the verification code below to set a new password:</p>
            
            <div style="margin: 30px 0; padding: 20px; background-color: #f9f9f9; border: 2px dashed #8ab2d6; border-radius: 10px;">
                <span style="font-size: 32px; font-weight: bold; color: #2b5d8c; letter-spacing: 10px;">' . $code . '</span>
            </div>
            
            <p style="color: #999; font-size: 12px; line-height: 1.5;">If you did not request a password reset, please ignore this email. Your account is safe and your password will not be changed.</p>
        </div>
        <div style="background-color: #eee; padding: 20px; text-align: center; color: #777; font-size: 12px;">
            © 2026 Link ME Portfolio Builder
        </div>
    </div>
</div>';
    $mail->AltBody = 'Your verification code is: ' . $code;
    $mail->send();
    header("Location: ../html/verify-reset.php");
    exit();
    
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

?>
