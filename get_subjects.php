<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "enrollment_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch subjects
if(isset($_GET['type']) && $_GET['type'] == 'subjects'){
    $result = $conn->query("SELECT subject_id, subject_name,sub_code,units,schedule FROM subject_tbl;");
    
    $subjects = array();
    while($row = $result->fetch_assoc()){
        $subjects[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($subjects, JSON_PRETTY_PRINT);
}

$conn->close();
?>