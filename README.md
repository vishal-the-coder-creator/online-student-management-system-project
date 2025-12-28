# Online Student Management System (OSMS)

A comprehensive web-based student management system built with PHP, MySQL, HTML, CSS, and JavaScript. This system provides role-based access for administrators, teachers, and students to manage academic data efficiently.

## Features

### Admin Dashboard
- **Full System Access**: Complete control over all system functions
- **Student Management**: Add, edit, delete, and view student records
- **Teacher Management**: Manage teacher information and assignments
- **User Management**: Control system users and permissions
- **Subject & Class Management**: Create and manage subjects and classes
- **Attendance Tracking**: Monitor student attendance across all classes
- **Grade Management**: Oversee all grading activities
- **System Reports**: Generate comprehensive reports and analytics

### Teacher Dashboard
- **Academic Access**: Manage assigned classes and students
- **Attendance Management**: Mark daily attendance for their classes
- **Grade Entry**: Enter grades for assignments, quizzes, and exams
- **Class Management**: View and manage assigned classes
- **Student Reports**: Access student performance data for their classes

### Student Dashboard
- **Personal Data Access**: View personal profile and academic information
- **Grade Reports**: Check grades and academic performance
- **Attendance Records**: Monitor attendance history and statistics
- **Class Enrollment**: View enrolled classes and schedules
- **Academic Progress**: Track progress and receive announcements

## System Requirements

- **Web Server**: Apache (XAMPP recommended)
- **Database**: MySQL 5.7+
- **PHP**: 7.4+ with mysqli extension
- **Browser**: Modern web browser with JavaScript enabled

## Installation & Setup

### 1. Environment Setup
1. Install XAMPP or similar web server with PHP and MySQL
2. Start Apache and MySQL services
3. Copy the `osms` folder to `C:\xampp\htdocs\`

### 2. Database Setup
The database is automatically set up when you first access the system. The setup script creates:
- Database: `osms_db`
- All necessary tables (users, students, teachers, subjects, classes, etc.)
- Sample data with default accounts

### 3. Access the System
1. Open your browser and go to: `http://localhost/osms/`
2. Use the following default login credentials:

#### Default Accounts
- **Administrator**: `admin` / `password`
- **Teacher**: `teacher1` / `password`
- **Student**: `student1` / `password`

## File Structure

```
osms/
├── config.php              # Database configuration and helper functions
├── database_setup.sql      # Database schema and sample data
├── index.php               # Login page with role-based authentication
├── dashboard.php           # Role-based dashboard redirect
├── admin_dashboard.php     # Administrator dashboard
├── teacher_dashboard.php   # Teacher dashboard
├── student_dashboard.php   # Student dashboard
├── logout.php              # Logout handler
├── students.php            # Student management (Admin)
├── teachers.php            # Teacher management (Admin)
├── get_student.php         # AJAX endpoint for student data
├── setup.php               # Database setup interface
├── students.html           # Legacy static student page
├── students.js             # Legacy student management JavaScript
├── teachers.html           # Legacy teacher management page
├── teachers.js             # Legacy teacher management JavaScript
├── users.html              # Legacy user management page
├── users.js                # Legacy user management JavaScript
├── attendance.html         # Legacy attendance management page
├── attendance.js           # Legacy attendance management JavaScript
├── grades.html             # Legacy grade management page
├── grades.js               # Legacy grade management JavaScript
├── student_profile.html    # Legacy student profile page
├── student_profile.js      # Legacy student profile JavaScript
├── student_grades.html     # Legacy student grades page
├── student_grades.js       # Legacy student grades JavaScript
├── student_attendance.html # Legacy student attendance page
├── student_attendance.js   # Legacy student attendance JavaScript
├── style.css               # Main stylesheet with responsive design
├── osms.php                # Original PHP single-file version
├── hash.php                # Password hash utility
└── README.md               # This file
```

## Database Schema

### Core Tables
- **users**: Authentication and role management
- **students**: Student personal and academic information
- **teachers**: Teacher information and assignments
- **subjects**: Academic subjects and course details
- **classes**: Class schedules and teacher assignments
- **student_classes**: Student enrollment in classes
- **attendance**: Daily attendance records
- **grades**: Grade entries for various assessments
- **announcements**: System-wide announcements

## Security Features

- **Password Hashing**: Bcrypt password hashing for secure storage
- **Role-Based Access**: Strict access control based on user roles
- **Session Management**: Secure PHP session handling
- **Input Sanitization**: Protection against SQL injection and XSS
- **CSRF Protection**: Form validation and secure data handling

## Usage Guide

### For Administrators
1. Login with admin credentials
2. Access full system management from the admin dashboard
3. Manage users, students, teachers, subjects, and classes
4. Monitor attendance and grades across the system
5. Generate reports and system analytics

### For Teachers
1. Login with teacher credentials
2. View assigned classes and schedules
3. Mark attendance for students in your classes
4. Enter grades for assignments and assessments
5. Access student performance reports

### For Students
1. Login with student credentials
2. View personal profile and enrolled classes
3. Check grades and attendance records
4. Monitor academic progress and announcements

## API Endpoints

- `GET /get_student.php?id={student_id}` - Retrieve student data (Admin only)
- `POST /students.php` - CRUD operations for students (Admin only)
- `POST /teachers.php` - CRUD operations for teachers (Admin only)

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Troubleshooting

### Common Issues
1. **Database Connection Error**: Ensure MySQL is running and credentials are correct in `config.php`
2. **Permission Denied**: Check file permissions and PHP configuration
3. **Page Not Loading**: Verify Apache is running and files are in the correct directory
4. **Login Issues**: Ensure database is set up and default accounts exist

### Reset Database
If you need to reset the database:
1. Access phpMyAdmin or MySQL command line
2. Drop the `osms_db` database
3. Re-access the application - it will auto-setup again

## Development

### Adding New Features
1. Update database schema in `database_setup.sql`
2. Add PHP logic in appropriate files
3. Update CSS in `style.css` for styling
4. Test across all user roles

### Code Standards
- Use prepared statements for all database queries
- Validate and sanitize all user inputs
- Follow role-based access control patterns
- Maintain responsive design principles

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please check the troubleshooting section or create an issue in the project repository.
```

## Installation & Setup

1. **Prerequisites**
   - Web server (Apache/Nginx)
   - PHP 7.4 or higher (for PHP version)
   - Modern web browser

2. **Installation**
   - Copy all files to your web server's document root
   - For XAMPP: Place in `htdocs/osms/`
   - For local development: Use any web server

3. **Database Setup** (for PHP version)
   - Create a MySQL database named `osms_db`
   - Import the database schema (if available)
   - Update database credentials in `osms.php`

4. **Access the Application**
   - Open your browser and navigate to `http://localhost/osms/`
   - Default login credentials (if using PHP version):
     - Username: admin
     - Password: admin123

## Usage

### For Administrators
1. Log in with admin credentials
2. Use the dashboard to navigate to different management sections
3. Manage students, teachers, and users
4. Monitor attendance and grades

### For Teachers
1. Log in with teacher credentials
2. Mark attendance for assigned classes
3. Enter grades for students
4. View student reports

### For Students
1. Log in with student credentials
2. View personal profile and academic information
3. Check grades and attendance records
4. Monitor academic progress

## Features Overview

### Student Management
- Add new students with complete profile information
- Edit existing student records
- Search and filter students by class, name, or roll number
- Export student data to CSV
- View detailed student profiles

### Teacher Management
- Manage teacher information and qualifications
- Assign subjects to teachers
- Track teaching experience
- Export teacher data

### Attendance System
- Mark daily attendance for classes
- View attendance history and statistics
- Generate attendance reports
- Calendar view for easy navigation
- Track attendance percentages

### Grade Management
- Enter grades for different assessment types
- Automatic grade calculation based on marks
- Generate grade reports
- Track student performance trends
- Export grade data

### User Management
- Create and manage system users
- Assign roles (Admin, Teacher, Student)
- Control user access and permissions
- Activate/deactivate user accounts

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP (optional, for full functionality)
- **Database**: MySQL (optional)
- **Styling**: Custom CSS with modern design principles
- **JavaScript**: Vanilla JavaScript for interactivity

## Browser Compatibility

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For support or questions, please create an issue in the repository or contact the development team.

---

**Note**: This is a demonstration version with sample data. For production use, implement proper database integration and security measures.