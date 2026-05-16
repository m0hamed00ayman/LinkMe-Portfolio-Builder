<?php
session_start();
$conn = new mysqli("localhost", "root", "", "linkmedb");
$_email = $_SESSION['reset_email'];
$password = $_POST['password1'];
$_confirm_password = $_POST['confirm_password'];
if (empty($password) || empty($_confirm_password)) {
    header("Location: ../html/reset-password.php?error=fill_fields");
    exit();
}
if ($password !== $_confirm_password) {
    header("Location: ../html/reset-password.php?error=password_mismatch");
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
            header("Location: ../html/reset-password.php?error=weak_password");
            exit();
        }
    }
}else{
    header("Location: ../html/reset-password.php?error=weak_password");
    exit();
}
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hashed_password, $_email);
if ($stmt->execute()) {
    unset($_SESSION['reset_code']);
    unset($_SESSION['reset_email']);
    header("Location: ../html/Login.php?message=password_updated");
    exit();
} else {
    header("Location: ../html/reset-password.php?error=update_failed");
    exit();
}
?>