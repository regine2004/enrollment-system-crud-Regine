<?php
$host = 'localhost';
$dbname = 'enrollment_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
header("Content-Type: application/json");

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status"=>"error","message"=>"Connection failed: " . $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['sem_id'], $data['year_from'], $data['year_to'], $data['sem_name'])) {
    echo json_encode(["status"=>"error","message"=>"Missing fields"]);
    exit;
}

try {
    // Update year first
    $stmt = $pdo->prepare("UPDATE year_tbl y 
                           JOIN semester_tbl s ON y.year_id = s.year_id 
                           SET y.year_from=?, y.year_to=? 
                           WHERE s.sem_id=?");
    $stmt->execute([$data['year_from'], $data['year_to'], $data['sem_id']]);

    // Update semester name
    $stmt = $pdo->prepare("UPDATE semester_tbl SET sem_name=? WHERE sem_id=?");
    $stmt->execute([$data['sem_name'], $data['sem_id']]);

    echo json_encode(["status"=>"success"]);
} catch (PDOException $e) {
    echo json_encode(["status"=>"error","message"=>$e->getMessage()]);
}
?>
