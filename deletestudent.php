<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "enrollment_db");

$data = json_decode(file_get_contents("php://input"), true);
$stud_id = $data['stud_id'];

$stmt = $conn->prepare("DELETE FROM student_tbl WHERE stud_id=?");
$stmt->bind_param("s", $stud_id);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Student deleted successfully"]);
} else {
  echo json_encode(["status" => "error", "message" => $stmt->error]);
}
$stmt->close();
$conn->close();