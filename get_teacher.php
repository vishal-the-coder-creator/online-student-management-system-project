<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Teacher ID required']);
    exit();
}

$teacher_id = sanitize($_GET['id']);

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $teacher = $result->fetch_assoc();
    echo json_encode($teacher);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Teacher not found']);
}
?>