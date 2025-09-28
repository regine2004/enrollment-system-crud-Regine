<?php
$host = 'localhost';
$dbname = 'enrollment_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["subject_id"])) {
    echo json_encode(["status" => "error", "message" => "Missing subject_id"]);
    exit;
}

$subject_id = $data["subject_id"];

try {
    // Constraint check: does any enrollment reference this subject?
    $check = $pdo->prepare("SELECT COUNT(*) FROM enrollment_tbl WHERE subject_id = ?");
    $check->execute([$subject_id]);
    $count = $check->fetchColumn();

    if ($count > 0) {
        echo json_encode(["status" => "error", "message" => "Cannot delete: subject is still assigned to students"]);
        exit;
    }

    // If safe, delete
    $stmt = $pdo->prepare("DELETE FROM subject_tbl WHERE subject_id = ?");
    $stmt->execute([$subject_id]);

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Delete failed: " . $e->getMessage()]);
}
?>
