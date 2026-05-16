<?php
session_start();
$conn = new mysqli("localhost", "root", "", "linkmedb");
if(empty($_POST['firstName']) || empty($_POST['email']) || empty($_POST['password1']) || empty($_POST['password2'])) {
    header("Location: ../html/Signup.php?error=fill_fields");
    exit();
}
if (!preg_match("/^[a-zA-Z]+(?: [a-zA-Z]+)*$/", $_POST['firstName'])) {
    header("Location: ../html/Signup.php?error=invalid_name");
    exit();
}
elseif(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    header("Location: ../html/Signup.php?error=invalid_email");
    exit();
}
elseif($_POST['password1'] !== $_POST['password2']) {
    header("Location: ../html/Signup.php?error=password_mismatch");
    exit();
}
elseif(strlen($_POST['password1']) < 8) {
    header("Location: ../html/Signup.php?error=weak_password");
    exit();
}
if (strlen($_POST['password1']) >= 8) {
    if(isset($_POST['password1'])){
        $password=$_POST['password1'];
        $score = 1;
        $has_uppercase = false;
        $has_lowercase = false;
        $has_digit = false;
        if (strlen($password) >= 8) {$score++;}
        for ($i=0; $i < strlen($password); $i++) {
            if (ctype_upper($password[$i])) {
                $has_uppercase = true;
            } elseif (ctype_lower($password[$i])) {
                $has_lowercase = true;
            } elseif (ctype_digit($password[$i])) {
                $has_digit = true;
            }
        }
        if ($has_uppercase) {
                $score++;
            }
        if ($has_lowercase) {
            $score++;
        }
        if ($has_digit) {
            $score++;
        }
        if (strpbrk($password, '!@#$%^&*()_+-=[]{}|;:,.<>?')) {
        $score++;}
        if ($score < 4) {
            header("Location: ../html/Signup.php?error=weak_password");
            exit();
        }
    }
}else{
    header("Location: ../html/Signup.php?error=weak_password");
    exit();
}
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows>0 ){
    header ("Location: ../html/Signup.php?error=email_exists");
    exit();
}



$_firstname = $_POST['firstName'];
$_email = $_POST['email'];
$_password = password_hash($_POST['password1'], PASSWORD_DEFAULT);
$code = rand(100000, 999999);
$_SESSION['temp_user'] = [
'firstname' => $_firstname,
'email'     => $_email,
'password'  => $_password,
'code'      => $code
];



require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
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
    $mail->addAddress($_email, $_firstname . ' ' . $_lastname);
    $mail->isHTML(true);
    $mail->Subject = 'Email Verification for Link ME';
    $mail->Body = '
<div style="background-color: #f4f7f6; padding: 40px; font-family: sans-serif;">
    <div style="max-width: 500px; margin: 0 auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div style="background-color: #8ab2d6; padding: 30px; text-align: center;">
            <h1 style="color: white; margin: 0; font-size: 28px;">Link ME</h1>
        </div>
        <div style="padding: 40px; text-align: center;">
            <h2 style="color: #333; margin-top: 0;">Account Verification</h2>
            <p style="color: #666; font-size: 16px;">Thank you for joining us. Please use the verification code below to complete your registration:</p>
            
            <div style="margin: 30px 0; padding: 20px; background-color: #f9f9f9; border: 2px dashed #8ab2d6; border-radius: 10px;">
                <span style="font-size: 32px; font-weight: bold; color: #2b5d8c; letter-spacing: 10px;">' . $code . '</span>
            </div>
            
            <p style="color: #999; font-size: 12px;">If you did not request this code, please ignore this email.</p>
        </div>
        <div style="background-color: #eee; padding: 20px; text-align: center; color: #777; font-size: 12px;">
            © 2026 Link ME Portfolio Builder
        </div>
    </div>
</div>';

$mail->AltBody = 'Your verification code is: ' . $code;

    $mail->send();
    header("Location: ../html/Verify.php");
    exit();
    
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

?>