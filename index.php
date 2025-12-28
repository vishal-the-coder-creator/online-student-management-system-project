<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (verifyPassword($password, $user['password'])) {
            startSession();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'teacher':
                    header("Location: teacher_dashboard.php");
                    break;
                case 'student':
                    header("Location: student_dashboard.php");
                    break;
                default:
                    header("Location: dashboard.php");
            }
            exit();
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "User not found.";
    }
}

// Get system statistics for overview
$conn = getDBConnection();
$stats = [];

try {
    $result = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'active'");
    $stats['students'] = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as total FROM teachers WHERE status = 'active'");
    $stats['teachers'] = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as total FROM classes");
    $stats['classes'] = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as total FROM subjects");
    $stats['subjects'] = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = CURDATE()");
    $stats['today_attendance'] = $result->fetch_assoc()['total'];
} catch (Exception $e) {
    $stats = ['students' => 0, 'teachers' => 0, 'classes' => 0, 'subjects' => 0, 'today_attendance' => 0];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OSMS - Online Student Management System</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .hero-section {
      background: linear-gradient(135deg, #1f2937 0%, #2d3748 100%);
      color: #fff;
      padding: 60px 0;
      text-align: center;
    }

    .hero-section h1 {
      font-size: 3rem;
      margin-bottom: 16px;
      background: linear-gradient(45deg, #fff, #e2e8f0);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-section p {
      font-size: 1.25rem;
      margin-bottom: 40px;
      opacity: 0.9;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 24px;
      margin: 40px 0;
    }

    .feature-card {
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
      text-align: center;
      transition: transform 0.2s ease;
    }

    .feature-card:hover {
      transform: translateY(-4px);
    }

    .feature-icon {
      font-size: 3rem;
      margin-bottom: 16px;
      display: block;
    }

    .feature-card h3 {
      color: #1f2937;
      margin-bottom: 12px;
    }

    .feature-card p {
      color: #6b7280;
      margin: 0;
    }

    .stats-section {
      background: #f8fafc;
      padding: 40px 0;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 24px;
      max-width: 800px;
      margin: 0 auto;
    }

    .stat-item {
      text-align: center;
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: #3b82f6;
      display: block;
      margin-bottom: 8px;
    }

    .stat-label {
      color: #6b7280;
      font-weight: 500;
      text-transform: uppercase;
      font-size: 0.875rem;
      letter-spacing: 0.05em;
    }

    .login-section {
      padding: 60px 0;
      background: #fff;
    }

    .login-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      max-width: 1000px;
      margin: 0 auto;
      align-items: center;
    }

    .login-info h2 {
      color: #1f2937;
      margin-bottom: 20px;
      font-size: 2rem;
    }

    .login-info p {
      color: #6b7280;
      margin-bottom: 24px;
      line-height: 1.6;
    }

    .user-types {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .user-type {
      background: #f8fafc;
      padding: 16px;
      border-radius: 8px;
      border-left: 4px solid #3b82f6;
    }

    .user-type h4 {
      margin: 0 0 8px 0;
      color: #1f2937;
    }

    .user-type p {
      margin: 0;
      color: #6b7280;
      font-size: 0.875rem;
    }

    .sample-accounts {
      background: #fef3c7;
      border: 1px solid #f59e0b;
      border-radius: 8px;
      padding: 16px;
      margin-top: 20px;
    }

    .sample-accounts h4 {
      margin: 0 0 12px 0;
      color: #92400e;
    }

    .account-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      font-family: monospace;
      font-size: 0.875rem;
    }

    .account-item:last-child {
      margin-bottom: 0;
    }

    .login-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 40px;
      max-width: 400px;
      width: 100%;
    }

    .login-card h2 {
      text-align: center;
      color: #1f2937;
      margin-bottom: 8px;
      font-size: 1.75rem;
    }

    .login-subtitle {
      text-align: center;
      color: #6b7280;
      margin-bottom: 32px;
      font-size: 0.875rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #374151;
      font-weight: 500;
    }

    .form-group input {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-group input:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .login-btn {
      width: 100%;
      background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .login-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .error-message {
      background: #fee2e2;
      color: #991b1b;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #fca5a5;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .login-container {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .hero-section h1 {
        font-size: 2rem;
      }

      .features-grid {
        grid-template-columns: 1fr;
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
  </style>
</head>
<body>
  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <h1>🏫 Online Student Management System</h1>
      <p>Comprehensive academic management solution for modern educational institutions</p>

      <div class="features-grid">
        <div class="feature-card">
          <span class="feature-icon">👥</span>
          <h3>Student Management</h3>
          <p>Complete student profiles, enrollment tracking, and academic records</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">👨‍🏫</span>
          <h3>Teacher Portal</h3>
          <p>Grade management, attendance tracking, and class scheduling</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">📊</span>
          <h3>Analytics & Reports</h3>
          <p>Comprehensive reporting and performance analytics</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">🔒</span>
          <h3>Secure Access</h3>
          <p>Role-based permissions with secure authentication</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats-section">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-item">
          <span class="stat-number"><?php echo $stats['students']; ?></span>
          <span class="stat-label">Active Students</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo $stats['teachers']; ?></span>
          <span class="stat-label">Expert Teachers</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo $stats['classes']; ?></span>
          <span class="stat-label">Total Classes</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo $stats['subjects']; ?></span>
          <span class="stat-label">Subjects Offered</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Login Section -->
  <section class="login-section">
    <div class="container">
      <div class="login-container">
        <div class="login-info">
          <h2>Welcome Back!</h2>
          <p>Access your personalized dashboard to manage academic activities, track progress, and stay connected with the educational community.</p>

          <div class="user-types">
            <div class="user-type">
              <h4>👑 Administrator</h4>
              <p>Full system control, user management, and system configuration</p>
            </div>
            <div class="user-type">
              <h4>👨‍🏫 Teacher</h4>
              <p>Class management, grading, and student performance tracking</p>
            </div>
            <div class="user-type">
              <h4>🎓 Student</h4>
              <p>View grades, attendance, and academic progress</p>
            </div>
          </div>

          <div class="sample-accounts">
            <h4>🔑 Demo Accounts</h4>
            <div class="account-item">
              <span>Admin:</span>
              <strong>admin / password</strong>
            </div>
            <div class="account-item">
              <span>Teacher:</span>
              <strong>teacher1 / password</strong>
            </div>
            <div class="account-item">
              <span>Student:</span>
              <strong>student1 / password</strong>
            </div>
          </div>
        </div>

        <div class="login-card">
          <h2>Sign In</h2>
          <p class="login-subtitle">Enter your credentials to access the system</p>

          <?php if ($message): ?>
            <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
          <?php endif; ?>

          <form method="post" action="">
            <div class="form-group">
              <label for="username">Username</label>
              <input type="text" id="username" name="username" required placeholder="Enter your username" />
            </div>

            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" required placeholder="Enter your password" />
            </div>

            <button type="submit" class="login-btn">Sign In to OSMS</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="app-footer">
    <div class="container">
      <p>© 2025 @MansiOnline Student Management System. All rights reserved.</p>
      <p>Empowering education through technology and innovation.</p>
    </div>
  </footer>
</body>
</html>