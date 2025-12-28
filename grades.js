// grades.js - Grade Management JavaScript

// Sample student data by class
const studentsByClass = {
  '10': [
    { rollNo: '2024001', name: 'John Doe' },
    { rollNo: '2024002', name: 'Jane Smith' },
    { rollNo: '2024003', name: 'Bob Johnson' },
    { rollNo: '2024004', name: 'Alice Brown' },
    { rollNo: '2024005', name: 'Charlie Wilson' }
  ],
  '11': [
    { rollNo: '2024006', name: 'David Lee' },
    { rollNo: '2024007', name: 'Emma Davis' },
    { rollNo: '2024008', name: 'Frank Miller' },
    { rollNo: '2024009', name: 'Grace Taylor' },
    { rollNo: '2024010', name: 'Henry Anderson' }
  ],
  '12': [
    { rollNo: '2024011', name: 'Ivy Chen' },
    { rollNo: '2024012', name: 'Jack Wilson' },
    { rollNo: '2024013', name: 'Kate Brown' },
    { rollNo: '2024014', name: 'Liam Davis' },
    { rollNo: '2024015', name: 'Mia Johnson' }
  ]
};

// Grade scale
const gradeScale = {
  'A+': { min: 95, max: 100 },
  'A': { min: 90, max: 94 },
  'B+': { min: 85, max: 89 },
  'B': { min: 80, max: 84 },
  'C+': { min: 75, max: 79 },
  'C': { min: 70, max: 74 },
  'D': { min: 60, max: 69 },
  'F': { min: 0, max: 59 }
};

// Sample grades data
let gradesData = [
  { rollNo: '2024001', name: 'John Doe', class: '10', subject: 'Mathematics', examType: 'midterm', marks: 85, totalMarks: 100, percentage: 85, grade: 'B+', date: '2024-12-15' },
  { rollNo: '2024002', name: 'Jane Smith', class: '10', subject: 'Mathematics', examType: 'midterm', marks: 92, totalMarks: 100, percentage: 92, grade: 'A-', date: '2024-12-15' },
  { rollNo: '2024003', name: 'Bob Johnson', class: '10', subject: 'English', examType: 'final', marks: 78, totalMarks: 100, percentage: 78, grade: 'C+', date: '2024-12-20' },
  { rollNo: '2024004', name: 'Alice Brown', class: '11', subject: 'Science', examType: 'quiz', marks: 88, totalMarks: 100, percentage: 88, grade: 'B+', date: '2024-12-18' }
];

// Current grading data
let currentGradingData = [];

// DOM Elements
const classSelect = document.getElementById('classSelect');
const subjectSelect = document.getElementById('subjectSelect');
const examTypeSelect = document.getElementById('examTypeSelect');
const loadStudentsBtn = document.getElementById('loadStudentsBtn');
const gradesSection = document.getElementById('gradesSection');
const selectedClass = document.getElementById('selectedClass');
const selectedSubject = document.getElementById('selectedSubject');
const selectedExamType = document.getElementById('selectedExamType');
const gradesTableBody = document.getElementById('gradesTableBody');
const saveGradesBtn = document.getElementById('saveGradesBtn');
const exportGradesBtn = document.getElementById('exportGradesBtn');
const reportClassFilter = document.getElementById('reportClassFilter');
const reportSubjectFilter = document.getElementById('reportSubjectFilter');
const generateReportBtn = document.getElementById('generateReportBtn');
const reportSection = document.getElementById('reportSection');
const reportTableBody = document.getElementById('reportTableBody');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  loadStudentsBtn.addEventListener('click', loadStudentsForGrading);
  saveGradesBtn.addEventListener('click', saveGrades);
  exportGradesBtn.addEventListener('click', exportGrades);
  generateReportBtn.addEventListener('click', generateReport);
}

// Load students for grading
function loadStudentsForGrading() {
  const selectedClassValue = classSelect.value;
  const selectedSubjectValue = subjectSelect.value;
  const selectedExamTypeValue = examTypeSelect.value;

  if (!selectedClassValue || !selectedSubjectValue || !selectedExamTypeValue) {
    showNotification('Please select class, subject, and exam type.', 'error');
    return;
  }

  const students = studentsByClass[selectedClassValue] || [];

  // Initialize grading data
  currentGradingData = students.map(student => {
    // Check if grade already exists
    const existingGrade = gradesData.find(grade =>
      grade.rollNo === student.rollNo &&
      grade.class === selectedClassValue &&
      grade.subject === selectedSubjectValue &&
      grade.examType === selectedExamTypeValue
    );

    return existingGrade ? existingGrade : {
      ...student,
      class: selectedClassValue,
      subject: selectedSubjectValue,
      examType: selectedExamTypeValue,
      marks: '',
      totalMarks: 100,
      percentage: '',
      grade: '',
      date: new Date().toISOString().split('T')[0]
    };
  });

  // Update UI
  selectedClass.textContent = `Class ${selectedClassValue}`;
  selectedSubject.textContent = selectedSubjectValue;
  selectedExamType.textContent = selectedExamTypeValue.replace(/^\w/, c => c.toUpperCase());
  gradesSection.style.display = 'block';

  renderGradesTable();
}

// Render grades table
function renderGradesTable() {
  gradesTableBody.innerHTML = '';

  currentGradingData.forEach((student, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${student.rollNo}</td>
      <td>${student.name}</td>
      <td>
        <select class="grade-select" data-index="${index}" onchange="updateGrade(${index}, this.value)">
          <option value="">Select Grade</option>
          <option value="A+" ${student.grade === 'A+' ? 'selected' : ''}>A+</option>
          <option value="A" ${student.grade === 'A' ? 'selected' : ''}>A</option>
          <option value="B+" ${student.grade === 'B+' ? 'selected' : ''}>B+</option>
          <option value="B" ${student.grade === 'B' ? 'selected' : ''}>B</option>
          <option value="C+" ${student.grade === 'C+' ? 'selected' : ''}>C+</option>
          <option value="C" ${student.grade === 'C' ? 'selected' : ''}>C</option>
          <option value="D" ${student.grade === 'D' ? 'selected' : ''}>D</option>
          <option value="F" ${student.grade === 'F' ? 'selected' : ''}>F</option>
        </select>
      </td>
      <td>
        <input type="number" class="marks-input" data-index="${index}" value="${student.marks}" min="0" max="${student.totalMarks}" onchange="updateMarks(${index}, this.value)" />
      </td>
      <td>
        <input type="number" class="total-marks-input" data-index="${index}" value="${student.totalMarks}" min="1" onchange="updateTotalMarks(${index}, this.value)" />
      </td>
      <td><span class="percentage-display" data-index="${index}">${student.percentage || ''}%</span></td>
      <td>
        <input type="text" class="remarks-input" data-index="${index}" value="${student.remarks || ''}" placeholder="Remarks" />
      </td>
    `;
    gradesTableBody.appendChild(row);
  });
}

// Update grade
function updateGrade(index, grade) {
  if (currentGradingData[index]) {
    currentGradingData[index].grade = grade;
    // Auto-calculate marks based on grade if not set
    if (!currentGradingData[index].marks && grade) {
      const gradeRange = gradeScale[grade];
      if (gradeRange) {
        currentGradingData[index].marks = Math.round((gradeRange.min + gradeRange.max) / 2);
        updateMarks(index, currentGradingData[index].marks);
      }
    }
  }
}

// Update marks
function updateMarks(index, marks) {
  if (currentGradingData[index]) {
    const student = currentGradingData[index];
    student.marks = parseFloat(marks) || 0;
    student.percentage = student.totalMarks > 0 ? Math.round((student.marks / student.totalMarks) * 100) : 0;

    // Auto-assign grade based on percentage
    student.grade = getGradeFromPercentage(student.percentage);

    renderGradesTable();
  }
}

// Update total marks
function updateTotalMarks(index, totalMarks) {
  if (currentGradingData[index]) {
    const student = currentGradingData[index];
    student.totalMarks = parseFloat(totalMarks) || 100;
    if (student.marks) {
      student.percentage = Math.round((student.marks / student.totalMarks) * 100);
      student.grade = getGradeFromPercentage(student.percentage);
    }
    renderGradesTable();
  }
}

// Get grade from percentage
function getGradeFromPercentage(percentage) {
  for (const [grade, range] of Object.entries(gradeScale)) {
    if (percentage >= range.min && percentage <= range.max) {
      return grade;
    }
  }
  return 'F';
}

// Save grades
function saveGrades() {
  if (currentGradingData.length === 0) {
    showNotification('No grades data to save.', 'error');
    return;
  }

  // Validate data
  const invalidEntries = currentGradingData.filter(student =>
    !student.marks || student.marks < 0 || student.marks > student.totalMarks
  );

  if (invalidEntries.length > 0) {
    showNotification('Please enter valid marks for all students.', 'error');
    return;
  }

  // Save to grades data (replace existing or add new)
  currentGradingData.forEach(grade => {
    const existingIndex = gradesData.findIndex(g =>
      g.rollNo === grade.rollNo &&
      g.class === grade.class &&
      g.subject === grade.subject &&
      g.examType === grade.examType
    );

    if (existingIndex !== -1) {
      gradesData[existingIndex] = grade;
    } else {
      gradesData.push(grade);
    }
  });

  showNotification('Grades saved successfully!', 'success');

  // Reset current grading data
  currentGradingData = [];
  gradesSection.style.display = 'none';
  classSelect.value = '';
  subjectSelect.value = '';
  examTypeSelect.value = '';
}

// Export grades
function exportGrades() {
  if (currentGradingData.length === 0) {
    showNotification('No grades data to export.', 'error');
    return;
  }

  const csvContent = [
    ['Roll No', 'Student Name', 'Class', 'Subject', 'Exam Type', 'Marks', 'Total Marks', 'Percentage', 'Grade', 'Remarks', 'Date'],
    ...currentGradingData.map(grade => [
      grade.rollNo,
      grade.name,
      grade.class,
      grade.subject,
      grade.examType,
      grade.marks,
      grade.totalMarks,
      grade.percentage,
      grade.grade,
      grade.remarks || '',
      grade.date
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `grades_${currentGradingData[0].class}_${currentGradingData[0].subject}_${currentGradingData[0].examType}.csv`;
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Grades exported successfully!', 'success');
}

// Generate report
function generateReport() {
  const selectedClass = reportClassFilter.value;
  const selectedSubject = reportSubjectFilter.value;

  let filteredGrades = gradesData;

  if (selectedClass) {
    filteredGrades = filteredGrades.filter(grade => grade.class === selectedClass);
  }

  if (selectedSubject) {
    filteredGrades = filteredGrades.filter(grade => grade.subject === selectedSubject);
  }

  // Sort by date (newest first)
  filteredGrades.sort((a, b) => new Date(b.date) - new Date(a.date));

  reportTableBody.innerHTML = '';

  filteredGrades.forEach(grade => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${grade.rollNo}</td>
      <td>${grade.name}</td>
      <td>Class ${grade.class}</td>
      <td>${grade.subject}</td>
      <td>${grade.examType.replace(/^\w/, c => c.toUpperCase())}</td>
      <td>${grade.grade}</td>
      <td>${grade.percentage}%</td>
      <td>${grade.date}</td>
    `;
    reportTableBody.appendChild(row);
  });

  reportSection.style.display = filteredGrades.length > 0 ? 'block' : 'none';

  if (filteredGrades.length === 0) {
    showNotification('No grades found for the selected filters.', 'info');
  }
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