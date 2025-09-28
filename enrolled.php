<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "enrollment_db");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => $conn->connect_error]);
    exit;
}

$sql = "SELECT 
            e.enroll_id, 
            s.stud_id, 
            s.name AS student_name, 
            s.year_level, 
            s.program_id, 
            subj.subject_id, 
            subj.sub_code, 
            subj.subject_name, 
            subj.units, 
            subj.schedule
        FROM enrollment_tbl e
        JOIN student_tbl s ON e.student_id = s.stud_id
        JOIN subject_tbl subj ON e.subject_id = subj.subject_id";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["status" => "error", "message" => $conn->error]);
    exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
$conn->close(); 