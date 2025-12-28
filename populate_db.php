<?php
require_once 'config.php';

try {
    $conn = getDBConnection();

    // Add more sample users
    $users = [
        ['student2', 'student2@osms.edu', 'student'],
        ['student3', 'student3@osms.edu', 'student'],
        ['student4', 'student4@osms.edu', 'student'],
        ['student5', 'student5@osms.edu', 'student'],
        ['teacher2', 'teacher2@osms.edu', 'teacher'],
        ['teacher3', 'teacher3@osms.edu', 'teacher']
    ];

    echo "Adding more users...\n";
    foreach ($users as $user) {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $user[0], password_hash('password', PASSWORD_DEFAULT), $user[1], $user[2]);
        $stmt->execute();
        echo "Added user: {$user[0]}\n";
    }

    // Add more students
    $students = [
        [4, 'STU002', 'Alice', 'Johnson', 'student2@osms.edu', '234-567-8901', '1999-05-20', '456 Oak Ave, City, State'],
        [5, 'STU003', 'Bob', 'Williams', 'student3@osms.edu', '345-678-9012', '2000-08-15', '789 Pine St, City, State'],
        [6, 'STU004', 'Carol', 'Brown', 'student4@osms.edu', '456-789-0123', '1998-12-10', '321 Elm St, City, State'],
        [7, 'STU005', 'David', 'Davis', 'student5@osms.edu', '567-890-1234', '2001-03-25', '654 Maple Ave, City, State']
    ];

    echo "\nAdding more students...\n";
    foreach ($students as $student) {
        $stmt = $conn->prepare("INSERT INTO students (user_id, student_id, first_name, last_name, email, phone, date_of_birth, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $student[0], $student[1], $student[2], $student[3], $student[4], $student[5], $student[6], $student[7]);
        $stmt->execute();
        echo "Added student: {$student[2]} {$student[3]}\n";
    }

    // Add more teachers
    $teachers = [
        [8, 'TCH002', 'Michael', 'Anderson', 'teacher2@osms.edu', '678-901-2345', 'Mathematics'],
        [9, 'TCH003', 'Sarah', 'Wilson', 'teacher3@osms.edu', '789-012-3456', 'English Literature']
    ];

    echo "\nAdding more teachers...\n";
    foreach ($teachers as $teacher) {
        $stmt = $conn->prepare("INSERT INTO teachers (user_id, teacher_id, first_name, last_name, email, phone, department) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $teacher[0], $teacher[1], $teacher[2], $teacher[3], $teacher[4], $teacher[5], $teacher[6]);
        $stmt->execute();
        echo "Added teacher: {$teacher[2]} {$teacher[3]}\n";
    }

    // Add more subjects
    $subjects = [
        ['CS201', 'Advanced Programming', 'Object-oriented programming and design patterns', 4],
        ['MATH101', 'Calculus I', 'Introduction to differential and integral calculus', 4],
        ['ENG201', 'Advanced English', 'Literature analysis and writing skills', 3],
        ['PHY101', 'Physics I', 'Mechanics and thermodynamics', 4],
        ['CHEM101', 'Chemistry I', 'Basic chemical principles and reactions', 4],
        ['BIO101', 'Biology I', 'Cell biology and genetics', 4]
    ];

    echo "\nAdding more subjects...\n";
    foreach ($subjects as $subject) {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, description, credits) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $subject[0], $subject[1], $subject[2], $subject[3]);
        $stmt->execute();
        echo "Added subject: {$subject[1]}\n";
    }

    // Add more classes
    $classes = [
        ['CS201-001', 'CS201-001', 3, 1, 'Fall', '2024', 'Mon/Wed/Fri 09:00-10:30', 'Room 101', 35],
        ['MATH101-001', 'MATH101-001', 4, 2, 'Fall', '2024', 'Tue/Thu 11:00-12:30', 'Room 201', 30],
        ['ENG201-001', 'ENG201-001', 5, 3, 'Fall', '2024', 'Mon/Wed 13:00-14:30', 'Room 301', 25],
        ['PHY101-001', 'PHY101-001', 6, 1, 'Spring', '2025', 'Tue/Thu 08:00-09:30', 'Lab 101', 20],
        ['CHEM101-001', 'CHEM101-001', 7, 2, 'Spring', '2025', 'Mon/Wed/Fri 10:00-11:30', 'Lab 201', 24],
        ['BIO101-001', 'BIO101-001', 8, 3, 'Spring', '2025', 'Tue/Thu 14:00-15:30', 'Lab 301', 22]
    ];

    echo "\nAdding more classes...\n";
    foreach ($classes as $class) {
        $stmt = $conn->prepare("INSERT INTO classes (class_name, class_code, subject_id, teacher_id, semester, academic_year, schedule, room, capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiissssi", $class[0], $class[1], $class[2], $class[3], $class[4], $class[5], $class[6], $class[7], $class[8]);
        $stmt->execute();
        echo "Added class: {$class[0]}\n";
    }

    // Enroll students in classes
    $enrollments = [
        [1, 1], [1, 2], [1, 3], // Student 1 (John Doe)
        [2, 1], [2, 4], [2, 5], // Student 2 (Alice Johnson)
        [3, 2], [3, 3], [3, 6], // Student 3 (Bob Williams)
        [4, 4], [4, 5], [4, 6], // Student 4 (Carol Brown)
        [5, 1], [5, 2], [5, 3]  // Student 5 (David Davis)
    ];

    echo "\nEnrolling students in classes...\n";
    foreach ($enrollments as $enrollment) {
        $stmt = $conn->prepare("INSERT INTO student_classes (student_id, class_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $enrollment[0], $enrollment[1]);
        $stmt->execute();
    }
    echo "Student enrollments completed.\n";

    // Add sample attendance data
    echo "\nAdding sample attendance data...\n";
    $attendance_data = [];
    $start_date = strtotime('2024-09-01');
    $end_date = strtotime('2024-12-20');

    for ($date = $start_date; $date <= $end_date; $date += 86400) {
        $day_of_week = date('N', $date); // 1 = Monday, 7 = Sunday

        // Only add attendance for weekdays
        if ($day_of_week <= 5) {
            $date_str = date('Y-m-d', $date);

            // Add attendance for each student-class combination
            foreach ($enrollments as $enrollment) {
                $status = (rand(1, 10) > 1) ? 'present' : ((rand(1, 5) == 1) ? 'absent' : 'late');
                $attendance_data[] = [$enrollment[0], $enrollment[1], $date_str, $status, rand(1, 3)]; // teacher_id
            }
        }
    }

    foreach ($attendance_data as $attendance) {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, class_id, attendance_date, status, marked_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iissi", $attendance[0], $attendance[1], $attendance[2], $attendance[3], $attendance[4]);
        $stmt->execute();
    }
    echo "Attendance data added.\n";

    // Add sample grades
    echo "\nAdding sample grades...\n";
    $grade_types = ['assignment', 'quiz', 'midterm', 'final', 'project'];
    $grades_data = [];

    foreach ($enrollments as $enrollment) {
        foreach ($grade_types as $type) {
            $grade_value = rand(60, 100) + (rand(0, 99) / 100); // Random grade between 60-100
            $max_points = ($type == 'final') ? 100 : (($type == 'midterm') ? 50 : 25);
            $weight = ($type == 'final') ? 0.4 : (($type == 'midterm') ? 0.3 : 0.1);
            $description = ucfirst($type) . " " . rand(1, 3);

            $grades_data[] = [
                $enrollment[0], $enrollment[1], $type, $grade_value, $max_points, $weight, $description, date('Y-m-d'), rand(1, 3)
            ];
        }
    }

    foreach ($grades_data as $grade) {
        $stmt = $conn->prepare("INSERT INTO grades (student_id, class_id, grade_type, grade_value, max_points, weight, description, graded_date, graded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdddssi", $grade[0], $grade[1], $grade[2], $grade[3], $grade[4], $grade[5], $grade[6], $grade[7], $grade[8]);
        $stmt->execute();
    }
    echo "Grades data added.\n";

    // Add sample announcements
    echo "\nAdding sample announcements...\n";
    $announcements = [
        ['Welcome to Fall Semester 2024', 'Welcome students and faculty to the new academic year. Classes begin on September 1st.', 'all', 'high'],
        ['Library Hours Extended', 'The library will now be open until 10 PM on weekdays for exam preparation.', 'all', 'medium'],
        ['Teacher Training Session', 'All teachers are required to attend the technology training session on August 25th.', 'teachers', 'high'],
        ['Student Orientation', 'New students, please attend the orientation session on August 30th at 9 AM.', 'students', 'high'],
        ['Grade Submission Deadline', 'All grades must be submitted by December 20th. Late submissions will not be accepted.', 'teachers', 'medium'],
        ['Holiday Schedule', 'Classes will be cancelled on December 25th and 26th for the holidays.', 'all', 'high']
    ];

    foreach ($announcements as $announcement) {
        $stmt = $conn->prepare("INSERT INTO announcements (title, content, target_audience, priority) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $announcement[0], $announcement[1], $announcement[2], $announcement[3]);
        $stmt->execute();
        echo "Added announcement: {$announcement[0]}\n";
    }

    echo "\n✅ Database population completed successfully!\n";
    echo "📊 Summary:\n";
    echo "- Added 6 more users (4 students, 2 teachers)\n";
    echo "- Added 4 more students with complete profiles\n";
    echo "- Added 2 more teachers\n";
    echo "- Added 6 more subjects\n";
    echo "- Added 6 more classes with schedules\n";
    echo "- Enrolled students in multiple classes\n";
    echo "- Generated attendance data for the semester\n";
    echo "- Added comprehensive grade data\n";
    echo "- Created system announcements\n";

} catch (Exception $e) {
    echo "❌ Error populating database: " . $e->getMessage() . "\n";
}
?>