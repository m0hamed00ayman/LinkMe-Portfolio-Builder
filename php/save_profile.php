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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT * FROM profiles WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();

    $stmt_user = $conn->prepare("SELECT * FROM users WHERE id = ?"); 
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $user = $stmt_user->get_result()->fetch_assoc();

    // 3. جلب بيانات المشاريع
    $stmt_proj = $conn->prepare("SELECT * FROM projects WHERE user_id = ?");
    $stmt_proj->bind_param("i", $user_id);
    $stmt_proj->execute();
    $projects = $stmt_proj->get_result()->fetch_all(MYSQLI_ASSOC);

    // 4. جلب المهارات
    $stmt_skills = $conn->prepare("SELECT * FROM skills WHERE user_id = ?");
    $stmt_skills->bind_param("i", $user_id);
    $stmt_skills->execute();
    $skills = $stmt_skills->get_result()->fetch_all(MYSQLI_ASSOC);

    // 5. جلب روابط السوشيال ميديا
    $stmt_socials = $conn->prepare("SELECT * FROM social_links WHERE user_id = ?");
    $stmt_socials->bind_param("i", $user_id);
    $stmt_socials->execute();
    $socials = $stmt_socials->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt_views = $conn->prepare("SELECT viewed_at FROM portfolio_views WHERE user_id = ?");
    $stmt_views->bind_param("i", $user_id);
    $stmt_views->execute();
    $views_result = $stmt_views->get_result();
    $views = [];
    while ($row = $views_result->fetch_assoc()) {
        $views[] = $row['viewed_at'];
    }
    $last_view = end($views) ?: null;
    echo json_encode([
        "success"  => true,
        "profile"  => $profile,
        "user"     => $user,
        "projects" => $projects,
        "skills"   => $skills,
        "socials"  => $socials,
        "views"    => $views,   
        "last_view" => $last_view
    ]);
    exit();
}

// --- جزء حفظ البيانات (POST) ---
$full_name    = $_POST['full_name'] ?? '';
$job_title    = $_POST['job_title'] ?? '';
$bio          = $_POST['bio'] ?? '';
$location     = $_POST['location'] ?? '';
$public_email = $_POST['email_pub'] ?? ''; 
$phone        = $_POST['phone'] ?? '';
$website      = $_POST['website'] ?? '';

$check = $conn->prepare("SELECT id FROM profiles WHERE user_id = ?");

// لو فيه خطأ في الـ SQL يرجعهولنا نفهمه بدل ما يعلق
if (!$check) {
    echo json_encode(["success" => false, "message" => "SQL Error: " . $conn->error]);
    exit();
}

$check->bind_param("i", $user_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // تحديث بيانات موجودة
    $stmt = $conn->prepare("
        UPDATE profiles
        SET full_name=?, job_title=?, bio=?, location=?, public_email=?, phone=?, website=?
        WHERE user_id=?
    ");
    $stmt->bind_param("sssssssi", $full_name, $job_title, $bio, $location, $public_email, $phone, $website, $user_id);
} else {
    // إضافة بيانات جديدة
    $stmt = $conn->prepare("
        INSERT INTO profiles (user_id, full_name, job_title, bio, location, public_email, phone, website)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isssssss", $user_id, $full_name, $job_title, $bio, $location, $public_email, $phone, $website);
}

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Profile saved successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error saving data: " . $stmt->error
    ]);
}
?>