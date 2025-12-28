<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Class ID required']);
    exit;
}

$class_id = sanitize($_GET['id']);

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $class = $result->fetch_assoc();
    echo json_encode($class);
} else {
    echo json_encode(['error' => 'Class not found']);
}
?>