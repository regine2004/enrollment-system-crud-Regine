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

if (!isset($data['program_id'], $data['program_name'], $data['ins_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

try {
    $sql = "UPDATE program_tbl 
            SET program_name = :program_name, ins_id = :ins_id
            WHERE program_id = :program_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':program_id'   => $data['program_id'],
        ':program_name' => $data['program_name'],
        ':ins_id'       => $data['ins_id']
    ]);

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>