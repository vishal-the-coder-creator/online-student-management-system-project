<?php
require_once 'config.php';
requireLogin();
requireRole('teacher');

header('Content-Type: application/json');

$user = getCurrentUser();
$teacher_id = $user['id'];

$conn = getDBConnection();

try {
    // Get teacher profile data
    $stmt = $conn->prepare("
        SELECT
            t.*,
            u.email,
            u.first_name,
            u.last_name
        FROM teachers t
        JOIN users u ON t.user_id = u.id
        WHERE t.user_id = ?
    ");

    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $teacher = $result->fetch_assoc();

        // Get teaching statistics
        $stats = [];

        // Total classes
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM classes WHERE teacher_id = ?");
        $stmt->bind_param("i", $teacher['id']);
        $stmt->execute();
        $stats['total_classes'] = $stmt->get_result()->fetch_assoc()['total'];

        // Total students (across all classes)
        $stmt = $conn->prepare("
            SELECT COUNT(DISTINCT sc.student_id) as total
            FROM student_classes sc
            JOIN classes c ON sc.class_id = c.id
            WHERE c.teacher_id = ?
        ");
        $stmt->bind_param("i", $teacher['id']);
        $stmt->execute();
        $stats['total_students'] = $stmt->get_result()->fetch_assoc()['total'];

        // Subjects taught
        $stmt = $conn->prepare("
            SELECT COUNT(DISTINCT c.subject_id) as total
            FROM classes c
            WHERE c.teacher_id = ?
        ");
        $stmt->bind_param("i", $teacher['id']);
        $stmt->execute();
        $stats['subjects_taught'] = $stmt->get_result()->fetch_assoc()['total'];

        $teacher['stats'] = $stats;

        echo json_encode([
            'success' => true,
            'teacher' => $teacher
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Teacher profile not found'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to load profile'
    ]);
}
?>