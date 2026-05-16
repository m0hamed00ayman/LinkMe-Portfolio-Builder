<?php
session_start();
$conn = new mysqli("localhost", "root", "", "linkmedb");
if(empty($_POST['reset_code'])) {
    header ("Location: ../html/verify-reset.php?error=missing_code");
    exit();
}
if (!isset($_SESSION['reset_code']) || !isset($_SESSION['reset_email'])) {
    header ("Location: ../html/forgot-password.php?error=session_expired");
    exit();
}
if ($_POST['reset_code'] != $_SESSION['reset_code']) {
    header ("Location: ../html/verify-reset.php?error=invalid_code");
    exit();
}   
else {
    header("Location: ../html/reset-password.php");
    unset($_SESSION['reset_code']);
    exit();
}
?>