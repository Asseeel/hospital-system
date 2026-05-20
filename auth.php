<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

function checkAuth() {
    if (!isset($_SESSION['admin_id'])) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "غير مصرح لك"]);
        exit;
    }
}
?>
