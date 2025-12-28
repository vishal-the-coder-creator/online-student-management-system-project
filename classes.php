<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_class'])) {
        // Add new class
        $class_name = sanitize($_POST['class_name']);
        $class_code = sanitize($_POST['class_code']);
        $teacher_id = (int)$_POST['teacher_id'];
        $subject_id = (int)$_POST['subject_id'];
        $schedule = sanitize($_POST['schedule']);
        $room = sanitize($_POST['room']);
        $capacity = (int)$_POST['capacity'];

        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO classes (class_name, class_code, teacher_id, subject_id, schedule, room, capacity) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiissi", $class_name, $class_code, $teacher_id, $subject_id, $schedule, $room, $capacity);
        $stmt->execute();

        $message = "Class added successfully!";
    } elseif (isset($_POST['update_class'])) {
        // Update class
        $class_id = sanitize($_POST['edit_class_id']);
        $class_name = sanitize($_POST['edit_class_name']);
        $class_code = sanitize($_POST['edit_class_code']);
        $teacher_id = (int)$_POST['edit_teacher_id'];
        $subject_id = (int)$_POST['edit_subject_id'];
        $schedule = sanitize($_POST['edit_schedule']);
        $room = sanitize($_POST['edit_room']);
        $capacity = (int)$_POST['edit_capacity'];

        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE classes SET class_name=?, class_code=?, teacher_id=?, subject_id=?, schedule=?, room=?, capacity=? WHERE id=?");
        $stmt->bind_param("ssiissii", $class_name, $class_code, $teacher_id, $subject_id, $schedule, $room, $capacity, $class_id);
        $stmt->execute();

        $message = "Class updated successfully!";
    } elseif (isset($_POST['delete_class'])) {
        // Delete class
        $class_id = sanitize($_POST['delete_class_id']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM classes WHERE id=?");
        $stmt->bind_param("i", $class_id);
        $stmt->execute();

        $message = "Class deleted successfully!";
    }
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Classes - OSMS</title>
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
      <h2>Manage Classes</h2>
      <button class="btn-primary" onclick="showAddModal()">Add New Class</button>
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
            <th>Class Code</th>
            <th>Class Name</th>
            <th>Subject</th>
            <th>Teacher</th>
            <th>Schedule</th>
            <th>Room</th>
            <th>Capacity</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = getDBConnection();
          $result = $conn->query("
            SELECT c.*, s.subject_name, t.first_name, t.last_name
            FROM classes c
            LEFT JOIN subjects s ON c.subject_id = s.id
            LEFT JOIN teachers t ON c.teacher_id = t.id
            ORDER BY c.class_code
          ");

          if ($result->num_rows > 0) {
            while ($class = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($class['class_code']) . "</td>";
              echo "<td>" . htmlspecialchars($class['class_name']) . "</td>";
              echo "<td>" . htmlspecialchars($class['subject_name'] ?? 'N/A') . "</td>";
              echo "<td>" . htmlspecialchars(($class['first_name'] ?? '') . ' ' . ($class['last_name'] ?? '')) . "</td>";
              echo "<td>" . htmlspecialchars($class['schedule']) . "</td>";
              echo "<td>" . htmlspecialchars($class['room']) . "</td>";
              echo "<td>" . htmlspecialchars($class['capacity']) . "</td>";
              echo "<td class='actions'>";
              echo "<button class='btn-edit' onclick='editClass(" . $class['id'] . ")'>Edit</button>";
              echo "<button class='btn-delete' onclick='deleteClass(" . $class['id'] . ")'>Delete</button>";
              echo "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='8'>No classes found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Add Class Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Class</h3>
        <span class="close" onclick="closeModal('addModal')">&times;</span>
      </div>
      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>Class Code *</label>
            <input type="text" name="class_code" required placeholder="e.g., CS101-001">
          </div>
          <div class="form-group">
            <label>Class Name *</label>
            <input type="text" name="class_name" required placeholder="e.g., Computer Science 101 - Section 1">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Subject *</label>
            <select name="subject_id" required>
              <option value="">Select Subject</option>
              <?php
              $subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");
              while ($subject = $subjects->fetch_assoc()) {
                echo "<option value='" . $subject['id'] . "'>" . htmlspecialchars($subject['subject_name']) . " (" . htmlspecialchars($subject['subject_code']) . ")</option>";
              }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label>Teacher *</label>
            <select name="teacher_id" required>
              <option value="">Select Teacher</option>
              <?php
              $teachers = $conn->query("SELECT t.*, u.username FROM teachers t JOIN users u ON t.user_id = u.id ORDER BY t.first_name");
              while ($teacher = $teachers->fetch_assoc()) {
                echo "<option value='" . $teacher['id'] . "'>" . htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) . " (" . htmlspecialchars($teacher['username']) . ")</option>";
              }
              ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Schedule *</label>
            <input type="text" name="schedule" required placeholder="e.g., Mon/Wed 10:00-11:30 AM">
          </div>
          <div class="form-group">
            <label>Room *</label>
            <input type="text" name="room" required placeholder="e.g., Room 101">
          </div>
        </div>
        <div class="form-group">
          <label>Capacity *</label>
          <input type="number" name="capacity" required min="1" max="100" value="30">
        </div>
        <div class="form-actions">
          <button type="submit" name="add_class" class="btn-primary">Add Class</button>
          <button type="button" onclick="closeModal('addModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Class Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Class</h3>
        <span class="close" onclick="closeModal('editModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="edit_class_id" id="edit_class_id">
        <div class="form-row">
          <div class="form-group">
            <label>Class Code *</label>
            <input type="text" name="edit_class_code" id="edit_class_code" required>
          </div>
          <div class="form-group">
            <label>Class Name *</label>
            <input type="text" name="edit_class_name" id="edit_class_name" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Subject *</label>
            <select name="edit_subject_id" id="edit_subject_id" required>
              <option value="">Select Subject</option>
              <?php
              $subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");
              while ($subject = $subjects->fetch_assoc()) {
                echo "<option value='" . $subject['id'] . "'>" . htmlspecialchars($subject['subject_name']) . " (" . htmlspecialchars($subject['subject_code']) . ")</option>";
              }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label>Teacher *</label>
            <select name="edit_teacher_id" id="edit_teacher_id" required>
              <option value="">Select Teacher</option>
              <?php
              $teachers = $conn->query("SELECT t.*, u.username FROM teachers t JOIN users u ON t.user_id = u.id ORDER BY t.first_name");
              while ($teacher = $teachers->fetch_assoc()) {
                echo "<option value='" . $teacher['id'] . "'>" . htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) . " (" . htmlspecialchars($teacher['username']) . ")</option>";
              }
              ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Schedule *</label>
            <input type="text" name="edit_schedule" id="edit_schedule" required>
          </div>
          <div class="form-group">
            <label>Room *</label>
            <input type="text" name="edit_room" id="edit_room" required>
          </div>
        </div>
        <div class="form-group">
          <label>Capacity *</label>
          <input type="number" name="edit_capacity" id="edit_capacity" required min="1" max="100">
        </div>
        <div class="form-actions">
          <button type="submit" name="update_class" class="btn-primary">Update Class</button>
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
      <p>Are you sure you want to delete this class? This action cannot be undone.</p>
      <form method="post" action="">
        <input type="hidden" name="delete_class_id" id="delete_class_id">
        <div class="form-actions">
          <button type="submit" name="delete_class" class="btn-danger">Delete</button>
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

    function editClass(classId) {
      // Fetch class data and populate edit modal
      fetch(`get_class.php?id=${classId}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('edit_class_id').value = data.id;
          document.getElementById('edit_class_code').value = data.class_code;
          document.getElementById('edit_class_name').value = data.class_name;
          document.getElementById('edit_subject_id').value = data.subject_id;
          document.getElementById('edit_teacher_id').value = data.teacher_id;
          document.getElementById('edit_schedule').value = data.schedule;
          document.getElementById('edit_room').value = data.room;
          document.getElementById('edit_capacity').value = data.capacity;
          document.getElementById('editModal').style.display = 'block';
        });
    }

    function deleteClass(classId) {
      document.getElementById('delete_class_id').value = classId;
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