/**
 * Subject Offering History JavaScript
 * CRAD Student Management System - Module 5
 * Handles frontend interactions and API calls
 */

// Global variables
let currentOfferings = [];
let allData = {};
let isEditMode = false;
let editingOfferingId = null;

// API base URL
const API_BASE_URL = 'php/module_5_subject_offering_history_backend.php';

// DOM elements
const academicYearSelect = document.getElementById('academicYearSelect');
const semesterSelect = document.getElementById('semesterSelect');
const addOfferingBtn = document.getElementById('addOfferingBtn');
const addOfferingModal = document.getElementById('addOfferingModal');
const closeModalBtns = document.querySelectorAll('.close-modal');

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    setupEventListeners();
});

/**
 * Initialize the application
 */
async function initializeApp() {
    try {
        showLoading();
        await loadAllData();
        populateDropdowns();
        await loadOfferings();
        hideLoading();
    } catch (error) {
        console.error('Error initializing app:', error);
        showError('Failed to initialize application: ' + error.message);
        hideLoading();
    }
}

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Modal controls
    addOfferingBtn.addEventListener('click', openAddModal);
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', closeModal);
    });
    
    // Filter controls
    document.querySelector('.bg-blue-500').addEventListener('click', filterOfferings);
    
    // Modal form submission - use more specific selector
    const modalSubmitBtn = document.querySelector('.modal-body-bg .btn-add-offering');
    if (modalSubmitBtn) {
        modalSubmitBtn.addEventListener('click', handleFormSubmission);
    }
    
    // Select an offering button
    const selectOfferingBtn = document.querySelector('.bg-green-500');
    if (selectOfferingBtn) {
        selectOfferingBtn.addEventListener('click', selectRandomOffering);
    }
    
    // Close modal when clicking outside
    addOfferingModal.addEventListener('click', function(e) {
        if (e.target === addOfferingModal) {
            closeModal();
        }
    });
}

/**
 * Load all initial data from backend
 */
async function loadAllData() {
    try {
        const response = await fetch(`${API_BASE_URL}?action=get_all_data`);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to load data');
        }
        
        allData = result.data;
        console.log('Loaded data:', allData);
        
    } catch (error) {
        console.error('Error loading data:', error);
        throw error;
    }
}

/**
 * Populate dropdown menus with data
 */
function populateDropdowns() {
    // Populate academic years
    if (allData.academic_years) {
        academicYearSelect.innerHTML = '<option value="">Select year...</option>';
        allData.academic_years.forEach(year => {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            academicYearSelect.appendChild(option);
        });
    }
    
    // Populate semesters
    const semesterSelect = document.getElementById('semesterSelect');
    if (semesterSelect) {
        semesterSelect.innerHTML = '<option value="">Select semester...</option>';
        
        if (allData.semesters && allData.semesters.length > 0) {
            allData.semesters.forEach(semester => {
                const option = document.createElement('option');
                option.value = semester;
                option.textContent = semester;
                semesterSelect.appendChild(option);
            });
        } else {
            // Default semesters if not provided by backend
            ['1st Semester', '2nd Semester', 'Summer'].forEach(semester => {
                const option = document.createElement('option');
                option.value = semester;
                option.textContent = semester;
                semesterSelect.appendChild(option);
            });
        }
    }
    
    // Populate modal dropdowns
    populateModalDropdowns();
}

/**
 * Find subjects from curriculum that match a strand/course
 */
function findSubjectsForStrandCourse(strandCourseId) {
    if (!allData.curriculum) return [];
    
    return allData.curriculum.filter(curriculumEntry => {
        return curriculumEntry.strand_course_id == strandCourseId;
    }).map(curriculumEntry => {
        return {
            subject_code: curriculumEntry.course_code,
            subject_name: curriculumEntry.course_title,
            subject_title: curriculumEntry.course_title,
            subject_id: curriculumEntry.subject_id
        };
    });
}

/**
 * Populate modal dropdown menus
 */
function populateModalDropdowns() {
    // Course/Strand dropdown - ONLY show strands and courses, NOT programs
    const courseSelect = document.getElementById('modalCourseSelect');
    if (courseSelect) {
        courseSelect.innerHTML = '<option value="">Select course/strand...</option>';
        
        // Only add strands and courses from strands_courses table
        if (allData.strands_courses && allData.strands_courses.length > 0) {
            // Group by type
            const courseGroup = document.createElement('optgroup');
            courseGroup.label = 'College Courses';
            
            const strandGroup = document.createElement('optgroup');
            strandGroup.label = 'SHS Strands';
            
            const programGroup = document.createElement('optgroup');
            programGroup.label = 'Technical Programs';
            
            let hasCourses = false, hasStrands = false, hasPrograms = false;
            
            allData.strands_courses.forEach(item => {
                // Skip if code or name is undefined/null/empty
                if (!item.code || !item.name || item.code === 'undefined' || item.name === 'undefined') {
                    return;
                }
                
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.code} - ${item.name}`;
                option.setAttribute('data-code', item.code);
                option.setAttribute('data-name', item.name);
                option.setAttribute('data-type', item.type);
                
                // Group by type
                if (item.type === 'course') {
                    courseGroup.appendChild(option);
                    hasCourses = true;
                } else if (item.type === 'strand') {
                    strandGroup.appendChild(option);
                    hasStrands = true;
                } else if (item.type === 'program') {
                    programGroup.appendChild(option);
                    hasPrograms = true;
                }
            });
            
            // Only append groups that have options
            if (hasCourses) courseSelect.appendChild(courseGroup);
            if (hasStrands) courseSelect.appendChild(strandGroup);
            if (hasPrograms) courseSelect.appendChild(programGroup);
        }
        
        // Add event listener for auto-population from existing curriculum
        courseSelect.addEventListener('change', function() {
            const selectedStrandCourseId = this.value;
            if (selectedStrandCourseId) {
                // Find subjects from curriculum that match this strand/course
                const matchingSubjects = findSubjectsForStrandCourse(selectedStrandCourseId);
                
                if (matchingSubjects.length > 0) {
                    // Use the first matching subject
                    const subject = matchingSubjects[0];
                    const subjectCodeField = document.getElementById('subjectCode');
                    const subjectTitleField = document.getElementById('subjectTitle');
                    
                    if (subjectCodeField) {
                        subjectCodeField.value = subject.subject_code || '';
                    }
                    
                    if (subjectTitleField) {
                        subjectTitleField.value = subject.subject_name || subject.subject_title || '';
                    }
                } else {
                    // If no existing subjects, use strand/course info as fallback
                    const selectedOption = this.options[this.selectedIndex];
                    const code = selectedOption.getAttribute('data-code');
                    const name = selectedOption.getAttribute('data-name');
                    
                    const subjectCodeField = document.getElementById('subjectCode');
                    const subjectTitleField = document.getElementById('subjectTitle');
                    
                    if (subjectCodeField && code) {
                        subjectCodeField.value = code + '101';
                    }
                    
                    if (subjectTitleField && name) {
                        subjectTitleField.value = `Introduction to ${name}`;
                    }
                }
            }
        });
    }
    
    // Room dropdown
    const roomSelect = document.getElementById('room');
    if (roomSelect && allData.rooms) {
        roomSelect.innerHTML = '<option value="">Select Room...</option>';
        allData.rooms.forEach(room => {
            const option = document.createElement('option');
            option.value = room.id;
            option.textContent = `${room.room_code} - ${room.room_name}`;
            roomSelect.appendChild(option);
        });
    }
    
    // Instructor dropdown
    const instructorSelect = document.getElementById('instructor');
    if (instructorSelect && allData.instructors) {
        instructorSelect.innerHTML = '<option value="">Select Instructor...</option>';
        allData.instructors.forEach(instructor => {
            const option = document.createElement('option');
            option.value = instructor.id;
            option.textContent = instructor.instructor_name;
            instructorSelect.appendChild(option);
        });
    }
    
    // Time slot dropdown
    const timeSelect = document.getElementById('time');
    if (timeSelect && allData.time_slots) {
        timeSelect.innerHTML = '<option value="">Select time...</option>';
        allData.time_slots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot.id;
            option.textContent = timeSlot.time_description;
            timeSelect.appendChild(option);
        });
    }
}

/**
 * Load offerings based on filters
 */
async function loadOfferings() {
    try {
        const academicYear = academicYearSelect.value;
        const semester = semesterSelect.value;
        
        let url = `${API_BASE_URL}?action=get_offerings`;
        const params = new URLSearchParams();
        
        if (academicYear) params.append('academic_year', academicYear);
        if (semester) params.append('semester', semester);
        
        if (params.toString()) {
            url += '&' + params.toString();
        }
        
        const response = await fetch(url);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to load offerings');
        }
        
        currentOfferings = result.data;
        renderOfferingsTable(currentOfferings);
        
    } catch (error) {
        console.error('Error loading offerings:', error);
        showError('Failed to load offerings: ' + error.message);
    }
}

/**
 * Display offerings in the table
 */
function renderOfferingsTable(offerings) {
    const tbody = document.querySelector('tbody');
    
    if (!offerings || offerings.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-calendar-times text-4xl mb-4 text-gray-300"></i>
                        <p class="text-lg font-medium mb-2">No offerings found</p>
                        <p class="text-sm">No subject offerings found for the selected academic year and semester.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = offerings.map(offering => {
        // Format room display properly
        let roomDisplay = 'N/A';
        if (offering.room_code && offering.room_name) {
            roomDisplay = `${offering.room_code} - ${offering.room_name}`;
        } else if (offering.room_code) {
            roomDisplay = offering.room_code;
        }
        
        return `
            <tr class="hover:bg-gray-50 transition-colors duration-200">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.program_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.subject_code || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.subject_title || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.units || 3}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.section || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.time_description || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${roomDisplay}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${offering.instructor_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editOffering(${offering.id})" class="text-blue-600 hover:text-blue-900 mr-3 transition-colors duration-200">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    <button onclick="deleteOffering(${offering.id})" class="text-red-600 hover:text-red-900 transition-colors duration-200">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

/**
 * Filter offerings based on selected criteria
 */
async function filterOfferings() {
    await loadOfferings();
}

/**
 * Open add/edit modal
 */
function openAddModal() {
    isEditMode = false;
    editingOfferingId = null;
    
    // Reset form
    resetModalForm();
    
    // Update modal header with current academic year and semester
    updateModalHeader();
    
    // Show modal
    addOfferingModal.classList.remove('hidden');
}

/**
 * Update modal header with current selections
 */
function updateModalHeader() {
    const academicYear = academicYearSelect.value || 'Not Selected';
    const semester = semesterSelect.value || 'Not Selected';
    const modalHeader = document.getElementById('modalCurrentOfferings');
    
    if (modalHeader) {
        modalHeader.textContent = `Current Offerings for: ${academicYear} - ${semester}`;
    }
}

/**
 * Open edit modal with offering data
 */
async function editOffering(offeringId) {
    try {
        isEditMode = true;
        editingOfferingId = offeringId;
        
        // Get offering data
        const response = await fetch(`${API_BASE_URL}?action=get_offering&id=${offeringId}`);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to load offering data');
        }
        
        const offering = result.data;
        
        // Populate form with offering data
        populateModalForm(offering);
        
        // Update modal title
        document.querySelector('.modal-header-bg h5').textContent = 'Edit Offering';
        
        // Show modal
        addOfferingModal.classList.remove('hidden');
        
    } catch (error) {
        console.error('Error loading offering for edit:', error);
        showError('Failed to load offering data: ' + error.message);
    }
}

/**
 * Populate modal form with offering data
 */
function populateModalForm(offering) {
    // Set form values
    const courseSelect = document.getElementById('modalCourseSelect');
    const subjectCode = document.getElementById('subjectCode');
    const subjectTitle = document.getElementById('subjectTitle');
    const units = document.getElementById('units');
    const section = document.getElementById('section');
    const time = document.getElementById('time');
    const room = document.getElementById('room');
    const instructor = document.getElementById('instructor');
    
    if (courseSelect) courseSelect.value = offering.program_id || '';
    if (subjectCode) subjectCode.value = offering.subject_code || '';
    if (subjectTitle) subjectTitle.value = offering.subject_title || '';
    if (units) units.value = offering.units || '';
    if (section) section.value = offering.section || '';
    if (time) time.value = offering.time_slot_id || '';
    if (room) room.value = offering.room_code || '';
    if (instructor) instructor.value = offering.instructor_id || '';
}

/**
 * Reset modal form
 */
function resetModalForm() {
    const form = addOfferingModal.querySelector('.modal-body-bg');
    const inputs = form.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        if (input.tagName === 'SELECT') {
            input.selectedIndex = 0;
        } else {
            input.value = '';
        }
    });
}

/**
 * Close modal
 */
function closeModal() {
    addOfferingModal.classList.add('hidden');
    resetModalForm();
    isEditMode = false;
    editingOfferingId = null;
}

/**
 * Handle form submission (add or edit)
 */
async function handleFormSubmission() {
    try {
        const formData = getFormData();
        
        if (!validateFormData(formData)) {
            return;
        }
        
        showLoading();
        
        let url = API_BASE_URL;
        let method = 'POST';
        let action = 'add_offering';
        
        if (isEditMode) {
            method = 'PUT';
            action = 'update_offering';
            formData.id = editingOfferingId;
        }
        
        const response = await fetch(`${url}?action=${action}`, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to save offering');
        }
        
        showSuccess(result.message || 'Offering saved successfully');
        closeModal();
        await loadOfferings();
        hideLoading();
        
    } catch (error) {
        console.error('Error saving offering:', error);
        showError('Failed to save offering: ' + error.message);
        hideLoading();
    }
}

/**
 * Get form data from modal
 */
function getFormData() {
    const academicYear = academicYearSelect.value || '2024-2025';
    const semester = semesterSelect.value || '1st Semester';
    const subjectCode = document.getElementById('subjectCode').value;
    const subjectTitle = document.getElementById('subjectTitle').value;
    
    // Try to get subject_id, if not found, we'll create the subject
    let subjectId = getSubjectIdByCode(subjectCode);
    
    return {
        academic_year: academicYear,
        semester: semester,
        program_id: document.getElementById('modalCourseSelect').value || null, // This is actually strand_course_id
        subject_id: subjectId,
        subject_code: subjectCode,
        subject_title: subjectTitle,
        section: document.getElementById('section').value,
        instructor_id: document.getElementById('instructor').value || null,
        room_id: document.getElementById('room').value || null,
        time_slot_id: document.getElementById('time').value || null,
        max_students: 40
    };
}

/**
 * Get subject ID by subject code
 */
function getSubjectIdByCode(subjectCode) {
    if (!subjectCode || !allData.subjects) {
        // If no subject code entered, try to find by subject title
        const subjectTitle = document.getElementById('subjectTitle').value;
        if (subjectTitle && allData.subjects) {
            const subject = allData.subjects.find(s => s.subject_title === subjectTitle || s.subject_name === subjectTitle);
            return subject ? subject.id : null;
        }
        return null;
    }
    
    const subject = allData.subjects.find(s => s.subject_code === subjectCode);
    return subject ? subject.id : null;
}

/**
 * Get room ID by room code
 */
function getRoomIdByCode(roomCode) {
    if (!roomCode || !allData.rooms) return null;
    
    const room = allData.rooms.find(r => r.room_code === roomCode);
    return room ? room.id : null;
}

/**
 * Validate form data
 */
function validateFormData(formData) {
    if (!formData.academic_year) {
        showError('Please select an academic year');
        return false;
    }
    
    if (!formData.semester) {
        showError('Please select a semester');
        return false;
    }
    
    // Check if we have either subject_id or at least subject code/title
    const subjectCode = document.getElementById('subjectCode').value;
    const subjectTitle = document.getElementById('subjectTitle').value;
    
    if (!formData.subject_id && !subjectCode && !subjectTitle) {
        showError('Please enter a subject code or subject title');
        return false;
    }
    
    if (!formData.section) {
        showError('Please enter a section');
        return false;
    }
    
    return true;
}

/**
 * Delete offering
 */
async function deleteOffering(offeringId) {
    if (!confirm('Are you sure you want to delete this offering?')) {
        return;
    }
    
    try {
        showLoading();
        
        const response = await fetch(`${API_BASE_URL}?action=delete_offering&id=${offeringId}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Failed to delete offering');
        }
        
        showSuccess('Offering deleted successfully');
        await loadOfferings();
        hideLoading();
        
    } catch (error) {
        console.error('Error deleting offering:', error);
        showError('Failed to delete offering: ' + error.message);
        hideLoading();
    }
}

/**
 * Show loading indicator
 */
function showLoading() {
    // You can implement a loading spinner here
    console.log('Loading...');
}

/**
 * Hide loading indicator
 */
function hideLoading() {
    // Hide loading spinner
    console.log('Loading complete');
}

/**
 * Show success message
 */
function showSuccess(message) {
    alert('Success: ' + message);
    // You can implement a better notification system here
}

/**
 * Show error message
 */
function showError(message) {
    alert('Error: ' + message);
    // You can implement a better notification system here
}

/**
 * Select a random offering (or add sample data)
 */
function selectRandomOffering() {
    if (currentOfferings && currentOfferings.length > 0) {
        // If we have offerings, select a random one
        const randomIndex = Math.floor(Math.random() * currentOfferings.length);
        const selectedOffering = currentOfferings[randomIndex];
        
        showSuccess(`Selected offering: ${selectedOffering.subject_code} - ${selectedOffering.subject_title} (Section ${selectedOffering.section})`);
        
        // You can add more functionality here, like highlighting the selected row
        highlightOffering(selectedOffering.id);
    } else {
        // If no offerings, suggest adding one
        showSuccess('No offerings available. Please add a new offering first.');
        openAddModal();
    }
}

/**
 * Highlight a specific offering in the table
 */
function highlightOffering(offeringId) {
    // Remove previous highlights
    document.querySelectorAll('tbody tr').forEach(row => {
        row.classList.remove('bg-yellow-100');
    });
    
    // Add highlight to selected offering
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const editBtn = row.querySelector('.btn-edit');
        if (editBtn && editBtn.onclick && editBtn.onclick.toString().includes(offeringId)) {
            row.classList.add('bg-yellow-100');
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
}