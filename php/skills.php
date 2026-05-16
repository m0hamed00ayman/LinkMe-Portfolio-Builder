<?php 
session_start();
header('content-type: application/json');
$conn = new mysqli('localhost', 'root', '', 'linkmedb');
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit;
}
$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
if ($action === 'add') {
    $skill_name = $_POST['name'] ?? '';
    if(empty($skill_name)){
        echo json_encode([
            'success' => false,
            'message' => 'Skill name is required'
        ]);
        exit;
    }
    else{
        $stmt = $conn->prepare("INSERT INTO skills (user_id , skill_name) VALUES (?,?)");
        $stmt->bind_param("is", $user_id, $skill_name);
        if($stmt->execute()){
            echo json_encode([
                'success' => true,
                'message' => 'Skill added successfully'
            ]);
        }else{
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $stmt->error
            ]);
        }
    }
}
else if($action === 'delete'){
    $skill_id = $_POST['id'] ?? '';
    if(empty($skill_id)){
        echo json_encode([
            'success' => false,
            'message' => 'Skill ID is required'
        ]);
        exit;
    }
    else{
        $stmt = $conn->prepare("DELETE FROM skills WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $skill_id, $user_id);
        if($stmt->execute()){
            echo json_encode([
                'success' => true,
                'message' => 'Skill deleted successfully'
            ]);
        }else{
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $stmt->error
            ]);
        }
    }
}
else{
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action'
    ]);
}

?>