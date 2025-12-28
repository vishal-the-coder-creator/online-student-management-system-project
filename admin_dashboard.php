<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - OSMS</title>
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
          <a href="admin_dashboard.php">Dashboard</a>
          <a href="students.php">Students</a>
          <a href="teachers.php">Teachers</a>
          <a href="users.php">Users</a>
          <a href="attendance.php">Attendance</a>
          <a href="grades.php">Grades</a>
          <a href="subjects.php">Subjects</a>
          <a href="classes.php">Classes</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="dashboard-header">
      <h2>Welcome, Admin <?php echo htmlspecialchars($user['username']); ?>!</h2>
      <p>Manage the entire student management system</p>
    </div>

    <div class="stats-grid">
      <?php
      $conn = getDBConnection();

      // Get total students
      $result = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'active'");
      $students = $result->fetch_assoc()['total'];

      // Get total teachers
      $result = $conn->query("SELECT COUNT(*) as total FROM teachers WHERE status = 'active'");
      $teachers = $result->fetch_assoc()['total'];

      // Get total classes
      $result = $conn->query("SELECT COUNT(*) as total FROM classes");
      $classes = $result->fetch_assoc()['total'];

      // Get today's attendance
      $result = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = CURDATE()");
      $today_attendance = $result->fetch_assoc()['total'];
      ?>

      <div class="stat-card">
        <h3>Total Students</h3>
        <div class="stat-number"><?php echo $students; ?></div>
      </div>

      <div class="stat-card">
        <h3>Total Teachers</h3>
        <div class="stat-number"><?php echo $teachers; ?></div>
      </div>

      <div class="stat-card">
        <h3>Active Classes</h3>
        <div class="stat-number"><?php echo $classes; ?></div>
      </div>

      <div class="stat-card">
        <h3>Today's Attendance</h3>
        <div class="stat-number"><?php echo $today_attendance; ?></div>
      </div>
    </div>

    <div class="dashboard-grid">
      <div class="dashboard-card">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
          <a href="students.php" class="btn-primary">Manage Students</a>
          <a href="teachers.php" class="btn-primary">Manage Teachers</a>
          <a href="users.php" class="btn-primary">Manage Users</a>
          <a href="attendance.php" class="btn-primary">View Attendance</a>
          <a href="grades.php" class="btn-primary">Manage Grades</a>
          <a href="subjects.php" class="btn-primary">Manage Subjects</a>
          <a href="classes.php" class="btn-primary">Manage Classes</a>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>Recent Announcements</h3>
        <div class="announcements-list">
          <?php
          $result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
          if ($result->num_rows > 0) {
            while ($announcement = $result->fetch_assoc()) {
              echo "<div class='announcement-item'>";
              echo "<h4>" . htmlspecialchars($announcement['title']) . "</h4>";
              echo "<p>" . htmlspecialchars(substr($announcement['content'], 0, 100)) . "...</p>";
              echo "<small>Posted: " . $announcement['created_at'] . "</small>";
              echo "</div>";
            }
          } else {
            echo "<p>No recent announcements.</p>";
          }
          ?>
        </div>
      </div>

      <div class="dashboard-card">
        <h3>System Overview</h3>
        <div class="system-info">
          <p><strong>Database:</strong> Connected</p>
          <p><strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
          <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        </div>
      </div>
    </div>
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