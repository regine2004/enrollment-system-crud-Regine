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
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(["error" => "Connection failed: " . $e->getMessage()]);
    exit;
}

$sql = "SELECT 
    program_tbl.program_id, 
    program_tbl.program_name,
    program_tbl.ins_id,
    institute_tbl.ins_name
FROM program_tbl
INNER JOIN institute_tbl 
ON program_tbl.ins_id = institute_tbl.ins_id;
";

try {
    $stmt = $pdo->query($sql);
    $programs = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $programs[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($programs);

} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(["error" => "Query failed: " . $e->getMessage()]);
}
?>