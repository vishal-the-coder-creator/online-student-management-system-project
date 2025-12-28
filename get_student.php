<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Student ID required']);
    exit();
}

$student_id = sanitize($_GET['id']);

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
    echo json_encode($student);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Student not found']);
}
?>