<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_subject'])) {
        // Add new subject
        $subject_code = sanitize($_POST['subject_code']);
        $subject_name = sanitize($_POST['subject_name']);
        $description = sanitize($_POST['description']);
        $credits = (int)$_POST['credits'];

        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, description, credits) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $subject_code, $subject_name, $description, $credits);
        $stmt->execute();

        $message = "Subject added successfully!";
    } elseif (isset($_POST['update_subject'])) {
        // Update subject
        $subject_id = sanitize($_POST['edit_subject_id']);
        $subject_code = sanitize($_POST['edit_subject_code']);
        $subject_name = sanitize($_POST['edit_subject_name']);
        $description = sanitize($_POST['edit_description']);
        $credits = (int)$_POST['edit_credits'];

        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE subjects SET subject_code=?, subject_name=?, description=?, credits=? WHERE id=?");
        $stmt->bind_param("sssii", $subject_code, $subject_name, $description, $credits, $subject_id);
        $stmt->execute();

        $message = "Subject updated successfully!";
    } elseif (isset($_POST['delete_subject'])) {
        // Delete subject
        $subject_id = sanitize($_POST['delete_subject_id']);

        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM subjects WHERE id=?");
        $stmt->bind_param("i", $subject_id);
        $stmt->execute();

        $message = "Subject deleted successfully!";
    }
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Subjects - OSMS</title>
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
      <h2>Manage Subjects</h2>
      <button class="btn-primary" onclick="showAddModal()">Add New Subject</button>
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
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Description</th>
            <th>Credits</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = getDBConnection();
          $result = $conn->query("SELECT * FROM subjects ORDER BY subject_code");

          if ($result->num_rows > 0) {
            while ($subject = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($subject['subject_code']) . "</td>";
              echo "<td>" . htmlspecialchars($subject['subject_name']) . "</td>";
              echo "<td>" . htmlspecialchars(substr($subject['description'], 0, 50)) . (strlen($subject['description']) > 50 ? '...' : '') . "</td>";
              echo "<td>" . htmlspecialchars($subject['credits']) . "</td>";
              echo "<td class='actions'>";
              echo "<button class='btn-edit' onclick='editSubject(" . $subject['id'] . ")'>Edit</button>";
              echo "<button class='btn-delete' onclick='deleteSubject(" . $subject['id'] . ")'>Delete</button>";
              echo "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='5'>No subjects found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Add Subject Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Subject</h3>
        <span class="close" onclick="closeModal('addModal')">&times;</span>
      </div>
      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>Subject Code *</label>
            <input type="text" name="subject_code" required placeholder="e.g., CS101">
          </div>
          <div class="form-group">
            <label>Credits *</label>
            <input type="number" name="credits" required min="1" max="6" value="3">
          </div>
        </div>
        <div class="form-group">
          <label>Subject Name *</label>
          <input type="text" name="subject_name" required placeholder="e.g., Introduction to Computer Science">
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" rows="3" placeholder="Brief description of the subject"></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" name="add_subject" class="btn-primary">Add Subject</button>
          <button type="button" onclick="closeModal('addModal')" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Subject Modal -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Subject</h3>
        <span class="close" onclick="closeModal('editModal')">&times;</span>
      </div>
      <form method="post" action="">
        <input type="hidden" name="edit_subject_id" id="edit_subject_id">
        <div class="form-row">
          <div class="form-group">
            <label>Subject Code *</label>
            <input type="text" name="edit_subject_code" id="edit_subject_code" required>
          </div>
          <div class="form-group">
            <label>Credits *</label>
            <input type="number" name="edit_credits" id="edit_credits" required min="1" max="6">
          </div>
        </div>
        <div class="form-group">
          <label>Subject Name *</label>
          <input type="text" name="edit_subject_name" id="edit_subject_name" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="edit_description" id="edit_description" rows="3"></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" name="update_subject" class="btn-primary">Update Subject</button>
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
      <p>Are you sure you want to delete this subject? This action cannot be undone.</p>
      <form method="post" action="">
        <input type="hidden" name="delete_subject_id" id="delete_subject_id">
        <div class="form-actions">
          <button type="submit" name="delete_subject" class="btn-danger">Delete</button>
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

    function editSubject(subjectId) {
      // Fetch subject data and populate edit modal
      fetch(`get_subject.php?id=${subjectId}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('edit_subject_id').value = data.id;
          document.getElementById('edit_subject_code').value = data.subject_code;
          document.getElementById('edit_subject_name').value = data.subject_name;
          document.getElementById('edit_description').value = data.description;
          document.getElementById('edit_credits').value = data.credits;
          document.getElementById('editModal').style.display = 'block';
        });
    }

    function deleteSubject(subjectId) {
      document.getElementById('delete_subject_id').value = subjectId;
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