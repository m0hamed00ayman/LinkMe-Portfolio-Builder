<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';

$conn=new mysqli('localhost', 'root', '', 'linkmedb');

$client = new Google_Client();

$client->setClientId('google-client-id.apps.googleusercontent.com');
$client->setClientSecret('google-client-secret');
$client->setRedirectUri('http://localhost/Link_Me/php/google_callback.php');

if (isset($_GET['code'])){
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    $oauth = new Google_Service_Oauth2($client);
    $user = $oauth->userinfo->get();
    $email = $user->email;
    $name = $user->name;

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 0){
        $random_pass=password_hash(rand(), PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (email, name, password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $email, $name, $random_pass);
        $stmt->execute();
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
    }
    else{
        $row= $result->fetch_assoc();
        $user_id = $row['id'];
        $_SESSION['user_id'] = $user_id;
    }
    $_SESSION['user_email'] = $email;
    $_SESSION['name'] = $name;
    
    header("Location: ../html/dashboard.php");
    exit();




}
?>