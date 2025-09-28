<?php
header("Content-Type: application/json");

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "enrollment_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed: " . $conn->connect_error]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    echo json_encode(["status" => "error", "message" => "No input received"]);
    exit;
}

// Extract fields
$student_id   = $input['student_id']   ?? null;
$student_name = $input['student_name'] ?? null;
$year_level   = $input['year_level']   ?? null;
$program_id   = $input['program_id']   ?? null;
$section      = $input['section']      ?? null;
$subject_id   = $input['subject_id']   ?? null;
$subject_code = $input['subject_code'] ?? null;
$subject_title= $input['subject_title']?? null;
$units        = $input['units']        ?? null;
$schedule     = $input['schedule']     ?? null;


// Validation
if (!$student_id || !$student_name || !$year_level || !$program_id || !$subject_id) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Insert query (adjust column names to match your DB schema)
$stmt = $conn->prepare("INSERT INTO enrollment_tbl 
    (student_id, student_name, year_level, program_id, section, subject_id, subject_code, subject_title, units, schedule) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "sssissssis",
    $student_id, $student_name, $year_level, $program_id, $section, $subject_id,
    $subject_code, $subject_title, $units, $schedule
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Enrollment submitted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();