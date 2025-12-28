<?php
require_once 'config.php';
requireLogin();
requireRole('student');

$user = getCurrentUser();
$student = $user ?? []; // Student data is already included in user, with fallback
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Dashboard - OSMS</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <div class="container">
      <h1>ONLINE STUDENT MANAGEMENT SYSTEM</h1>
      <div class="nav-container">
        <div class="nav-toggle" id="navToggle">
          <span></span>
          <span></span>
          <span></span>
        </div>
        <nav id="mainNav">
          <a href="student_dashboard.php">Dashboard</a>
          <a href="student_profile.html">My Profile</a>
          <a href="student_grades.html">My Grades</a>
          <a href="student_attendance.html">My Attendance</a>
          <a href="my_classes.html">My Classes</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="dashboard-header">
      <h2>Welcome, <?php echo htmlspecialchars(($student['first_name'] ?? 'Student') . ' ' . ($student['last_name'] ?? '')); ?>!</h2>
      <p>Student ID: <?php echo htmlspecialchars($student['student_id'] ?? 'N/A'); ?> | Status: <?php echo htmlspecialchars($student['status'] ?? 'Active'); ?></p>
    </div>

    <div class="stats-grid">
      <?php
      $conn = getDBConnection();

      // Check if student data exists
      if (empty($student) || !isset($student['id'])) {
          echo '<div class="stat-card"><h3>Error</h3><div class="stat-number">!</div></div>';
          echo '<div class="stat-card"><h3>Please</h3><div class="stat-number">Login</div></div>';
          echo '<div class="stat-card"><h3>Again</h3><div class="stat-number">!</div></div>';
          echo '<div class="stat-card"><h3>&nbsp;</h3><div class="stat-number">&nbsp;</div></div>';
      } else {

      // Get enrolled classes count
      $stmt = $conn->prepare("SELECT COUNT(*) as total FROM student_classes WHERE student_id = ? AND status = 'enrolled'");
      $stmt->bind_param("i", $student['id']);
      $stmt->execute();
      $classes = $stmt->get_result()->fetch_assoc()['total'];

      // Get current GPA
      $stmt = $conn->prepare("
        SELECT AVG(g.grade_value) as gpa
        FROM grades g
        JOIN student_classes sc ON g.student_id = sc.student_id AND g.class_id = sc.class_id
        WHERE g.student_id = ? AND g.grade_value IS NOT NULL
      ");
      $stmt->bind_param("i", $student['id']);
      $stmt->execute();
      $gpa_result = $stmt->get_result()->fetch_assoc();
      $gpa = $gpa_result['gpa'] ? round($gpa_result['gpa'], 2) : 0;

      // Get attendance percentage this month
      $stmt = $conn->prepare("
        SELECT
          COUNT(CASE WHEN status = 'present' THEN 1 END) * 100.0 / COUNT(*) as attendance_rate
        FROM attendance
        WHERE student_id = ? AND MONTH(attendance_date) = MONTH(CURDATE()) AND YEAR(attendance_date) = YEAR(CURDATE())
      ");
      $stmt->bind_param("i", $student['id']);
      $stmt->execute();
      $attendance_result = $stmt->get_result()->fetch_assoc();
      $attendance_rate = $attendance_result['attendance_rate'] ? round($attendance_result['attendance_rate'], 1) : 0;

      // Get pending assignments/grades
      $stmt = $conn->prepare("
        SELECT COUNT(*) as total
        FROM grades g
        JOIN student_classes sc ON g.student_id = sc.student_id AND g.class_id = sc.class_id
        WHERE g.student_id = ? AND g.grade_value IS NULL
      ");
      $stmt->bind_param("i", $student['id']);
      $stmt->execute();
      $pending_grades = $stmt->get_result()->fetch_assoc()['total'];
      ?>

      <div class="stat-card">
        <h3>Enrolled Classes</h3>
        <div class="stat-number"><?php echo $classes; ?></div>
      </div>

      <div class="stat-card">
        <h3>Current GPA</h3>
        <div class="stat-number"><?php echo $gpa; ?></div>
      </div>

      <div class="stat-card">
        <h3>Monthly Attendance</h3>
        <div class="stat-number"><?php echo $attendance_rate; ?>%</div>
      </div>

      <div class="stat-card">
        <h3>Pending Grades</h3>
        <div class="stat-number"><?php echo $pending_grades; ?></div>
      </div>
    </div>

    <?php } // End of student data check ?>

    <?php if (!empty($student) && isset($student['id'])) { ?>

    <div class="dashboard-grid">
      <div class="dashboard-card">
        <h3>My Classes</h3>
        <div class="classes-list">
          <?php
          $stmt = $conn->prepare("
            SELECT c.class_name, s.subject_name, t.first_name, t.last_name, sc.enrollment_date
            FROM student_classes sc
            JOIN classes c ON sc.class_id = c.id
            JOIN subjects s ON c.subject_id = s.id
            JOIN teachers t ON c.teacher_id = t.id
            WHERE sc.student_id = ? AND sc.status = 'enrolled'
            ORDER BY c.class_name
          ");
          $stmt->bind_param("i", $student['id']);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
            while ($class = $result->fetch_assoc()) {
              echo "<div class='class-item'>";
              echo "<h4>" . htmlspecialchars($class['class_name']) . "</h4>";
              echo "<p>" . htmlspecialchars($class['subject_name']) . "</p>";
              echo "<small>Instructor: " . htmlspecialchars($class['first_name'] . ' ' . $class['last_name']) . "</small>";
              echo "<small>Enrolled: " . $class['enrollment_date'] . "</small>";
              echo "</div>";
            }
          } else {
            echo "<p>No classes enrolled.</p>";
          }
          ?>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>Recent Grades</h3>
        <div class="grades-list">
          <?php
          $stmt = $conn->prepare("
            SELECT g.grade_value, g.grade_type, g.description, s.subject_name, g.graded_date
            FROM grades g
            JOIN classes c ON g.class_id = c.id
            JOIN subjects s ON c.subject_id = s.id
            WHERE g.student_id = ? AND g.grade_value IS NOT NULL
            ORDER BY g.graded_date DESC LIMIT 5
          ");
          $stmt->bind_param("i", $student['id']);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
            while ($grade = $result->fetch_assoc()) {
              echo "<div class='grade-item'>";
              echo "<div class='grade-info'>";
              echo "<strong>" . htmlspecialchars($grade['subject_name']) . "</strong> - " . htmlspecialchars($grade['grade_type']);
              echo "<br><small>" . htmlspecialchars($grade['description']) . "</small>";
              echo "</div>";
              echo "<div class='grade-value'>" . htmlspecialchars($grade['grade_value']) . "</div>";
              echo "<small>Graded: " . $grade['graded_date'] . "</small>";
              echo "</div>";
            }
          } else {
            echo "<p>No grades available.</p>";
          }
          ?>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>Announcements</h3>
        <div class="announcements-list">
          <?php
          $result = $conn->query("
            SELECT * FROM announcements
            WHERE target_audience IN ('all', 'students')
            ORDER BY created_at DESC LIMIT 3
          ");
          if ($result->num_rows > 0) {
            while ($announcement = $result->fetch_assoc()) {
              echo "<div class='announcement-item'>";
              echo "<h4>" . htmlspecialchars($announcement['title']) . "</h4>";
              echo "<p>" . htmlspecialchars(substr($announcement['content'], 0, 80)) . "...</p>";
              echo "<small>Posted: " . $announcement['created_at'] . "</small>";
              echo "</div>";
            }
          } else {
            echo "<p>No recent announcements.</p>";
          }
          ?>
        </div>
      </div>
    </div>

    <?php } // End of student data check ?>

  </main>

  <footer class="app-footer">
    <div class="container">© 2025 OSMS Project</div>
  </footer>

  <script>
    // Mobile Navigation Toggle
    document.getElementById('navToggle').addEventListener('click', function() {
      const nav = document.getElementById('mainNav');
      nav.classList.toggle('active');
      this.classList.toggle('active');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const nav = document.getElementById('mainNav');
      const toggle = document.getElementById('navToggle');

      if (!nav.contains(event.target) && !toggle.contains(event.target)) {
        nav.classList.remove('active');
        toggle.classList.remove('active');
      }
    });
  </script>
</body>
</html>