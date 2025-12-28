// attendance.js - Attendance Management JavaScript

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

// Sample attendance history
let attendanceHistory = [
  { date: '2024-12-20', class: '10', total: 25, present: 23, absent: 2, percentage: 92 },
  { date: '2024-12-20', class: '11', total: 28, present: 26, absent: 2, percentage: 93 },
  { date: '2024-12-20', class: '12', total: 30, present: 28, absent: 2, percentage: 93 },
  { date: '2024-12-19', class: '10', total: 25, present: 22, absent: 3, percentage: 88 },
  { date: '2024-12-19', class: '11', total: 28, present: 25, absent: 3, percentage: 89 }
];

// Current attendance data
let currentAttendance = [];

// DOM Elements
const classSelect = document.getElementById('classSelect');
const dateSelect = document.getElementById('dateSelect');
const loadStudentsBtn = document.getElementById('loadStudentsBtn');
const attendanceSection = document.getElementById('attendanceSection');
const selectedClass = document.getElementById('selectedClass');
const selectedDate = document.getElementById('selectedDate');
const attendanceTableBody = document.getElementById('attendanceTableBody');
const historyTableBody = document.getElementById('historyTableBody');
const markAllPresentBtn = document.getElementById('markAllPresentBtn');
const markAllAbsentBtn = document.getElementById('markAllAbsentBtn');
const saveAttendanceBtn = document.getElementById('saveAttendanceBtn');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  renderAttendanceHistory();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  loadStudentsBtn.addEventListener('click', loadStudentsForAttendance);
  markAllPresentBtn.addEventListener('click', () => markAllStudents('present'));
  markAllAbsentBtn.addEventListener('click', () => markAllStudents('absent'));
  saveAttendanceBtn.addEventListener('click', saveAttendance);
}

// Load students for attendance marking
function loadStudentsForAttendance() {
  const selectedClassValue = classSelect.value;
  const selectedDateValue = dateSelect.value;

  if (!selectedClassValue) {
    showNotification('Please select a class first.', 'error');
    return;
  }

  if (!selectedDateValue) {
    showNotification('Please select a date.', 'error');
    return;
  }

  const students = studentsByClass[selectedClassValue] || [];

  // Initialize attendance data
  currentAttendance = students.map(student => ({
    ...student,
    status: 'present', // Default to present
    class: selectedClassValue,
    date: selectedDateValue
  }));

  // Update UI
  selectedClass.textContent = `Class ${selectedClassValue}`;
  selectedDate.textContent = selectedDateValue;
  attendanceSection.style.display = 'block';

  renderAttendanceTable();
}

// Render attendance table
function renderAttendanceTable() {
  attendanceTableBody.innerHTML = '';

  currentAttendance.forEach((student, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${student.rollNo}</td>
      <td>${student.name}</td>
      <td>
        <select class="status-select" data-index="${index}" onchange="updateStudentStatus(${index}, this.value)">
          <option value="present" ${student.status === 'present' ? 'selected' : ''}>Present</option>
          <option value="absent" ${student.status === 'absent' ? 'selected' : ''}>Absent</option>
          <option value="late" ${student.status === 'late' ? 'selected' : ''}>Late</option>
        </select>
      </td>
      <td>
        <button class="btn-small" onclick="toggleStatus(${index})">
          ${student.status === 'present' ? 'Mark Absent' : 'Mark Present'}
        </button>
      </td>
    `;
    attendanceTableBody.appendChild(row);
  });
}

// Update student status
function updateStudentStatus(index, status) {
  if (currentAttendance[index]) {
    currentAttendance[index].status = status;
  }
}

// Toggle status for quick marking
function toggleStatus(index) {
  if (currentAttendance[index]) {
    currentAttendance[index].status = currentAttendance[index].status === 'present' ? 'absent' : 'present';
    renderAttendanceTable();
  }
}

// Mark all students with same status
function markAllStudents(status) {
  currentAttendance.forEach(student => {
    student.status = status;
  });
  renderAttendanceTable();
  showNotification(`All students marked as ${status}.`, 'info');
}

// Save attendance
function saveAttendance() {
  if (currentAttendance.length === 0) {
    showNotification('No attendance data to save.', 'error');
    return;
  }

  // Calculate attendance summary
  const total = currentAttendance.length;
  const present = currentAttendance.filter(s => s.status === 'present').length;
  const absent = total - present;
  const percentage = Math.round((present / total) * 100);

  // Add to history
  const summary = {
    date: currentAttendance[0].date,
    class: currentAttendance[0].class,
    total: total,
    present: present,
    absent: absent,
    percentage: percentage
  };

  // Check if record already exists for this date/class
  const existingIndex = attendanceHistory.findIndex(
    record => record.date === summary.date && record.class === summary.class
  );

  if (existingIndex !== -1) {
    attendanceHistory[existingIndex] = summary;
  } else {
    attendanceHistory.unshift(summary); // Add to beginning
  }

  renderAttendanceHistory();
  showNotification('Attendance saved successfully!', 'success');

  // Reset current attendance
  currentAttendance = [];
  attendanceSection.style.display = 'none';
  classSelect.value = '';
  dateSelect.value = new Date().toISOString().split('T')[0];
}

// Render attendance history
function renderAttendanceHistory() {
  historyTableBody.innerHTML = '';

  attendanceHistory.forEach(record => {
    const row = document.createElement('tr');
    const percentageClass = record.percentage >= 90 ? 'high' : record.percentage >= 75 ? 'medium' : 'low';
    row.innerHTML = `
      <td>${record.date}</td>
      <td>Class ${record.class}</td>
      <td>${record.total}</td>
      <td>${record.present}</td>
      <td>${record.absent}</td>
      <td><span class="percentage ${percentageClass}">${record.percentage}%</span></td>
    `;
    historyTableBody.appendChild(row);
  });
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