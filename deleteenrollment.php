<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "enrollment_db");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$enroll_id = $data['enroll_id'] ?? null;

if (!$enroll_id) {
    echo json_encode(["status" => "error", "message" => "Missing enroll_id"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM enrollment_tbl WHERE enroll_id=?");
$stmt->bind_param("i", $enroll_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Enrollment deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();