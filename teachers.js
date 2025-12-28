// teachers.js - Teacher Management JavaScript

// Sample teacher data (in a real app, this would come from a database)
let teachers = [
  { id: 1, employeeId: 'T001', name: 'Dr. Sarah Johnson', subject: 'Mathematics', qualification: 'M.Sc., Ph.D.', experience: 15, email: 'sarah.johnson@school.com', phone: '1234567890', address: '123 Teacher St', joiningDate: '2010-08-15' },
  { id: 2, employeeId: 'T002', name: 'Mr. Michael Brown', subject: 'English', qualification: 'M.A., B.Ed.', experience: 10, email: 'michael.brown@school.com', phone: '0987654321', address: '456 Educator Ave', joiningDate: '2015-06-01' },
  { id: 3, employeeId: 'T003', name: 'Ms. Emily Davis', subject: 'Science', qualification: 'M.Sc., B.Ed.', experience: 8, email: 'emily.davis@school.com', phone: '5556667777', address: '789 Science Rd', joiningDate: '2017-09-10' },
  { id: 4, employeeId: 'T004', name: 'Mr. Robert Wilson', subject: 'History', qualification: 'M.A., M.Phil.', experience: 12, email: 'robert.wilson@school.com', phone: '4445556666', address: '321 History Ln', joiningDate: '2013-01-20' },
  { id: 5, employeeId: 'T005', name: 'Mrs. Lisa Anderson', subject: 'Geography', qualification: 'M.A., B.Ed.', experience: 9, email: 'lisa.anderson@school.com', phone: '7778889999', address: '654 Geography Dr', joiningDate: '2016-03-15' }
];

let nextId = 6;

// DOM Elements
const teachersTableBody = document.getElementById('teachersTableBody');
const teacherModal = document.getElementById('teacherModal');
const teacherForm = document.getElementById('teacherForm');
const modalTitle = document.getElementById('modalTitle');
const addTeacherBtn = document.getElementById('addTeacherBtn');
const searchInput = document.getElementById('searchInput');
const subjectFilter = document.getElementById('subjectFilter');
const exportBtn = document.getElementById('exportBtn');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  renderTeachers();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  // Add teacher button
  addTeacherBtn.addEventListener('click', () => openModal());

  // Search functionality
  searchInput.addEventListener('input', filterTeachers);

  // Subject filter
  subjectFilter.addEventListener('change', filterTeachers);

  // Export button
  exportBtn.addEventListener('click', exportTeachers);

  // Modal close
  document.querySelector('.close').addEventListener('click', closeModal);

  // Click outside modal to close
  window.addEventListener('click', (e) => {
    if (e.target === teacherModal) {
      closeModal();
    }
  });

  // Form submission
  teacherForm.addEventListener('submit', handleFormSubmit);
}

// Render teachers table
function renderTeachers(teacherList = teachers) {
  teachersTableBody.innerHTML = '';

  teacherList.forEach(teacher => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${teacher.id}</td>
      <td>${teacher.employeeId}</td>
      <td>${teacher.name}</td>
      <td>${teacher.subject}</td>
      <td>${teacher.email}</td>
      <td>${teacher.phone}</td>
      <td>
        <button class="btn-edit" onclick="editTeacher(${teacher.id})">Edit</button>
        <button class="btn-delete" onclick="deleteTeacher(${teacher.id})">Delete</button>
      </td>
    `;
    teachersTableBody.appendChild(row);
  });
}

// Filter teachers based on search and subject
function filterTeachers() {
  const searchTerm = searchInput.value.toLowerCase();
  const selectedSubject = subjectFilter.value;

  const filteredTeachers = teachers.filter(teacher => {
    const matchesSearch = teacher.name.toLowerCase().includes(searchTerm) ||
                         teacher.employeeId.toLowerCase().includes(searchTerm) ||
                         teacher.email.toLowerCase().includes(searchTerm);
    const matchesSubject = !selectedSubject || teacher.subject === selectedSubject;

    return matchesSearch && matchesSubject;
  });

  renderTeachers(filteredTeachers);
}

// Open modal for adding/editing teacher
function openModal(teacher = null) {
  if (teacher) {
    modalTitle.textContent = 'Edit Teacher';
    document.getElementById('teacherId').value = teacher.id;
    document.getElementById('employeeId').value = teacher.employeeId;
    document.getElementById('teacherName').value = teacher.name;
    document.getElementById('subject').value = teacher.subject;
    document.getElementById('qualification').value = teacher.qualification;
    document.getElementById('experience').value = teacher.experience;
    document.getElementById('email').value = teacher.email;
    document.getElementById('phone').value = teacher.phone;
    document.getElementById('address').value = teacher.address;
    document.getElementById('joiningDate').value = teacher.joiningDate;
  } else {
    modalTitle.textContent = 'Add Teacher';
    teacherForm.reset();
    document.getElementById('teacherId').value = '';
  }

  teacherModal.style.display = 'block';
}

// Close modal
function closeModal() {
  teacherModal.style.display = 'none';
  teacherForm.reset();
}

// Handle form submission
function handleFormSubmit(e) {
  e.preventDefault();

  const teacherId = document.getElementById('teacherId').value;
  const teacherData = {
    employeeId: document.getElementById('employeeId').value,
    name: document.getElementById('teacherName').value,
    subject: document.getElementById('subject').value,
    qualification: document.getElementById('qualification').value,
    experience: parseInt(document.getElementById('experience').value) || 0,
    email: document.getElementById('email').value,
    phone: document.getElementById('phone').value,
    address: document.getElementById('address').value,
    joiningDate: document.getElementById('joiningDate').value
  };

  if (teacherId) {
    // Edit existing teacher
    const index = teachers.findIndex(t => t.id == teacherId);
    if (index !== -1) {
      teachers[index] = { ...teachers[index], ...teacherData };
      showNotification('Teacher updated successfully!', 'success');
    }
  } else {
    // Add new teacher
    teacherData.id = nextId++;
    teachers.push(teacherData);
    showNotification('Teacher added successfully!', 'success');
  }

  renderTeachers();
  closeModal();
}

// Edit teacher
function editTeacher(id) {
  const teacher = teachers.find(t => t.id === id);
  if (teacher) {
    openModal(teacher);
  }
}

// Delete teacher
function deleteTeacher(id) {
  if (confirm('Are you sure you want to delete this teacher?')) {
    teachers = teachers.filter(t => t.id !== id);
    renderTeachers();
    showNotification('Teacher deleted successfully!', 'success');
  }
}

// Export teachers data
function exportTeachers() {
  const csvContent = [
    ['ID', 'Employee ID', 'Name', 'Subject', 'Qualification', 'Experience', 'Email', 'Phone', 'Address', 'Joining Date'],
    ...teachers.map(teacher => [
      teacher.id,
      teacher.employeeId,
      teacher.name,
      teacher.subject,
      teacher.qualification,
      teacher.experience,
      teacher.email,
      teacher.phone,
      teacher.address,
      teacher.joiningDate
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'teachers.csv';
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Teachers data exported successfully!', 'success');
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