// student_profile.js - Student Profile JavaScript

// Sample student profile data (in a real app, this would come from a database)
const studentProfile = {
  rollNo: '2024001',
  name: 'John Doe',
  class: '10',
  fullName: 'Johnathan Michael Doe',
  dob: '2008-05-15',
  gender: 'Male',
  bloodGroup: 'O+',
  email: 'john.doe@example.com',
  phone: '123-456-7890',
  address: '123 Main Street, Springfield, IL, 62701',
  city: 'Springfield',
  state: 'IL',
  zipCode: '62701',
  admissionDate: '2023-06-01',
  academicYear: '2024-2025',
  status: 'Active',
  fatherName: 'Robert Doe',
  motherName: 'Jane Doe',
  parentPhone: '098-765-4321',
  parentEmail: 'robert.doe@example.com'
};

// DOM Elements
const studentName = document.getElementById('studentName');
const studentRollNo = document.getElementById('studentRollNo');
const studentClass = document.getElementById('studentClass');
const fullName = document.getElementById('fullName');
const dob = document.getElementById('dob');
const gender = document.getElementById('gender');
const bloodGroup = document.getElementById('bloodGroup');
const email = document.getElementById('email');
const phone = document.getElementById('phone');
const address = document.getElementById('address');
const city = document.getElementById('city');
const state = document.getElementById('state');
const zipCode = document.getElementById('zipCode');
const currentClass = document.getElementById('currentClass');
const admissionDate = document.getElementById('admissionDate');
const academicYear = document.getElementById('academicYear');
const status = document.getElementById('status');
const fatherName = document.getElementById('fatherName');
const motherName = document.getElementById('motherName');
const parentPhone = document.getElementById('parentPhone');
const parentEmail = document.getElementById('parentEmail');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
  loadStudentProfile();
});

// Load student profile data
function loadStudentProfile() {
  // Update header information
  studentName.textContent = studentProfile.name;
  studentRollNo.textContent = `Roll No: ${studentProfile.rollNo}`;
  studentClass.textContent = `Class: ${studentProfile.class}`;

  // Update personal information
  fullName.textContent = studentProfile.fullName;
  dob.textContent = formatDate(studentProfile.dob);
  gender.textContent = studentProfile.gender;
  bloodGroup.textContent = studentProfile.bloodGroup;
  email.textContent = studentProfile.email;
  phone.textContent = studentProfile.phone;

  // Update address information
  address.textContent = studentProfile.address;
  city.textContent = studentProfile.city;
  state.textContent = studentProfile.state;
  zipCode.textContent = studentProfile.zipCode;

  // Update academic information
  currentClass.textContent = studentProfile.class;
  admissionDate.textContent = formatDate(studentProfile.admissionDate);
  academicYear.textContent = studentProfile.academicYear;
  status.textContent = studentProfile.status;
  status.className = `status-${studentProfile.status.toLowerCase()}`;

  // Update parent information
  fatherName.textContent = studentProfile.fatherName;
  motherName.textContent = studentProfile.motherName;
  parentPhone.textContent = studentProfile.parentPhone;
  parentEmail.textContent = studentProfile.parentEmail;
}

// Format date for display
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
}

// Calculate age from date of birth
function calculateAge(dob) {
  const birthDate = new Date(dob);
  const today = new Date();
  let age = today.getFullYear() - birthDate.getFullYear();
  const monthDiff = today.getMonth() - birthDate.getMonth();

  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }

  return age;
}

// Add age display if needed
function displayAge() {
  const age = calculateAge(studentProfile.dob);
  const ageElement = document.createElement('div');
  ageElement.className = 'detail-item';
  ageElement.innerHTML = `
    <label>Age:</label>
    <span>${age} years old</span>
  `;

  // Insert after date of birth
  const dobElement = document.querySelector('.detail-item:has(#dob)');
  if (dobElement) {
    dobElement.parentNode.insertBefore(ageElement, dobElement.nextSibling);
  }
}

// Call displayAge after profile loads
document.addEventListener('DOMContentLoaded', function() {
  loadStudentProfile();
  displayAge();
});