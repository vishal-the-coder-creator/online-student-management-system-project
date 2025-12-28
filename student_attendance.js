// student_attendance.js - Student Attendance JavaScript

// Sample attendance data for the current student (in a real app, this would come from a database)
const studentAttendance = [
  { date: '2024-12-20', day: 'Friday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-19', day: 'Thursday', status: 'present', checkIn: '08:45', checkOut: '15:45', remarks: 'Slightly late' },
  { date: '2024-12-18', day: 'Wednesday', status: 'present', checkIn: '08:25', checkOut: '15:25', remarks: 'On time' },
  { date: '2024-12-17', day: 'Tuesday', status: 'absent', checkIn: null, checkOut: null, remarks: 'Medical leave' },
  { date: '2024-12-16', day: 'Monday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-13', day: 'Friday', status: 'present', checkIn: '08:20', checkOut: '15:20', remarks: 'On time' },
  { date: '2024-12-12', day: 'Thursday', status: 'late', checkIn: '09:15', checkOut: '15:35', remarks: 'Late arrival' },
  { date: '2024-12-11', day: 'Wednesday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-10', day: 'Tuesday', status: 'present', checkIn: '08:25', checkOut: '15:25', remarks: 'On time' },
  { date: '2024-12-09', day: 'Monday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-06', day: 'Friday', status: 'absent', checkIn: null, checkOut: null, remarks: 'Family emergency' },
  { date: '2024-12-05', day: 'Thursday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-04', day: 'Wednesday', status: 'present', checkIn: '08:25', checkOut: '15:25', remarks: 'On time' },
  { date: '2024-12-03', day: 'Tuesday', status: 'present', checkIn: '08:30', checkOut: '15:30', remarks: 'On time' },
  { date: '2024-12-02', day: 'Monday', status: 'late', checkIn: '09:00', checkOut: '15:40', remarks: 'Traffic delay' }
];

// DOM Elements
const attendanceTableBody = document.getElementById('attendanceTableBody');
const monthFilter = document.getElementById('monthFilter');
const filterBtn = document.getElementById('filterBtn');
const downloadReportBtn = document.getElementById('downloadReportBtn');
const overallAttendance = document.getElementById('overallAttendance');
const monthlyAttendance = document.getElementById('monthlyAttendance');
const attendanceStatus = document.getElementById('attendanceStatus');
const totalWorkingDays = document.getElementById('totalWorkingDays');
const daysPresent = document.getElementById('daysPresent');
const daysAbsent = document.getElementById('daysAbsent');
const daysLate = document.getElementById('daysLate');
const calendarMonth = document.getElementById('calendarMonth');
const prevMonth = document.getElementById('prevMonth');
const nextMonth = document.getElementById('nextMonth');

// Current calendar date
let currentCalendarDate = new Date();

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  loadAttendance();
  updateAttendanceOverview();
  renderCalendar();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  filterBtn.addEventListener('click', filterAttendance);
  downloadReportBtn.addEventListener('click', downloadReport);
  prevMonth.addEventListener('click', () => changeMonth(-1));
  nextMonth.addEventListener('click', () => changeMonth(1));
}

// Load and display attendance
function loadAttendance(attendance = studentAttendance) {
  attendanceTableBody.innerHTML = '';

  attendance.forEach(record => {
    const row = document.createElement('tr');
    const statusClass = `status-${record.status}`;
    row.innerHTML = `
      <td>${formatDate(record.date)}</td>
      <td>${record.day}</td>
      <td><span class="status-badge ${statusClass}">${record.status.replace(/^\w/, c => c.toUpperCase())}</span></td>
      <td>${record.checkIn || '-'}</td>
      <td>${record.checkOut || '-'}</td>
      <td>${record.remarks || '-'}</td>
    `;
    attendanceTableBody.appendChild(row);
  });
}

// Filter attendance by month
function filterAttendance() {
  const selectedMonth = monthFilter.value;

  if (!selectedMonth) {
    loadAttendance(studentAttendance);
    return;
  }

  const filteredAttendance = studentAttendance.filter(record =>
    record.date.startsWith(selectedMonth)
  );

  loadAttendance(filteredAttendance);
}

// Update attendance overview statistics
function updateAttendanceOverview() {
  const totalDays = studentAttendance.length;
  const presentDays = studentAttendance.filter(record => record.status === 'present').length;
  const absentDays = studentAttendance.filter(record => record.status === 'absent').length;
  const lateDays = studentAttendance.filter(record => record.status === 'late').length;

  const attendancePercentage = Math.round((presentDays / totalDays) * 100);

  // Overall attendance
  overallAttendance.textContent = `${attendancePercentage}%`;

  // Monthly attendance (current month)
  const currentMonth = new Date().toISOString().slice(0, 7);
  const monthlyRecords = studentAttendance.filter(record => record.date.startsWith(currentMonth));
  const monthlyPresent = monthlyRecords.filter(record => record.status === 'present').length;
  const monthlyPercentage = monthlyRecords.length > 0 ? Math.round((monthlyPresent / monthlyRecords.length) * 100) : 0;
  monthlyAttendance.textContent = `${monthlyPercentage}%`;

  // Attendance status
  let status = 'Poor';
  let statusColor = '#ef4444';
  if (attendancePercentage >= 95) {
    status = 'Excellent';
    statusColor = '#10b981';
  } else if (attendancePercentage >= 90) {
    status = 'Good';
    statusColor = '#3b82f6';
  } else if (attendancePercentage >= 80) {
    status = 'Average';
    statusColor = '#f59e0b';
  }

  attendanceStatus.textContent = status;
  attendanceStatus.style.color = statusColor;

  // Analysis numbers
  totalWorkingDays.textContent = totalDays;
  daysPresent.textContent = presentDays;
  daysAbsent.textContent = absentDays;
  daysLate.textContent = lateDays;
}

// Render calendar view
function renderCalendar() {
  const year = currentCalendarDate.getFullYear();
  const month = currentCalendarDate.getMonth();

  // Update calendar header
  calendarMonth.textContent = new Date(year, month).toLocaleDateString('en-US', { year: 'numeric', month: 'long' });

  // Clear existing calendar days
  const calendarGrid = document.querySelector('.calendar-grid');
  const existingDays = calendarGrid.querySelectorAll('.calendar-day:not(.header)');
  existingDays.forEach(day => day.remove());

  // Get first day of month and total days
  const firstDay = new Date(year, month, 1);
  const lastDay = new Date(year, month + 1, 0);
  const totalDays = lastDay.getDate();
  const startingDayOfWeek = firstDay.getDay();

  // Add empty cells for days before the first day of the month
  for (let i = 0; i < startingDayOfWeek; i++) {
    const emptyDay = document.createElement('div');
    emptyDay.className = 'calendar-day empty';
    calendarGrid.appendChild(emptyDay);
  }

  // Add days of the month
  for (let day = 1; day <= totalDays; day++) {
    const dayElement = document.createElement('div');
    dayElement.className = 'calendar-day';
    dayElement.textContent = day;

    // Check if this date has attendance record
    const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    const attendanceRecord = studentAttendance.find(record => record.date === dateString);

    if (attendanceRecord) {
      dayElement.classList.add(`attendance-${attendanceRecord.status}`);
      dayElement.title = `${attendanceRecord.status.replace(/^\w/, c => c.toUpperCase())} - ${attendanceRecord.remarks || ''}`;
    } else {
      // Check if it's a weekend or future date
      const date = new Date(year, month, day);
      const today = new Date();
      if (date > today) {
        dayElement.classList.add('future');
      } else if (date.getDay() === 0 || date.getDay() === 6) {
        dayElement.classList.add('weekend');
      } else {
        dayElement.classList.add('no-record');
      }
    }

    calendarGrid.appendChild(dayElement);
  }
}

// Change calendar month
function changeMonth(delta) {
  currentCalendarDate.setMonth(currentCalendarDate.getMonth() + delta);
  renderCalendar();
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

// Download attendance report
function downloadReport() {
  const csvContent = [
    ['Date', 'Day', 'Status', 'Check-in Time', 'Check-out Time', 'Remarks'],
    ...studentAttendance.map(record => [
      record.date,
      record.day,
      record.status,
      record.checkIn || '',
      record.checkOut || '',
      record.remarks || ''
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'my_attendance_report.csv';
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Attendance report downloaded successfully!', 'success');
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