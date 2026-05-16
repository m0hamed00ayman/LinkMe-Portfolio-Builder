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
    $title=$_POST['title'] ?? '';
    $description=$_POST['description'] ?? '';
    $tags=$_POST['tags'] ?? '';
    $project_url = $_POST['project_url'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    if (empty($title) ){
        echo json_encode([
            'success' => false,
            'message' => 'title is required'
        ]);
        exit;
    }
    $db_img_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($extension, $allowed_extensions)) {
            $base_dir = "../images/projects/";
            if (!is_dir($base_dir)) {
                mkdir($base_dir, 0755, true);
            }
            $user_dir = $base_dir . "user_" . $user_id . "/";
            if (!is_dir($user_dir)) {
                mkdir($user_dir, 0755, true);
            }

            $new_filename = "project_" . time() . rand(1000, 9999) . "." . $extension;
            $target_file = $user_dir . $new_filename;
            $db_img_path = "/Link_Me/images/projects/user_" . $user_id . "/" . $new_filename;
            move_uploaded_file($file['tmp_name'], $target_file);
        }
    }
    $stmt = $conn->prepare("INSERT INTO projects (user_id, title, description, tags, project_url, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $user_id, $title, $description, $tags, $project_url, $db_img_path, $is_featured);
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Project added successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $stmt->error
        ]);}
}  
elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    if($stmt->execute()){
        echo json_encode([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);
    } 
    else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $stmt->error
        ]);
    }

    }
elseif ($action === 'edit') {
    $id = $_POST['id'] ?? 0;
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $project_url = $_POST['project_url'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($title) || empty($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'title is required'
        ]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, tags=?, project_url=?, is_featured=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssssiii", $title, $description, $tags, $project_url, $is_featured, $id, $user_id);

    if ($stmt->execute()) {
        $message = 'Project updated successfully';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($extension, $allowed_extensions)) {
                $base_dir = "../images/projects/";
                if (!is_dir($base_dir)) {
                    mkdir($base_dir, 0755, true);
                }
                $user_dir = $base_dir . "user_" . $user_id . "/";
                if (!is_dir($user_dir)) {
                    mkdir($user_dir, 0755, true);
                }

                $new_filename = "project_" . time() . rand(1000, 9999) . "." . $extension;
                $target_file = $user_dir . $new_filename;
                $db_img_path = "/Link_Me/images/projects/user_" . $user_id . "/" . $new_filename;

                if (move_uploaded_file($file['tmp_name'], $target_file)) {
                    $img_smt = $conn->prepare("UPDATE projects SET image=? WHERE id=? AND user_id=?");
                    $img_smt->bind_param("sii", $db_img_path, $id, $user_id);
                    
                    if ($img_smt->execute()) {
                        $message .= ' and image updated successfully';
                        // تم مسح جملة الـ echo من هنا عشان متتكررش
                    } else {
                        $message .= ' but image update failed: ' . $img_smt->error;
                    }
                }
            }
        }
        
        // دي الجملة الوحيدة اللي هتبعت الرد للجافاسكريبت
        echo json_encode([
            'success' => true, 
            'message' => $message
        ]);

    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $stmt->error
        ]);
    }
}
elseif ($action === 'deleteProjectPhoto') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("SELECT image FROM projects WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_path = __DIR__ . "/.." . $row['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        $update_stmt = $conn->prepare("UPDATE projects SET image='' WHERE id=? AND user_id=?");
        $update_stmt->bind_param("ii", $id, $user_id);
        if ($update_stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Project photo deleted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $update_stmt->error
            ]);}
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Project not found'
        ]);}
}


?>