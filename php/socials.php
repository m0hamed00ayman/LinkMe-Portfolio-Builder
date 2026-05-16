<?php
session_start();
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "linkmedb");
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit();
}
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);
    exit();
}
$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
if ($action === 'save_socials') {
    $platform = $_POST['platform'] ?? [];
    $url = $_POST['url'] ?? [];

    $del_stmt = $conn->prepare("DELETE FROM social_links WHERE user_id = ?");
    $del_stmt->bind_param("i", $user_id);
    $del_stmt->execute();
    
    if (empty($platform) || empty($url)) {
        echo json_encode([
            "success" => true,
            "message" => "Platform and URL are required"
        ]);
        exit();
    }
    if(!empty($platform) && !empty($url)){
        $insert_stmt = $conn->prepare("INSERT INTO social_links (user_id, platform, url) VALUES (?, ?, ?)");
        foreach ($platform as $index => $plat) {
            $url_val = $url[$index] ?? '';
            if (!empty($plat) && !empty($url_val)) {
                $insert_stmt->bind_param("iss", $user_id, $plat, $url_val);
                $insert_stmt->execute();
            }
        }
        echo json_encode([
            "success" => true,
            "message" => "Social links updated successfully"
        ]);
    }
}  
else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid action"
    ]);
}
?>