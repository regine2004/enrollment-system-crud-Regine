<?php
// Do NOT put any output before this line (no BOM, no blank lines)
ini_set('display_errors', 0);                // hide errors from HTML output
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-errors.log'); // check this file for details
header('Content-Type: application/json; charset=utf-8');

// Convert warnings/notices to exceptions so we can return JSON
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON input: ' . json_last_error_msg());
    }
    if (!$input) {
        throw new Exception('No input received');
    }

    $stud_id    = $input['stud_id'] ?? '';
    $name       = $input['name'] ?? '';
    $year_level = $input['year_level'] ?? '';
    $program_id = $input['program_id'] ?? '';
    $allowance  = $input['allowance'] ?? 0;

    if (empty($stud_id) || empty($name) || empty($year_level) || empty($program_id)) {
        throw new Exception('Missing required fields');
    }

    // DB connect
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "enrollment_db";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception('DB connect error: ' . $conn->connect_error);
    }

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO student_tbl (stud_id, name, year_level, program_id, allowance) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $allowance = (int)$allowance;
    $stmt->bind_param('ssssi', $stud_id, $name, $year_level, $program_id, $allowance);

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    echo json_encode(['status' => 'success', 'message' => 'Student added successfully']);

    $stmt->close();
    $conn->close();

} catch (Throwable $e) {
    http_response_code(500);
    // Return error as JSON (and the error details will be in php-errors.log)
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

// restore previous handler
restore_error_handler();