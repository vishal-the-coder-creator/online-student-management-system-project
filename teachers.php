<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_teacher'])) {
        // Add new teacher
        $teacher_id = sanitize($_POST['teacher_id']);
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $department = sanitize($_POST['department']);
        $username = sanitize($_POST['username']);
        $password = hashPassword($_POST['password']);

        $conn = getDBConnection();

        // Start transaction
        $conn->begin_transaction();

        try {
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'teacher')");
            $stmt->bind_param("sss", $username, $password, $email);
            $stmt->execute();
            $user_id = $conn->insert_id;

            // Insert teacher
            $stmt = $conn->prepare("INSERT INTO teachers (user_id, teacher_id, first_name, last_name, email, phone, department) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssss", $user_id, $teacher_id, $first_name, $last_name, $email, $phone, $department);
            $stmt->execute();

            $conn->commit();
            $message = "Teacher added successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Error adding teacher: " . $e->getMessage();
        }
    } elseif (isset($_POST['update_teacher'])) {
        // Update teacher
        $teacher_id = sanitize($_POST['edit_teacher_id']);
        $first_name = sanitize($_POST['edit_first_name']);
        $last_name = sanitize($_POST['edit_last_name']);
        $email = sanitize($_POST['edit_email']);
        $phone = sanitize($_POST['edit_phone']);
        $department = sanitize($_POST['edit_department']);
        $status = sanitize($_POST['edit_status']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE teachers SET first_name=?, last_name=?, email=?, phone=?, department=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $phone, $department, $status, $teacher_id);
        $stmt->execute();

        $message = "Teacher updated successfully!";
    } elseif (isset($_POST['delete_teacher'])) {
        // Delete teacher
        $teacher_id = sanitize($_POST['delete_teacher_id']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
        $stmt->bind_param("i", $teacher_id);
        $stmt->execute();

        $message = "Teacher deleted successfully!";
    }
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Teachers - OSMS</title>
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
      <h2>Manage Teachers</h2>
      <button class="btn-primary" onclick="showAddModal()">Add New Teacher</button>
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
            <th>Teacher ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Status</th>
            <th>Hire Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = getDBConnection();
          $result = $conn->query("SELECT * FROM teachers ORDER BY hire_date DESC");

          if ($result->num_rows > 0) {
            while ($teacher = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($teacher['teacher_id']) . "</td>";
              echo "<td>" . htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) . "</td>";
              echo "<td>" . htmlspecialchars($teacher['email']) . "</td>";
              echo "<td>" . htmlspecialchars($teacher['phone']) . "</td>";
              echo "<td>" . htmlspecialchars($teacher['department']) . "</td>";
              echo "<td><span class='status status-" . $teacher['status'] . "'>" . htmlspecialchars($teacher['status']) . "</span></td>";
              echo "<td>" . htmlspecialchars($teacher['hire_date']) . "</td>";
              echo "<td class='actions'>";
              echo "<button class='btn-edit' onclick='editTeacher(" . $teacher['id'] . ")'>Edit</button>";
              echo "<button class='btn-delete' onclick='deleteTeacher(" . $teacher['id'] . ")'>Delete</button>";
              echo "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='8'>No teachers found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Add Teacher Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Teacher</h3>
        <span class="close" onclick="closeModal('addModal')">&times;</span>
      </div>
      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>Teacher ID *</label>
            <input type="text" name="teacher_id" required>
          </div>
          <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="first_name" required>
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="last_name" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Department *</label>
            <select name="department" required>
              <option value="">Select Department</option>
              <option value="Computer Science">Computer Science</option>
              <option value="Mathematics">Mathematics</option>
              <option value="English Literature">English Literature</option>
              <option value="Physics">Physics</option>
              <option value="Chemistry">Chemistry</option>
              <option value="Biology">Biology</option>
              <option value="History">History</option>
              <option value="Geography">Geography</option>
            </select>
          </div>
          <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" name="add_teacher" class="btn-primary">Add Teacher</button>
          <button type="button" onclick="closeModal('addModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Teacher Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Teacher</h3>
        <span class="close" onclick="closeModal('editModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="edit_teacher_id" id="edit_teacher_id">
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
        <div class="form-row">
          <div class="form-group">
            <label>Email *</label>
            <input type="email" name="edit_email" id="edit_email" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="edit_phone" id="edit_phone">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Department *</label>
            <select name="edit_department" id="edit_department" required>
              <option value="Computer Science">Computer Science</option>
              <option value="Mathematics">Mathematics</option>
              <option value="English Literature">English Literature</option>
              <option value="Physics">Physics</option>
              <option value="Chemistry">Chemistry</option>
              <option value="Biology">Biology</option>
              <option value="History">History</option>
              <option value="Geography">Geography</option>
            </select>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="edit_status" id="edit_status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" name="update_teacher" class="btn-primary">Update Teacher</button>
          <button type="button" onclick="closeModal('editModal')" class="btn-secondary">Cancel</button>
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
      <p>Are you sure you want to delete this teacher? This action cannot be undone.</p>
      <form method="post" action="">
        <input type="hidden" name="delete_teacher_id" id="delete_teacher_id">
        <div class="form-actions">
          <button type="submit" name="delete_teacher" class="btn-danger">Delete</button>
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

    function editTeacher(teacherId) {
      // Fetch teacher data and populate edit modal
      fetch(`get_teacher.php?id=${teacherId}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('edit_teacher_id').value = data.id;
          document.getElementById('edit_first_name').value = data.first_name;
          document.getElementById('edit_last_name').value = data.last_name;
          document.getElementById('edit_email').value = data.email;
          document.getElementById('edit_phone').value = data.phone;
          document.getElementById('edit_department').value = data.department;
          document.getElementById('edit_status').value = data.status;
          document.getElementById('editModal').style.display = 'block';
        });
    }

    function deleteTeacher(teacherId) {
      document.getElementById('delete_teacher_id').value = teacherId;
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