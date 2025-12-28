// users.js - User Management JavaScript

// Sample user data (in a real app, this would come from a database)
let users = [
  { id: 1, username: 'admin', fullName: 'System Administrator', email: 'admin@school.com', role: 'admin', status: 'active', createdDate: '2024-01-01' },
  { id: 2, username: 'john_teacher', fullName: 'John Smith', email: 'john.smith@school.com', role: 'teacher', status: 'active', createdDate: '2024-02-15' },
  { id: 3, username: 'sarah_student', fullName: 'Sarah Johnson', email: 'sarah.johnson@school.com', role: 'student', status: 'active', createdDate: '2024-03-10' },
  { id: 4, username: 'mike_teacher', fullName: 'Mike Davis', email: 'mike.davis@school.com', role: 'teacher', status: 'active', createdDate: '2024-01-20' },
  { id: 5, username: 'emma_student', fullName: 'Emma Wilson', email: 'emma.wilson@school.com', role: 'student', status: 'inactive', createdDate: '2024-04-05' }
];

let nextId = 6;

// DOM Elements
const usersTableBody = document.getElementById('usersTableBody');
const userModal = document.getElementById('userModal');
const userForm = document.getElementById('userForm');
const modalTitle = document.getElementById('modalTitle');
const addUserBtn = document.getElementById('addUserBtn');
const searchInput = document.getElementById('searchInput');
const roleFilter = document.getElementById('roleFilter');
const exportBtn = document.getElementById('exportBtn');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  renderUsers();
  setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
  // Add user button
  addUserBtn.addEventListener('click', () => openModal());

  // Search functionality
  searchInput.addEventListener('input', filterUsers);

  // Role filter
  roleFilter.addEventListener('change', filterUsers);

  // Export button
  exportBtn.addEventListener('click', exportUsers);

  // Modal close
  document.querySelector('.close').addEventListener('click', closeModal);

  // Click outside modal to close
  window.addEventListener('click', (e) => {
    if (e.target === userModal) {
      closeModal();
    }
  });

  // Form submission
  userForm.addEventListener('submit', handleFormSubmit);
}

// Render users table
function renderUsers(userList = users) {
  usersTableBody.innerHTML = '';

  userList.forEach(user => {
    const row = document.createElement('tr');
    const statusClass = user.status === 'active' ? 'status-active' : 'status-inactive';
    row.innerHTML = `
      <td>${user.id}</td>
      <td>${user.username}</td>
      <td>${user.fullName}</td>
      <td><span class="role-badge role-${user.role}">${user.role}</span></td>
      <td>${user.email}</td>
      <td><span class="status-badge ${statusClass}">${user.status}</span></td>
      <td>
        <button class="btn-edit" onclick="editUser(${user.id})">Edit</button>
        <button class="btn-delete" onclick="deleteUser(${user.id})">Delete</button>
        <button class="btn-toggle" onclick="toggleUserStatus(${user.id})">
          ${user.status === 'active' ? 'Deactivate' : 'Activate'}
        </button>
      </td>
    `;
    usersTableBody.appendChild(row);
  });
}

// Filter users based on search and role
function filterUsers() {
  const searchTerm = searchInput.value.toLowerCase();
  const selectedRole = roleFilter.value;

  const filteredUsers = users.filter(user => {
    const matchesSearch = user.username.toLowerCase().includes(searchTerm) ||
                         user.fullName.toLowerCase().includes(searchTerm) ||
                         user.email.toLowerCase().includes(searchTerm);
    const matchesRole = !selectedRole || user.role === selectedRole;

    return matchesSearch && matchesRole;
  });

  renderUsers(filteredUsers);
}

// Open modal for adding/editing user
function openModal(user = null) {
  if (user) {
    modalTitle.textContent = 'Edit User';
    document.getElementById('userId').value = user.id;
    document.getElementById('username').value = user.username;
    document.getElementById('fullName').value = user.fullName;
    document.getElementById('email').value = user.email;
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('passwordGroup').style.display = 'none'; // Hide password field for editing
  } else {
    modalTitle.textContent = 'Add User';
    userForm.reset();
    document.getElementById('userId').value = '';
    document.getElementById('passwordGroup').style.display = 'block'; // Show password field for new users
  }

  userModal.style.display = 'block';
}

// Close modal
function closeModal() {
  userModal.style.display = 'none';
  userForm.reset();
}

// Handle form submission
function handleFormSubmit(e) {
  e.preventDefault();

  const userId = document.getElementById('userId').value;
  const userData = {
    username: document.getElementById('username').value,
    fullName: document.getElementById('fullName').value,
    email: document.getElementById('email').value,
    role: document.getElementById('role').value,
    status: document.getElementById('status').value,
    createdDate: new Date().toISOString().split('T')[0]
  };

  // Add password for new users
  if (!userId) {
    userData.password = document.getElementById('password').value;
  }

  if (userId) {
    // Edit existing user
    const index = users.findIndex(u => u.id == userId);
    if (index !== -1) {
      users[index] = { ...users[index], ...userData };
      showNotification('User updated successfully!', 'success');
    }
  } else {
    // Add new user
    userData.id = nextId++;
    users.push(userData);
    showNotification('User added successfully!', 'success');
  }

  renderUsers();
  closeModal();
}

// Edit user
function editUser(id) {
  const user = users.find(u => u.id === id);
  if (user) {
    openModal(user);
  }
}

// Delete user
function deleteUser(id) {
  if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
    users = users.filter(u => u.id !== id);
    renderUsers();
    showNotification('User deleted successfully!', 'success');
  }
}

// Toggle user status
function toggleUserStatus(id) {
  const user = users.find(u => u.id === id);
  if (user) {
    user.status = user.status === 'active' ? 'inactive' : 'active';
    renderUsers();
    showNotification(`User ${user.status === 'active' ? 'activated' : 'deactivated'} successfully!`, 'success');
  }
}

// Export users data
function exportUsers() {
  const csvContent = [
    ['ID', 'Username', 'Full Name', 'Role', 'Email', 'Status', 'Created Date'],
    ...users.map(user => [
      user.id,
      user.username,
      user.fullName,
      user.role,
      user.email,
      user.status,
      user.createdDate
    ])
  ].map(row => row.join(',')).join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'users.csv';
  a.click();
  window.URL.revokeObjectURL(url);

  showNotification('Users data exported successfully!', 'success');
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