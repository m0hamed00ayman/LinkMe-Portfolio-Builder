<?php
//destroy session on logout ._.
session_start();
$action = $_POST['action'] ?? '';
if($action === 'logout'){
    session_destroy();
    header("Location: ../html/Login.php");
    exit();
}
?>