<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "enrollment_db");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$enroll_id = $data['enroll_id'] ?? null;
$student_id = $data['student_id'] ?? null;
$subject_id = $data['subject_id'] ?? null;

if (!$enroll_id || !$student_id || !$subject_id) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("UPDATE enrollment_tbl SET student_id=?, subject_id=? WHERE enroll_id=?");
$stmt->bind_param("iii", $student_id, $subject_id, $enroll_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Enrollment updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();