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
    header('Content-Type: application/json');
    echo json_encode(["error" => "Connection failed: " . $e->getMessage()]);
    exit;
}

$sql = "SELECT 
            subject_tbl.subject_id,
            subject_tbl.sub_code,
            subject_tbl.subject_name,
            subject_tbl.units,
            subject_tbl.schedule,
            subject_tbl.sem_id,
            semester_tbl.sem_name
        FROM subject_tbl 
        INNER JOIN semester_tbl 
        ON subject_tbl.sem_id = semester_tbl.sem_id";

try {
    $stmt = $pdo->query($sql);
    $subjects = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $subjects[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($subjects);

} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(["error" => "Query failed: " . $e->getMessage()]);
}
?>