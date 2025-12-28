// students.js - Student Management JavaScript

// Sample student data (in a real app, this would come from a database)
let students = [
  { id: 1, rollNo: '2024001', name: 'John Doe', class: '10', email: 'john@example.com', phone: '1234567890', address: '123 Main St', dob: '2008-05-15' },
  { id: 2, rollNo: '2024002', name: 'Jane Smith', class: '11', email: 'jane@example.com', phone: '0987654321', address: '456 Oak Ave', dob: '2007-03-22' },
  { id: 3, rollNo: '2024003', name: 'Bob Johnson', class: '12', email: 'bob@example.com', phone: '5556667777', address: '789 Pine Rd', dob: '2006-08-10' },
  { id: 4, rollNo: '2024004', name: 'Alice Brown', class: '10', email: 'alice@example.com', phone: '4445556666', address: '321 Elm St', dob: '2008-12-05' },
  { id: 5, rollNo: '2024005', name: 'Charlie Wilson', class: '11', email: 'charlie@example.com', phone: '7778889999', address: '654 Maple Dr', dob: '2007-07-18' }
];

let nextId = 6;

// DOM Elements
const studentsTableBody = document.getElementById('studentsTableBody');
const studentModal = document.getElementById('studentModal');
const studentForm = document.getElementById('studentForm');
const modalTitle = document.getElementById('modalTitle');
const addStudentBtn = document.getElementById('addStudentBtn');
const searchInput = document.getElementById('searchInput');
const classFilter = document.getElementById('classFilter');
const exportBtn = document.getElementById('exportBtn');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  renderStudents();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  // Add student button
  addStudentBtn.addEventListener('click', () => openModal());

  // Search functionality
  searchInput.addEventListener('input', filterStudents);

  // Class filter
  classFilter.addEventListener('change', filterStudents);

  // Export button
  exportBtn.addEventListener('click', exportStudents);

  // Modal close
  document.querySelector('.close').addEventListener('click', closeModal);

  // Click outside modal to close
  window.addEventListener('click', (e) => {
    if (e.target === studentModal) {
      closeModal();
    }
  });

  // Form submission
  studentForm.addEventListener('submit', handleFormSubmit);
}

// Render students table
function renderStudents(studentList = students) {
  studentsTableBody.innerHTML = '';

  studentList.forEach(student => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${student.id}</td>
      <td>${student.rollNo}</td>
      <td>${student.name}</td>
      <td>Class ${student.class}</td>
      <td>${student.email}</td>
      <td>${student.phone}</td>
      <td>
        <button class="btn-edit" onclick="editStudent(${student.id})">Edit</button>
        <button class="btn-delete" onclick="deleteStudent(${student.id})">Delete</button>
      </td>
    `;
    studentsTableBody.appendChild(row);
  });
}

// Filter students based on search and class
function filterStudents() {
  const searchTerm = searchInput.value.toLowerCase();
  const selectedClass = classFilter.value;

  const filteredStudents = students.filter(student => {
    const matchesSearch = student.name.toLowerCase().includes(searchTerm) ||
                         student.rollNo.toLowerCase().includes(searchTerm) ||
                         student.email.toLowerCase().includes(searchTerm);
    const matchesClass = !selectedClass || student.class === selectedClass;

    return matchesSearch && matchesClass;
  });

  renderStudents(filteredStudents);
}

// Open modal for adding/editing student
function openModal(student = null) {
  if (student) {
    modalTitle.textContent = 'Edit Student';
    document.getElementById('studentId').value = student.id;
    document.getElementById('rollNo').value = student.rollNo;
    document.getElementById('studentName').value = student.name;
    document.getElementById('studentClass').value = student.class;
    document.getElementById('email').value = student.email;
    document.getElementById('phone').value = student.phone;
    document.getElementById('address').value = student.address;
    document.getElementById('dob').value = student.dob;
  } else {
    modalTitle.textContent = 'Add Student';
    studentForm.reset();
    document.getElementById('studentId').value = '';
  }

  studentModal.style.display = 'block';
}

// Close modal
function closeModal() {
  studentModal.style.display = 'none';
  studentForm.reset();
}

// Handle form submission
function handleFormSubmit(e) {
  e.preventDefault();

  const studentId = document.getElementById('studentId').value;
  const studentData = {
    rollNo: document.getElementById('rollNo').value,
    name: document.getElementById('studentName').value,
    class: document.getElementById('studentClass').value,
    email: document.getElementById('email').value,
    phone: document.getElementById('phone').value,
    address: document.getElementById('address').value,
    dob: document.getElementById('dob').value
  };

  if (studentId) {
    // Edit existing student
    const index = students.findIndex(s => s.id == studentId);
    if (index !== -1) {
      students[index] = { ...students[index], ...studentData };
      showNotification('Student updated successfully!', 'success');
    }
  } else {
    // Add new student
    studentData.id = nextId++;
    students.push(studentData);
    showNotification('Student added successfully!', 'success');
  }

  renderStudents();
  closeModal();
}

// Edit student
function editStudent(id) {
  const student = students.find(s => s.id === id);
  if (student) {
    openModal(student);
  }
}

// Delete student
function deleteStudent(id) {
  if (confirm('Are you sure you want to delete this student?')) {
    students = students.filter(s => s.id !== id);
    renderStudents();
    showNotification('Student deleted successfully!', 'success');
  }
}

// Export students data
function exportStudents() {
  const csvContent = [
    ['ID', 'Roll No', 'Name', 'Class', 'Email', 'Phone', 'Address', 'Date of Birth'],
    ...students.map(student => [
      student.id,
      student.rollNo,
      student.name,
      student.class,
      student.email,
      student.phone,
      student.address,
      student.dob
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'students.csv';
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Students data exported successfully!', 'success');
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