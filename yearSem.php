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
            semester_tbl.sem_id, 
            year_tbl.year_from, 
            year_tbl.year_to, 
            sem_name 
        FROM semester_tbl 
        INNER JOIN year_tbl 
        ON semester_tbl.year_id = year_tbl.year_id;";

try {
    $stmt = $pdo->query($sql);
    $semesters = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $semesters[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($semesters);

} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(["error" => "Query failed: " . $e->getMessage()]);
}
?>