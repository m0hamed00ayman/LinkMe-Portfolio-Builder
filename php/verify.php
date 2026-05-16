<?php
session_start();
$conn = new mysqli("localhost", "root", "", "linkmedb");
if(empty($_POST['verification_code'])) {
    header ("Location: ../html/Verify.php?error=missing_code");
    exit();
}
if (!isset($_SESSION['temp_user'])) {
    header ("Location: ../html/SignUp.php?error=session_expired");
    exit();
}
if ($_POST['verification_code'] != $_SESSION['temp_user']['code']) {
    header ("Location: ../html/Verify.php?error=invalid_code");
    exit();
}   
else {
    $_firstname = $_SESSION['temp_user']['firstname'];
    $_email = $_SESSION['temp_user']['email'];
    $_password = $_SESSION['temp_user']['password'];
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_firstname, $_email, $_password);
    $stmt->execute();
    $stmt->close();
    unset($_SESSION['temp_user']);
    header("Location: ../html/Login.php");
    exit();
}
?>