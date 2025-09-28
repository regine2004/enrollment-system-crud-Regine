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

if (!isset($data['year_from'], $data['year_to'], $data['sem_name'])) {
    echo json_encode(["status"=>"error","message"=>"Missing fields"]);
    exit;
}

try {
    // Check if year exists
    $stmt = $pdo->prepare("SELECT year_id FROM year_tbl WHERE year_from=? AND year_to=?");
    $stmt->execute([$data['year_from'], $data['year_to']]);
    $year = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($year) {
        $year_id = $year['year_id'];
    } else {
        // Insert new year if not exists
        $stmt = $pdo->prepare("INSERT INTO year_tbl (year_from, year_to) VALUES (?, ?)");
        $stmt->execute([$data['year_from'], $data['year_to']]);
        $year_id = $pdo->lastInsertId();
    }

    // Insert semester
    $stmt = $pdo->prepare("INSERT INTO semester_tbl (year_id, sem_name) VALUES (?, ?)");
    $stmt->execute([$year_id, $data['sem_name']]);

    echo json_encode(["status"=>"success"]);
} catch (PDOException $e) {
    echo json_encode(["status"=>"error","message"=>$e->getMessage()]);
}
?>