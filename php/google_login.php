<?php
require __DIR__ . '/../vendor/autoload.php';

$client = new Google_Client();

$client->setClientId('google-client-id.apps.googleusercontent.com');
$client->setClientSecret('google-client-secret');
$client->setRedirectUri('http://localhost/Link_Me/php/google_callback.php');

$client->addScope('email');
$client->addScope('profile');
$client->setPrompt('select_account');

$login_url=$client->createAuthUrl();

header('Location: ' . filter_var($login_url , FILTER_SANITIZE_URL));

?>