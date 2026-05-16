<?php
session_start();
header('content-type: application/json');
$conn =new mysqli('localhost','root','','linkmedb');
if(!isset($_SESSION['user_id'])){
    echo json_encode([
        'status' => 'error',
        'message' => 'unauthorized'
    ]);
    exit;
}
$user_dir="../images/avatars/user_" . $_SESSION['user_id'] . "/";
$old_files =glob($user_dir . "*");
foreach( $old_files as $old_file){   
    if(is_file($old_file)){
        unlink($old_file);
    }}
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE profiles SET avatar = '' WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
if($stmt->execute()){
    echo json_encode([
        'status' => 'success',
        'message' => 'Avatar removed successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to remove avatar'
    ]);
}
?>