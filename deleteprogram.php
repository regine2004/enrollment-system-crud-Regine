<?php
$host = 'localhost';
$dbname = 'enrollment_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

header('Content-Type: application/json');

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$program_id = $data['program_id'] ?? null;

if (!$program_id) {
    echo json_encode(["status" => "error", "message" => "Missing program_id"]);
    exit;
}

// Check if students are enrolled
try {
    $check = $pdo->prepare("SELECT COUNT(*) as cnt FROM student_tbl WHERE program_id = :program_id");
    $check->execute([':program_id' => $program_id]);
    $row = $check->fetch(PDO::FETCH_ASSOC);

    if ($row['cnt'] > 0) {
        echo json_encode(["status" => "error", "message" => "Cannot delete: students are enrolled in this program."]);
        exit;
    }

    // Delete program
    $stmt = $pdo->prepare("DELETE FROM program_tbl WHERE program_id = :program_id");
    $stmt->execute([':program_id' => $program_id]);

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>