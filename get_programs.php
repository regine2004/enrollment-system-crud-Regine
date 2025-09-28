<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "enrollment_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch programs only
if(isset($_GET['type']) && $_GET['type'] == 'programs'){
    $result = $conn->query("SELECT program_tbl.program_id,program_tbl.program_name FROM program_tbl;");
    $programs = array();
    while($row = $result->fetch_assoc()){
        $programs[] = $row;
    }
    echo json_encode($programs);
}

$conn->close();
?>