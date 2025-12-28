<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'User ID required']);
    exit;
}

$user_id = sanitize($_GET['id']);

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, username, role, email, first_name, last_name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    echo json_encode($user);
} else {
    echo json_encode(['error' => 'User not found']);
}
?>