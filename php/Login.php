<?php
session_start();
$conn = new mysqli("localhost", "root", "", "linkmedb");

if ($_SERVER["REQUEST_METHOD"] == "POST") { // التأكد أن الطلب POST
    if (empty($_POST['email']) || empty($_POST['password'])) {
        header("Location: ../html/Login.php?error=fill_fields");
        exit();
    }
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id ,password,name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $name);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_email'] = $email; 
            $_SESSION['name']=$name;         
            $_SESSION['user_id'] = $id;
            header("Location: ../html/dashboard.php");
            exit(); 
        } else {
            header("Location: ../html/Login.php?error=incorrect_password");
            exit();
        }
    } else {
        header("Location: ../html/Login.php?error=no_account");
        exit();
    }
}
?>
