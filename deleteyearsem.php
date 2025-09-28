<?php
$host = 'localhost';
$dbname = 'enrollment_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$sem_id = $data["sem_id"] ?? null;

if ($sem_id === null) {
    echo json_encode(["status" => "error", "message" => "Missing sem_id"]);
    exit;
}


try {
    $stmt = $pdo->prepare("DELETE FROM semester_tbl WHERE sem_id = ?");
    $stmt->execute([$sem_id]);

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>