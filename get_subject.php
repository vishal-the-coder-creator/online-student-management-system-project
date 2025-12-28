<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Subject ID required']);
    exit;
}

$subject_id = sanitize($_GET['id']);

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $subject = $result->fetch_assoc();
    echo json_encode($subject);
} else {
    echo json_encode(['error' => 'Subject not found']);
}
?>