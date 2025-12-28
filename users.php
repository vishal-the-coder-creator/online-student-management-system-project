<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        // Add new user
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        $role = sanitize($_POST['role']);
        $email = sanitize($_POST['email']);
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);

        // Check if username already exists
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $message = "Error: Username already exists!";
        } else {
            // Add user
            $hashed_password = hashPassword($password);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role, email, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $username, $hashed_password, $role, $email, $first_name, $last_name);
            $stmt->execute();

            $user_id = $conn->insert_id;

            // Create corresponding record in students or teachers table
            if ($role === 'student') {
                // Generate student ID
                $student_id = 'STU' . str_pad($user_id, 3, '0', STR_PAD_LEFT);
                $stmt = $conn->prepare("INSERT INTO students (user_id, student_id, first_name, last_name, email) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $user_id, $student_id, $first_name, $last_name, $email);
                $stmt->execute();
            } elseif ($role === 'teacher') {
                // Generate teacher ID
                $teacher_id = 'TCH' . str_pad($user_id, 3, '0', STR_PAD_LEFT);
                $stmt = $conn->prepare("INSERT INTO teachers (user_id, teacher_id, first_name, last_name, email) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $user_id, $teacher_id, $first_name, $last_name, $email);
                $stmt->execute();
            }

            $message = "User added successfully!";
        }
    } elseif (isset($_POST['update_user'])) {
        // Update user
        $user_id = sanitize($_POST['edit_user_id']);
        $username = sanitize($_POST['edit_username']);
        $role = sanitize($_POST['edit_role']);
        $email = sanitize($_POST['edit_email']);
        $first_name = sanitize($_POST['edit_first_name']);
        $last_name = sanitize($_POST['edit_last_name']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE users SET username=?, role=?, email=?, first_name=?, last_name=? WHERE id=?");
        $stmt->bind_param("sssssi", $username, $role, $email, $first_name, $last_name, $user_id);
        $stmt->execute();

        $message = "User updated successfully!";
    } elseif (isset($_POST['delete_user'])) {
        // Delete user
        $user_id = sanitize($_POST['delete_user_id']);

        $conn = getDBConnection();

        // Delete from students or teachers table first
        $stmt = $conn->prepare("DELETE FROM students WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM teachers WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Delete user
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $message = "User deleted successfully!";
    } elseif (isset($_POST['reset_password'])) {
        // Reset password
        $user_id = sanitize($_POST['reset_user_id']);
        $new_password = $_POST['new_password'];

        $conn = getDBConnection();
        $hashed_password = hashPassword($new_password);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed_password, $user_id);
        $stmt->execute();

        $message = "Password reset successfully!";
    }
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Users - OSMS</title>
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
    <div class="page-header">
      <h2>Manage Users</h2>
      <button class="btn-primary" onclick="showAddModal()">Add New User</button>
    </div>

    <?php if ($message): ?>
      <div class="message <?php echo strpos($message, 'Error') === 0 ? 'error' : 'success'; ?>">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <div class="data-table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>Username</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = getDBConnection();
          $result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

          if ($result->num_rows > 0) {
            while ($user_data = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($user_data['username']) . "</td>";
              echo "<td>" . htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']) . "</td>";
              echo "<td>" . htmlspecialchars($user_data['email']) . "</td>";
              echo "<td><span class='role-badge role-" . htmlspecialchars($user_data['role']) . "'>" . htmlspecialchars(ucfirst($user_data['role'])) . "</span></td>";
              echo "<td>" . date('M d, Y', strtotime($user_data['created_at'])) . "</td>";
              echo "<td class='actions'>";
              echo "<button class='btn-edit' onclick='editUser(" . $user_data['id'] . ")'>Edit</button>";
              echo "<button class='btn-reset' onclick='resetPassword(" . $user_data['id'] . ")'>Reset Password</button>";
              if ($user_data['id'] !== $_SESSION['user_id']) { // Don't allow deleting self
                echo "<button class='btn-delete' onclick='deleteUser(" . $user_data['id'] . ")'>Delete</button>";
              }
              echo "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='6'>No users found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Add User Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New User</h3>
        <span class="close" onclick="closeModal('addModal')">&times;</span>
      </div>
      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" required placeholder="Enter username">
          </div>
          <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
              <option value="">Select Role</option>
              <option value="admin">Admin</option>
              <option value="teacher">Teacher</option>
              <option value="student">Student</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="first_name" required placeholder="Enter first name">
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="last_name" required placeholder="Enter last name">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required placeholder="Enter email address">
          </div>
          <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required placeholder="Enter password">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" name="add_user" class="btn-primary">Add User</button>
          <button type="button" onclick="closeModal('addModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit User Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit User</h3>
        <span class="close" onclick="closeModal('editModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="edit_user_id" id="edit_user_id">
        <div class="form-row">
          <div class="form-group">
            <label>Username *</label>
            <input type="text" name="edit_username" id="edit_username" required>
          </div>
          <div class="form-group">
            <label>Role *</label>
            <select name="edit_role" id="edit_role" required>
              <option value="admin">Admin</option>
              <option value="teacher">Teacher</option>
              <option value="student">Student</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="edit_first_name" id="edit_first_name" required>
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="edit_last_name" id="edit_last_name" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="edit_email" id="edit_email" required>
        </div>
        <div class="form-actions">
          <button type="submit" name="update_user" class="btn-primary">Update User</button>
          <button type="button" onclick="closeModal('editModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Reset Password Modal -->
  <div id="resetModal" class="modal">
    <div class="modal-content small">
      <div class="modal-header">
        <h3>Reset Password</h3>
        <span class="close" onclick="closeModal('resetModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="reset_user_id" id="reset_user_id">
        <div class="form-group">
          <label>New Password *</label>
          <input type="password" name="new_password" required placeholder="Enter new password">
        </div>
        <div class="form-actions">
          <button type="submit" name="reset_password" class="btn-primary">Reset Password</button>
          <button type="button" onclick="closeModal('resetModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content small">
      <div class="modal-header">
        <h3>Confirm Delete</h3>
        <span class="close" onclick="closeModal('deleteModal')">&times;</span>
      </div>
      <p>Are you sure you want to delete this user? This will also remove all associated student/teacher records. This action cannot be undone.</p>
      <form method="post" action="">
        <input type="hidden" name="delete_user_id" id="delete_user_id">
        <div class="form-actions">
          <button type="submit" name="delete_user" class="btn-danger">Delete</button>
          <button type="button" onclick="closeModal('deleteModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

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

    // Modal functions
    function showAddModal() {
      document.getElementById('addModal').style.display = 'block';
    }

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = 'none';
    }

    function editUser(userId) {
      // Fetch user data and populate edit modal
      fetch(`get_user.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('edit_user_id').value = data.id;
          document.getElementById('edit_username').value = data.username;
          document.getElementById('edit_role').value = data.role;
          document.getElementById('edit_first_name').value = data.first_name;
          document.getElementById('edit_last_name').value = data.last_name;
          document.getElementById('edit_email').value = data.email;
          document.getElementById('editModal').style.display = 'block';
        });
    }

    function resetPassword(userId) {
      document.getElementById('reset_user_id').value = userId;
      document.getElementById('resetModal').style.display = 'block';
    }

    function deleteUser(userId) {
      document.getElementById('delete_user_id').value = userId;
      document.getElementById('deleteModal').style.display = 'block';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modals = document.getElementsByClassName('modal');
      for (let modal of modals) {
        if (event.target == modal) {
          modal.style.display = 'none';
        }
      }
    }
  </script>
</body>
</html>