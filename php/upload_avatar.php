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
$user_id = $_SESSION['user_id'];
if(!isset($_FILES['avatar'])){
    echo json_encode([
        'status' => 'error',
        'message' => 'no file uploaded'
    ]);
    exit;
}
$avatar = $_FILES['avatar'];
$extension = strtolower(pathinfo($avatar['name'], PATHINFO_EXTENSION));
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
if(!in_array($extension, $allowed_extensions)){
    echo json_encode([
        'status' => 'error',
        'message' => 'invalid file type'
    ]);
    exit;
}
$base_dir ="../images/avatars/";
if(!is_dir($base_dir)){
    mkdir($base_dir, 0755, true);
}
$user_dir = $base_dir . "user_" . $user_id . "/";
if(!is_dir($user_dir)){
    mkdir($user_dir, 0755, true);
}

$old_files =glob($user_dir . "*");
foreach( $old_files as $old_file){   
    if(is_file($old_file)){
        unlink($old_file);
    }}
$new_filename = "avatar_" . $user_id . "_" . time() . "." . $extension;
$destination = $user_dir . $new_filename;
$db_path = "/Link_Me/images/avatars/user_" . $user_id . "/" . $new_filename;
if(move_uploaded_file($avatar['tmp_name'] , $destination)){
    $stmt = $conn->prepare("UPDATE profiles SET avatar = ? WHERE user_id = ?");
    $stmt->bind_param("si", $db_path, $user_id);
    if($stmt->execute()){
        echo json_encode([
            'status' => 'success',
            'message' => 'avatar uploaded successfully',
            'avatar' => $db_path       ]);
    }else{
        echo json_encode([
            'status' => 'error',
            'message' => 'database error'
        ]);
    }
}

else{
    echo json_encode([
        'status' => 'error',
        'message' => 'file upload failed'
    ]);
}

?>