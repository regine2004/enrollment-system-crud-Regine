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
    echo json_encode(["error" => "Connection failed: " . $e->getMessage()]);
    exit;
}

$sql = "SELECT student_tbl.stud_id, student_tbl.name, program_tbl.program_name, allowance 
        FROM student_tbl 
        INNER JOIN program_tbl ON student_tbl.program_id = program_tbl.program_id;";

try {
    $stmt = $pdo->query($sql);
    $students = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $students[] = $row;
    }

    // Tell the browser the response is JSON
    header('Content-Type: application/json');
    echo json_encode($students);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed: " . $e->getMessage()]);
}
?>