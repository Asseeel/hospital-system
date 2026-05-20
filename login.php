<?php
session_start();
require_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $username;
        echo json_encode(["status" => "success", "message" => "تم تسجيل الدخول"]);
    } else {
        echo json_encode(["status" => "error", "message" => "كلمة السر خطأ"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "اسم المستخدم غير موجود"]);
}
?>
