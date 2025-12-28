<?php
require_once 'config.php';
requireLogin();
requireRole('teacher');

$user = getCurrentUser();
$teacher = $user ?? []; // Teacher data is already included in user, with fallback
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Teacher Dashboard - OSMS</title>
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
          <a href="teacher_dashboard.php">Dashboard</a>
          <a href="my_classes.html">My Classes</a>
          <a href="attendance.html">Mark Attendance</a>
          <a href="grades.html">Enter Grades</a>
          <a href="teacher_profile.html">My Profile</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="dashboard-header">
      <h2>Welcome, <?php echo htmlspecialchars(($teacher['first_name'] ?? 'Teacher') . ' ' . ($teacher['last_name'] ?? '')); ?>!</h2>
      <p>Teacher ID: <?php echo htmlspecialchars($teacher['teacher_id'] ?? 'N/A'); ?> | Department: <?php echo htmlspecialchars($teacher['department'] ?? 'N/A'); ?></p>
    </div>

    <div class="stats-grid">
      <?php
      $conn = getDBConnection();

      // Check if teacher data exists
      if (empty($teacher) || !isset($teacher['id'])) {
          echo '<div class="stat-card"><h3>Error</h3><div class="stat-number">!</div></div>';
          echo '<div class="stat-card"><h3>Please</h3><div class="stat-number">Login</div></div>';
          echo '<div class="stat-card"><h3>Again</h3><div class="stat-number">!</div></div>';
          echo '<div class="stat-card"><h3>&nbsp;</h3><div class="stat-number">&nbsp;</div></div>';
      } else {

      // Get teacher's classes count
      $stmt = $conn->prepare("SELECT COUNT(*) as total FROM classes WHERE teacher_id = ?");
      $stmt->bind_param("i", $teacher['id']);
      $stmt->execute();
      $classes = $stmt->get_result()->fetch_assoc()['total'];

      // Get total students in teacher's classes
      $stmt = $conn->prepare("
        SELECT COUNT(DISTINCT sc.student_id) as total
        FROM student_classes sc
        JOIN classes c ON sc.class_id = c.id
        WHERE c.teacher_id = ?
      ");
      $stmt->bind_param("i", $teacher['id']);
      $stmt->execute();
      $students = $stmt->get_result()->fetch_assoc()['total'];

      // Get today's attendance marked by teacher
      $stmt = $conn->prepare("
        SELECT COUNT(*) as total
        FROM attendance a
        JOIN classes c ON a.class_id = c.id
        WHERE c.teacher_id = ? AND a.attendance_date = CURDATE()
      ");
      $stmt->bind_param("i", $teacher['id']);
      $stmt->execute();
      $today_attendance = $stmt->get_result()->fetch_assoc()['total'];

      // Get pending grades
      $stmt = $conn->prepare("
        SELECT COUNT(*) as total
        FROM grades g
        JOIN classes c ON g.class_id = c.id
        WHERE c.teacher_id = ? AND g.grade_value IS NULL
      ");
      $stmt->bind_param("i", $teacher['id']);
      $stmt->execute();
      $pending_grades = $stmt->get_result()->fetch_assoc()['total'];
      ?>

      <div class="stat-card">
        <h3>My Classes</h3>
        <div class="stat-number"><?php echo $classes; ?></div>
      </div>

      <div class="stat-card">
        <h3>Total Students</h3>
        <div class="stat-number"><?php echo $students; ?></div>
      </div>

      <div class="stat-card">
        <h3>Today's Attendance</h3>
        <div class="stat-number"><?php echo $today_attendance; ?></div>
      </div>

      <div class="stat-card">
        <h3>Pending Grades</h3>
        <div class="stat-number"><?php echo $pending_grades; ?></div>
      </div>
    </div>

    <?php } // End of teacher data check ?>

    <?php if (!empty($teacher) && isset($teacher['id'])) { ?>

    <div class="dashboard-grid">
      <div class="dashboard-card">
        <h3>Today's Schedule</h3>
        <div class="schedule-list">
          <?php
          $stmt = $conn->prepare("
            SELECT c.class_name, s.subject_name, c.schedule
            FROM classes c
            JOIN subjects s ON c.subject_id = s.id
            WHERE c.teacher_id = ?
            ORDER BY c.class_name
          ");
          $stmt->bind_param("i", $teacher['id']);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
            while ($class = $result->fetch_assoc()) {
              echo "<div class='schedule-item'>";
              echo "<h4>" . htmlspecialchars($class['class_name']) . "</h4>";
              echo "<p>" . htmlspecialchars($class['subject_name']) . "</p>";
              echo "<small>Schedule: " . htmlspecialchars($class['schedule']) . "</small>";
              echo "</div>";
            }
          } else {
            echo "<p>No classes assigned.</p>";
          }
          ?>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
          <a href="my_classes.php" class="btn-primary">View My Classes</a>
          <a href="mark_attendance.php" class="btn-primary">Mark Attendance</a>
          <a href="enter_grades.php" class="btn-primary">Enter Grades</a>
          <a href="teacher_profile.php" class="btn-primary">Update Profile</a>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>Recent Announcements</h3>
        <div class="announcements-list">
          <?php
          $result = $conn->query("
            SELECT * FROM announcements
            WHERE target_audience IN ('all', 'teachers')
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

    <?php } // End of teacher data check ?>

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