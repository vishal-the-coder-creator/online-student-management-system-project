// student_grades.js - Student Grades JavaScript

// Sample grades data for the current student (in a real app, this would come from a database)
const studentGrades = [
  { subject: 'Mathematics', examType: 'midterm', marks: 85, totalMarks: 100, percentage: 85, grade: 'B+', date: '2024-12-15', remarks: 'Good understanding of concepts' },
  { subject: 'Mathematics', examType: 'final', marks: 92, totalMarks: 100, percentage: 92, grade: 'A-', date: '2024-12-20', remarks: 'Excellent performance' },
  { subject: 'English', examType: 'midterm', marks: 78, totalMarks: 100, percentage: 78, grade: 'C+', date: '2024-12-10', remarks: 'Needs improvement in grammar' },
  { subject: 'English', examType: 'final', marks: 88, totalMarks: 100, percentage: 88, grade: 'B+', date: '2024-12-22', remarks: 'Good progress' },
  { subject: 'Science', examType: 'midterm', marks: 90, totalMarks: 100, percentage: 90, grade: 'A-', date: '2024-12-12', remarks: 'Strong in practical knowledge' },
  { subject: 'Science', examType: 'quiz', marks: 95, totalMarks: 100, percentage: 95, grade: 'A+', date: '2024-12-18', remarks: 'Outstanding' },
  { subject: 'History', examType: 'midterm', marks: 72, totalMarks: 100, percentage: 72, grade: 'C', date: '2024-12-08', remarks: 'Needs more study time' },
  { subject: 'History', examType: 'assignment', marks: 85, totalMarks: 100, percentage: 85, grade: 'B+', date: '2024-12-14', remarks: 'Good research work' },
  { subject: 'Geography', examType: 'midterm', marks: 82, totalMarks: 100, percentage: 82, grade: 'B', date: '2024-12-11', remarks: 'Good map work' },
  { subject: 'Geography', examType: 'final', marks: 87, totalMarks: 100, percentage: 87, grade: 'B+', date: '2024-12-21', remarks: 'Well done' }
];

// DOM Elements
const gradesTableBody = document.getElementById('gradesTableBody');
const subjectFilter = document.getElementById('subjectFilter');
const examTypeFilter = document.getElementById('examTypeFilter');
const filterBtn = document.getElementById('filterBtn');
const downloadReportBtn = document.getElementById('downloadReportBtn');
const currentGPA = document.getElementById('currentGPA');
const bestSubject = document.getElementById('bestSubject');
const improvementArea = document.getElementById('improvementArea');
const recentTrend = document.getElementById('recentTrend');
const attendanceImpact = document.getElementById('attendanceImpact');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  loadGrades();
  updateGradeOverview();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  filterBtn.addEventListener('click', filterGrades);
  downloadReportBtn.addEventListener('click', downloadReport);
}

// Load and display grades
function loadGrades(grades = studentGrades) {
  gradesTableBody.innerHTML = '';

  grades.forEach(grade => {
    const row = document.createElement('tr');
    const gradeClass = getGradeClass(grade.grade);
    row.innerHTML = `
      <td>${grade.subject}</td>
      <td>${grade.examType.replace(/^\w/, c => c.toUpperCase())}</td>
      <td>${grade.marks}</td>
      <td>${grade.totalMarks}</td>
      <td>${grade.percentage}%</td>
      <td><span class="grade-badge ${gradeClass}">${grade.grade}</span></td>
      <td>${formatDate(grade.date)}</td>
      <td>${grade.remarks || '-'}</td>
    `;
    gradesTableBody.appendChild(row);
  });
}

// Filter grades based on selected criteria
function filterGrades() {
  const selectedSubject = subjectFilter.value;
  const selectedExamType = examTypeFilter.value;

  let filteredGrades = studentGrades;

  if (selectedSubject) {
    filteredGrades = filteredGrades.filter(grade => grade.subject === selectedSubject);
  }

  if (selectedExamType) {
    filteredGrades = filteredGrades.filter(grade => grade.examType === selectedExamType);
  }

  loadGrades(filteredGrades);
}

// Update grade overview statistics
function updateGradeOverview() {
  // Calculate GPA (simplified calculation)
  const gradePoints = {
    'A+': 4.0, 'A': 4.0, 'A-': 3.7,
    'B+': 3.3, 'B': 3.0, 'B-': 2.7,
    'C+': 2.3, 'C': 2.0, 'C-': 1.7,
    'D+': 1.3, 'D': 1.0,
    'F': 0.0
  };

  const totalPoints = studentGrades.reduce((sum, grade) => sum + (gradePoints[grade.grade] || 0), 0);
  const gpa = (totalPoints / studentGrades.length).toFixed(1);
  currentGPA.textContent = gpa;

  // Find best performing subject
  const subjectAverages = {};
  studentGrades.forEach(grade => {
    if (!subjectAverages[grade.subject]) {
      subjectAverages[grade.subject] = { total: 0, count: 0 };
    }
    subjectAverages[grade.subject].total += grade.percentage;
    subjectAverages[grade.subject].count += 1;
  });

  let bestSubjectName = '';
  let bestAverage = 0;
  let worstSubjectName = '';
  let worstAverage = 100;

  Object.entries(subjectAverages).forEach(([subject, data]) => {
    const average = data.total / data.count;
    if (average > bestAverage) {
      bestAverage = average;
      bestSubjectName = subject;
    }
    if (average < worstAverage) {
      worstAverage = average;
      worstSubjectName = subject;
    }
  });

  bestSubject.textContent = `${bestSubjectName} - ${bestAverage.toFixed(1)}%`;
  improvementArea.textContent = `${worstSubjectName} - ${worstAverage.toFixed(1)}%`;

  // Calculate recent trend (comparing last 3 grades with previous 3)
  const recentGrades = studentGrades.slice(-3);
  const olderGrades = studentGrades.slice(-6, -3);

  if (recentGrades.length >= 3 && olderGrades.length >= 3) {
    const recentAvg = recentGrades.reduce((sum, grade) => sum + grade.percentage, 0) / recentGrades.length;
    const olderAvg = olderGrades.reduce((sum, grade) => sum + grade.percentage, 0) / olderGrades.length;

    if (recentAvg > olderAvg + 2) {
      recentTrend.textContent = '↗️ Improving';
      recentTrend.style.color = '#10b981';
    } else if (recentAvg < olderAvg - 2) {
      recentTrend.textContent = '↘️ Declining';
      recentTrend.style.color = '#ef4444';
    } else {
      recentTrend.textContent = '➡️ Stable';
      recentTrend.style.color = '#6b7280';
    }
  } else {
    recentTrend.textContent = '📊 Analyzing...';
  }

  // Attendance impact (mock data)
  attendanceImpact.textContent = 'Students with >90% attendance score 15% higher on average';
}

// Get CSS class for grade display
function getGradeClass(grade) {
  if (grade.startsWith('A')) return 'grade-excellent';
  if (grade.startsWith('B')) return 'grade-good';
  if (grade.startsWith('C')) return 'grade-average';
  if (grade.startsWith('D')) return 'grade-below-average';
  return 'grade-failing';
}

// Format date for display
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

// Download grade report as PDF or CSV
function downloadReport() {
  const csvContent = [
    ['Subject', 'Exam Type', 'Marks', 'Total Marks', 'Percentage', 'Grade', 'Date', 'Remarks'],
    ...studentGrades.map(grade => [
      grade.subject,
      grade.examType,
      grade.marks,
      grade.totalMarks,
      grade.percentage,
      grade.grade,
      grade.date,
      grade.remarks || ''
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'my_grades_report.csv';
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Grade report downloaded successfully!', 'success');
}

// Show notification
function showNotification(message, type = 'info') {
  // Create notification element
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;

  // Add to page
  document.body.appendChild(notification);

  // Remove after 3 seconds
  setTimeout(() => {
    notification.remove();
  }, 3000);
}