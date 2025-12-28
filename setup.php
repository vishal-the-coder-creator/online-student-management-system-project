<?php
// Database setup script for OSMS
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_database'])) {
    try {
        $conn = getDBConnection();

        // Read and execute the SQL setup file
        $sql = file_get_contents('database_setup.sql');

        // Split into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $conn->query($statement);
                if ($conn->error) {
                    throw new Exception("SQL Error: " . $conn->error);
                }
            }
        }

        $message = "Database setup completed successfully!";
    } catch (Exception $e) {
        $message = "Database setup failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Database Setup - OSMS</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="login-body">
  <div class="login-card">
    <h2>OSMS Database Setup</h2>
    <?php if ($message): ?>
      <div class="message <?php echo strpos($message, 'failed') !== false ? 'error' : 'success'; ?>">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <div class="setup-info">
      <h3>Database Setup Required</h3>
      <p>This will create the necessary database tables and insert sample data for the Online Student Management System.</p>

      <div class="setup-details">
        <h4>What will be created:</h4>
        <ul>
          <li>Database: osms_db</li>
          <li>Tables: users, students, teachers, subjects, classes, student_classes, attendance, grades, announcements</li>
          <li>Sample data: Admin, teacher, and student accounts</li>
        </ul>

        <h4>Sample Accounts:</h4>
        <ul>
          <li><strong>Admin:</strong> admin / password</li>
          <li><strong>Teacher:</strong> teacher1 / password</li>
          <li><strong>Student:</strong> student1 / password</li>
        </ul>
      </div>
    </div>

    <form method="post" action="">
      <button type="submit" name="setup_database" class="btn-primary">Setup Database</button>
    </form>

    <div class="setup-actions">
      <a href="index.php">Go to Login</a>
    </div>
  </div>
</body>
</html>