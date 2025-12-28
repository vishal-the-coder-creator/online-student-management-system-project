<?php
require_once 'config.php';
requireLogin();
requireRole('student');

header('Content-Type: application/json');

$user = getCurrentUser();
$student_id = $user['id'];

$conn = getDBConnection();

try {
    // Get student's enrolled classes
    $stmt = $conn->prepare("
        SELECT
            sc.id,
            c.class_name,
            c.class_code,
            c.schedule,
            c.room,
            s.subject_name,
            CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
            sc.status,
            sc.enrolled_date
        FROM student_classes sc
        JOIN classes c ON sc.class_id = c.id
        JOIN subjects s ON c.subject_id = s.id
        JOIN teachers t ON c.teacher_id = t.id
        WHERE sc.student_id = ? AND sc.status = 'enrolled'
        ORDER BY c.class_name
    ");

    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }

    echo json_encode([
        'success' => true,
        'classes' => $classes
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to load classes'
    ]);
}
?>