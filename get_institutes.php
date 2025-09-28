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

    $sql = "SELECT ins_id, ins_name FROM institute_tbl";
    $stmt = $pdo->query($sql);
    $institutes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($institutes);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>