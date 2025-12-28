<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_student'])) {
        // Add new student
        $student_id = sanitize($_POST['student_id']);
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $date_of_birth = sanitize($_POST['date_of_birth']);
        $address = sanitize($_POST['address']);
        $username = sanitize($_POST['username']);
        $password = hashPassword($_POST['password']);

        $conn = getDBConnection();

        // Start transaction
        $conn->begin_transaction();

        try {
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'student')");
            $stmt->bind_param("sss", $username, $password, $email);
            $stmt->execute();
            $user_id = $conn->insert_id;

            // Insert student
            $stmt = $conn->prepare("INSERT INTO students (user_id, student_id, first_name, last_name, email, phone, date_of_birth, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssss", $user_id, $student_id, $first_name, $last_name, $email, $phone, $date_of_birth, $address);
            $stmt->execute();

            $conn->commit();
            $message = "Student added successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Error adding student: " . $e->getMessage();
        }
    } elseif (isset($_POST['update_student'])) {
        // Update student
        $student_id = sanitize($_POST['edit_student_id']);
        $first_name = sanitize($_POST['edit_first_name']);
        $last_name = sanitize($_POST['edit_last_name']);
        $email = sanitize($_POST['edit_email']);
        $phone = sanitize($_POST['edit_phone']);
        $date_of_birth = sanitize($_POST['edit_date_of_birth']);
        $address = sanitize($_POST['edit_address']);
        $status = sanitize($_POST['edit_status']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE students SET first_name=?, last_name=?, email=?, phone=?, date_of_birth=?, address=?, status=? WHERE id=?");
        $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $phone, $date_of_birth, $address, $status, $student_id);
        $stmt->execute();

        $message = "Student updated successfully!";
    } elseif (isset($_POST['delete_student'])) {
        // Delete student
        $student_id = sanitize($_POST['delete_student_id']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();

        $message = "Student deleted successfully!";
    }
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Students - OSMS</title>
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
      <h2>Manage Students</h2>
      <button class="btn-primary" onclick="showAddModal()">Add New Student</button>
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
            <th>Student ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Enrollment Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = getDBConnection();
          $result = $conn->query("SELECT * FROM students ORDER BY enrollment_date DESC");

          if ($result->num_rows > 0) {
            while ($student = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($student['student_id']) . "</td>";
              echo "<td>" . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . "</td>";
              echo "<td>" . htmlspecialchars($student['email']) . "</td>";
              echo "<td>" . htmlspecialchars($student['phone']) . "</td>";
              echo "<td><span class='status status-" . $student['status'] . "'>" . htmlspecialchars($student['status']) . "</span></td>";
              echo "<td>" . htmlspecialchars($student['enrollment_date']) . "</td>";
              echo "<td class='actions'>";
              echo "<button class='btn-edit' onclick='editStudent(" . $student['id'] . ")'>Edit</button>";
              echo "<button class='btn-delete' onclick='deleteStudent(" . $student['id'] . ")'>Delete</button>";
              echo "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='7'>No students found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Add Student Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Student</h3>
        <span class="close" onclick="closeModal('addModal')">&times;</span>
      </div>
      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>Student ID *</label>
            <input type="text" name="student_id" required>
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
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth">
          </div>
          <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required>
          </div>
        </div>
        <div class="form-group">
          <label>Address</label>
          <textarea name="address" rows="3"></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" name="add_student" class="btn-primary">Add Student</button>
          <button type="button" onclick="closeModal('addModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Student Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Student</h3>
        <span class="close" onclick="closeModal('editModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="edit_student_id" id="edit_student_id">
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
            <label>Date of Birth</label>
            <input type="date" name="edit_date_of_birth" id="edit_date_of_birth">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="edit_status" id="edit_status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="graduated">Graduated</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Address</label>
          <textarea name="edit_address" id="edit_address" rows="3"></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" name="update_student" class="btn-primary">Update Student</button>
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
      <p>Are you sure you want to delete this student? This action cannot be undone.</p>
      <form method="post" action="">
        <input type="hidden" name="delete_student_id" id="delete_student_id">
        <div class="form-actions">
          <button type="submit" name="delete_student" class="btn-danger">Delete</button>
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

    function editStudent(studentId) {
      // Fetch student data and populate edit modal
      fetch(`get_student.php?id=${studentId}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('edit_student_id').value = data.id;
          document.getElementById('edit_first_name').value = data.first_name;
          document.getElementById('edit_last_name').value = data.last_name;
          document.getElementById('edit_email').value = data.email;
          document.getElementById('edit_phone').value = data.phone;
          document.getElementById('edit_date_of_birth').value = data.date_of_birth;
          document.getElementById('edit_address').value = data.address;
          document.getElementById('edit_status').value = data.status;
          document.getElementById('editModal').style.display = 'block';
        });
    }

    function deleteStudent(studentId) {
      document.getElementById('delete_student_id').value = studentId;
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