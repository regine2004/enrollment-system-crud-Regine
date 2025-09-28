<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "enrollment_db");

$data = json_decode(file_get_contents("php://input"), true);

$stud_id    = $data['stud_id'];
$name       = $data['name'];
$allowance  = $data['allowance'];
$year_level = $data['year_level'];
$program_id = $data['program_id'];

$stmt = $conn->prepare("UPDATE student_tbl SET name=?, allowance=?, year_level=?, program_id=? WHERE stud_id=?");
$stmt->bind_param("sssis", $name, $allowance, $year_level, $program_id, $stud_id);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Student updated successfully"]);
} else {
  echo json_encode(["status" => "error", "message" => $stmt->error]);
}
$stmt->close();
$conn->close();
