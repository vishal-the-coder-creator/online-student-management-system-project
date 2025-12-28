<?php
// osms.php
// Online Student Management System - Single File Version
// Requirements: PHP, MySQL, XAMPP/WAMP

session_start();

// ---------------- DATABASE CONNECTION ----------------
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // set your MySQL password if any
$DB_NAME = "osms_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// ---------------- HELPER FUNCTIONS ----------------
function require_login() {
    if (empty($_SESSION['user'])) {
        header("Location: ?page=login");
        exit;
    }
}
function has_role($role) {
    return ($_SESSION['user']['role'] ?? '') === $role;
}

// ---------------- ROUTING ----------------
$page = $_GET['page'] ?? 'login';

// ---------------- LOGIN ----------------
if ($page === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $stmt = $conn->prepare("SELECT id, username, password_hash, role, full_name FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($user = $res->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = $user;
                header("Location: ?page=dashboard");
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
    }
    ?>
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post">
        <label>Username <input type="text" name="username" required></label><br>
        <label>Password <input type="password" name="password" required></label><br>
        <button type="submit">Login</button>
    </form>
    <?php
    exit;
}

// ---------------- LOGOUT ----------------
if ($page === 'logout') {
    session_destroy();
    header("Location: ?page=login");
    exit;
}

// ---------------- DASHBOARD ----------------
if ($page === 'dashboard') {
    require_login();
    echo "<h2>Welcome, " . htmlspecialchars($_SESSION['user']['full_name']) . "</h2>";
    echo "<p>Role: " . htmlspecialchars($_SESSION['user']['role']) . "</p>";
    echo "<a href='?page=logout'>Logout</a><hr>";

    if (has_role('admin')) {
        echo "<h3>Admin Options</h3>";
        echo "<a href='?page=students'>Manage Students</a> | ";
        echo "<a href='?page=teachers'>Manage Teachers</a>";
    }
    if (has_role('teacher')) {
        echo "<h3>Teacher Options</h3>";
        echo "<a href='?page=attendance'>Mark Attendance</a> | ";
        echo "<a href='?page=grades'>Enter Grades</a>";
    }
    if (has_role('student')) {
        echo "<h3>Student Options</h3>";
        echo "<a href='?page=profile'>My Profile</a> | ";
        echo "<a href='?page=myattendance'>My Attendance</a> | ";
        echo "<a href='?page=mygrades'>My Grades</a>";
    }
    exit;
}

// ---------------- ADMIN: STUDENTS ----------------
if ($page === 'students') {
    require_login();
    if (!has_role('admin')) die("Access denied.");
    $res = $conn->query("SELECT s.id, s.roll_no, s.class, u.full_name FROM students s JOIN users u ON s.user_id=u.id");
    echo "<h2>Students</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<table border=1><tr><th>ID</th><th>Roll No</th><th>Name</th><th>Class</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['roll_no']}</td><td>{$row['full_name']}</td><td>{$row['class']}</td></tr>";
    }
    echo "</table>";
    exit;
}

// ---------------- ADMIN: TEACHERS ----------------
if ($page === 'teachers') {
    require_login();
    if (!has_role('admin')) die("Access denied.");
    $res = $conn->query("SELECT t.id, u.full_name, t.subject FROM teachers t JOIN users u ON t.user_id=u.id");
    echo "<h2>Teachers</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<table border=1><tr><th>ID</th><th>Name</th><th>Subject</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['full_name']}</td><td>{$row['subject']}</td></tr>";
    }
    echo "</table>";
    exit;
}

// ---------------- TEACHER: ATTENDANCE ----------------
if ($page === 'attendance') {
    require_login();
    if (!has_role('teacher')) die("Access denied.");
    echo "<h2>Mark Attendance</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<p>(Attendance form goes here)</p>";
    exit;
}

// ---------------- TEACHER: GRADES ----------------
if ($page === 'grades') {
    require_login();
    if (!has_role('teacher')) die("Access denied.");
    echo "<h2>Enter Grades</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<p>(Grades form goes here)</p>";
    exit;
}

// ---------------- STUDENT: PROFILE ----------------
if ($page === 'profile') {
    require_login();
    if (!has_role('student')) die("Access denied.");
    $stmt = $conn->prepare("SELECT roll_no, class FROM students WHERE user_id=?");
    $stmt->bind_param("i", $_SESSION['user']['id']);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
    echo "<h2>My Profile</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<p>Name: " . htmlspecialchars($_SESSION['user']['full_name']) . "</p>";
    echo "<p>Roll No: " . htmlspecialchars($profile['roll_no']) . "</p>";
    echo "<p>Class: " . htmlspecialchars($profile['class']) . "</p>";
    exit;
}

// ---------------- STUDENT: ATTENDANCE VIEW ----------------
if ($page === 'myattendance') {
    require_login();
    if (!has_role('student')) die("Access denied.");
    echo "<h2>My Attendance</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<p>(Attendance records displayed here)</p>";
    exit;
}

// ---------------- STUDENT: GRADES VIEW ----------------
if ($page === 'mygrades') {
    require_login();
    if (!has_role('student')) die("Access denied.");
    echo "<h2>My Grades</h2><a href='?page=dashboard'>Back</a><hr>";
    echo "<p>(Grades records displayed here)</p>";
    exit;
}
?>