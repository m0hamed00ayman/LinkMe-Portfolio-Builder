<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: ../html/Login.html");
    exit();
}

include("../html/Home.html");
?>