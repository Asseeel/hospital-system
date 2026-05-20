<?php
require_once '../db.php';
require_once '../auth.php';
checkAuth();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        $result = $conn->query("SELECT * FROM patients ORDER BY id DESC");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'POST':
        $stmt = $conn->prepare("INSERT INTO patients (name, phone, age, gender) VALUES (?, ?, ?)");
        $stmt->bind_param("ssis", $data['name'], $data['phone'], $data['age'], $data['gender']);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "id" => $conn->insert_id]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'];
        $conn->query("DELETE FROM patients WHERE id=$id");
        echo json_encode(["status" => "success"]);
        break;
}
?>
