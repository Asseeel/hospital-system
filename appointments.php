<?php
require_once '../db.php';
require_once '../auth.php';
checkAuth();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        $sql = "SELECT a.*, p.name as patient_name, p.phone 
                FROM appointments a 
                JOIN patients p ON a.patient_id = p.id 
                ORDER BY a.appointment_date DESC";
        $result = $conn->query($sql);
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'POST':
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_name, appointment_date) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $data['patient_id'], $data['doctor_name'], $data['appointment_date']);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "id" => $conn->insert_id]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    case 'PUT':
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
        $stmt->bind_param("si", $data['status'], $data['id']);
        $stmt->execute();
        echo json_encode(["status" => "success"]);
        break;
}
?>
