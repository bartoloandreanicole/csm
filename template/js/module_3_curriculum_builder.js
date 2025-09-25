document.addEventListener('DOMContentLoaded', () => {
    const createProgramBtn = document.getElementById('createProgramBtn');
    const createProgramModal = document.getElementById('createProgramModal');
    const closeModalBtns = document.querySelectorAll('.close-modal');
    const createBtn = document.querySelector('.bg-gradient-to-r');
    const curriculumTableBody = document.querySelector('tbody');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    // API Base URL
    const API_BASE = 'php/module_3_curriculum_builder_backend.php';

    // Global data storage
    let curriculumData = [];
    let programs = [];
    let courses = [];
    let deleteItemId = null;

    // Initialize the page
    init();

    function init() {
        loadAllData();
        setupEventListeners();
    }

    function setupEventListeners() {
        // Modal controls
        createProgramBtn.addEventListener('click', showModal);
        closeModalBtns.forEach(btn => {
            btn.addEventListener('click', hideModal);
        });
        createProgramModal.addEventListener('click', (e) => {
            if (e.target === createProgramModal) {
                hideModal();
            }
        });

        // Form submission
        createBtn.addEventListener('click', handleCreateProgram);

        // Clear form when modal opens
        createProgramBtn.addEventListener('click', clearForm);

        // Delete confirmation modal controls
        cancelDeleteBtn.addEventListener('click', hideDeleteConfirmation);
        confirmDeleteBtn.addEventListener('click', confirmDelete);
        
        // Close delete modal when clicking outside
        deleteConfirmModal.addEventListener('click', (e) => {
            if (e.target === deleteConfirmModal) {
                hideDeleteConfirmation();
            }
        });
    }

    function showModal() {
        createProgramModal.classList.remove('hidden');
        createProgramModal.classList.add('flex');
    }

    function hideModal() {
        createProgramModal.classList.remove('flex');
        createProgramModal.classList.add('hidden');
    }

    function showDeleteConfirmation(curriculumId) {
        deleteItemId = curriculumId;
        deleteConfirmModal.classList.remove('hidden');
        deleteConfirmModal.classList.add('flex');
    }

    function hideDeleteConfirmation() {
        deleteConfirmModal.classList.remove('flex');
        deleteConfirmModal.classList.add('hidden');
        deleteItemId = null;
    }

    function confirmDelete() {
        if (deleteItemId) {
            deleteCurriculumEntry(deleteItemId);
            hideDeleteConfirmation();
        }
    }

    function clearForm() {
        document.getElementById('programName').value = '';
        document.getElementById('strandCourse').value = '';
        document.getElementById('academicYear').value = '';
        document.getElementById('courseCode').value = '';
        document.getElementById('courseTitle').value = '';
        document.getElementById('courseDescription').value = '';
        document.getElementById('creditUnits').value = '';
        document.getElementById('learningObjectives').value = '';
        document.getElementById('learningOutcomes').value = '';
    }

    // API Functions
    async function loadAllData() {
        try {
            showLoading();
            const response = await fetch(`${API_BASE}?action=get_all_data`);
            const result = await response.json();
            
            if (result.success) {
                curriculumData = result.data.curriculum;
                programs = result.data.programs;
                courses = result.data.courses;
                renderCurriculumTable();
            } else {
                showError('Failed to load data: ' + result.message);
            }
        } catch (error) {
            console.error('Error loading data:', error);
            showError('Failed to load data. Please check your connection.');
        } finally {
            hideLoading();
        }
    }

    async function handleCreateProgram() {
        try {
            // Get form data
            const formData = {
                program_name: document.getElementById('programName').value.trim(),
                strand_course: document.getElementById('strandCourse').value.trim(),
                academic_year: document.getElementById('academicYear').value.trim(),
                course_code: document.getElementById('courseCode').value.trim(),
                course_title: document.getElementById('courseTitle').value.trim(),
                course_description: document.getElementById('courseDescription').value.trim(),
                credit_units: parseInt(document.getElementById('creditUnits').value) || 0,
                learning_objectives: document.getElementById('learningObjectives').value.trim(),
                learning_outcomes: document.getElementById('learningOutcomes').value.trim()
            };

            // First, create or find the strand/course if provided
            if (formData.strand_course) {
                await createStrandCourseIfNeeded(formData.strand_course);
            }

            // Validate required fields
            if (!formData.program_name) {
                showError('Program name is required');
                return;
            }
            if (!formData.course_code || !formData.course_title) {
                showError('Course code and title are required');
                return;
            }

            showLoading();

            const response = await fetch(`${API_BASE}?action=create_complete_program`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Program and course created successfully!');
                hideModal();
                clearForm();
                loadAllData(); // Refresh the table
            } else {
                showError('Failed to create program: ' + result.message);
            }
        } catch (error) {
            console.error('Error creating program:', error);
            showError('Failed to create program. Please try again.');
        } finally {
            hideLoading();
        }
    }

    async function deleteCurriculumEntry(curriculumId) {
        try {
            showLoading();
            const response = await fetch(`${API_BASE}?action=delete_curriculum_entry&id=${curriculumId}`, {
                method: 'DELETE'
            });

            const result = await response.json();

            if (result.success) {
                showSuccess('Curriculum entry deleted successfully!');
                loadAllData(); // Refresh the table
            } else {
                showError('Failed to delete entry: ' + result.message);
            }
        } catch (error) {
            console.error('Error deleting entry:', error);
            showError('Failed to delete entry. Please try again.');
        } finally {
            hideLoading();
        }
    }

    // UI Functions
    function renderCurriculumTable(curriculum) {
        const tbody = document.querySelector('tbody');
        
        if (!curriculum || curriculum.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-book-open text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium mb-2">No curriculum data found</p>
                            <p class="text-sm">Start by creating your first program to build your curriculum.</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = curriculum.map(entry => `
            <tr class="hover:bg-gray-50 transition-colors duration-200">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    ${entry.strand_course_code && entry.strand_course_name ? 
                        `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStrandCourseTypeColor(entry.strand_course_type)}">
                            ${entry.strand_course_code} - ${entry.strand_course_name}
                        </span>` : 
                        '<span class="text-gray-400">No Strand/Course</span>'
                    }
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${entry.program_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${entry.course_code || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${entry.course_title || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${entry.credit_units || 3}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${entry.academic_year || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editCurriculumEntry(${entry.curriculum_id})" class="text-blue-600 hover:text-blue-900 mr-3 transition-colors duration-200">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    <button onclick="deleteCurriculumEntry(${entry.curriculum_id})" class="text-red-600 hover:text-red-900 transition-colors duration-200">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function showLoading() {
        // Create loading overlay if it doesn't exist
        let loadingOverlay = document.getElementById('loadingOverlay');
        if (!loadingOverlay) {
            loadingOverlay = document.createElement('div');
            loadingOverlay.id = 'loadingOverlay';
            loadingOverlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            loadingOverlay.innerHTML = `
                <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                    <span class="text-gray-700">Loading...</span>
                </div>
            `;
            document.body.appendChild(loadingOverlay);
        }
        loadingOverlay.classList.remove('hidden');
    }

    function hideLoading() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.classList.add('hidden');
        }
    }

    function showSuccess(message) {
        showNotification(message, 'success');
    }

    function showError(message) {
        showNotification(message, 'error');
    }

    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${
            type === 'success' ? 'bg-green-500 text-white' :
            type === 'error' ? 'bg-red-500 text-white' :
            'bg-blue-500 text-white'
        }`;
        
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${
                    type === 'success' ? 'fa-check-circle' :
                    type === 'error' ? 'fa-exclamation-circle' :
                    'fa-info-circle'
                } mr-2"></i>
                <span>${message}</span>
                <button class="ml-2 text-white hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // Global functions for button clicks
    window.editCurriculumEntry = function(curriculumId) {
        // Find the curriculum entry
        const entry = curriculumData.find(item => item.curriculum_id == curriculumId);
        if (!entry) {
            showError('Curriculum entry not found');
            return;
        }

        // Populate the form with existing data
        document.getElementById('programName').value = entry.program_name || '';
        document.getElementById('strandCourse').value = entry.strand_course || '';
        document.getElementById('academicYear').value = entry.academic_year || '';
        document.getElementById('courseCode').value = entry.course_code || '';
        document.getElementById('courseTitle').value = entry.course_title || '';
        document.getElementById('courseDescription').value = entry.course_description || '';
        document.getElementById('creditUnits').value = entry.credit_units || '';
        document.getElementById('learningObjectives').value = entry.learning_objectives || '';
        document.getElementById('learningOutcomes').value = entry.learning_outcomes || '';

        // Show the modal
        showModal();

        // Change the create button to update mode
        createBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update';
        createBtn.onclick = () => handleUpdateProgram(curriculumId, entry.course_id, entry.program_id);
    };

    window.deleteCurriculumEntry = deleteCurriculumEntry;
    window.showDeleteConfirmation = showDeleteConfirmation;

    async function handleUpdateProgram(curriculumId, courseId, programId) {
        try {
            // Get form data
            const formData = {
                program_name: document.getElementById('programName').value.trim(),
                strand_course: document.getElementById('strandCourse').value.trim(),
                academic_year: document.getElementById('academicYear').value.trim(),
                course_code: document.getElementById('courseCode').value.trim(),
                course_title: document.getElementById('courseTitle').value.trim(),
                course_description: document.getElementById('courseDescription').value.trim(),
                credit_units: parseInt(document.getElementById('creditUnits').value) || 0,
                learning_objectives: document.getElementById('learningObjectives').value.trim(),
                learning_outcomes: document.getElementById('learningOutcomes').value.trim()
            };

            // Validate required fields
            if (!formData.program_name || !formData.course_code || !formData.course_title) {
                showError('Program name, course code, and course title are required');
                return;
            }

            showLoading();

            // Update program
            const programUpdateData = {
                id: programId,
                program_name: formData.program_name
            };

            const programResponse = await fetch(`${API_BASE}?action=update_program`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(programUpdateData)
            });

            // Update course
            const courseUpdateData = {
                id: courseId,
                course_code: formData.course_code,
                course_title: formData.course_title,
                course_description: formData.course_description,
                credit_units: formData.credit_units,
                learning_objectives: formData.learning_objectives,
                learning_outcomes: formData.learning_outcomes
            };

            const courseResponse = await fetch(`${API_BASE}?action=update_course`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(courseUpdateData)
            });

            // Update curriculum entry
            const curriculumUpdateData = {
                id: curriculumId,
                academic_year: formData.academic_year,
                semester: 1,
                year_level: 1
            };

            const curriculumResponse = await fetch(`${API_BASE}?action=update_curriculum_entry`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(curriculumUpdateData)
            });

            const programResult = await programResponse.json();
            const courseResult = await courseResponse.json();
            const curriculumResult = await curriculumResponse.json();

            if (programResult.success && courseResult.success && curriculumResult.success) {
                showSuccess('Program updated successfully!');
                hideModal();
                resetCreateButton();
                loadAllData(); // Refresh the table
            } else {
                showError('Failed to update program');
            }
        } catch (error) {
            console.error('Error updating program:', error);
            showError('Failed to update program. Please try again.');
        } finally {
            hideLoading();
        }
    }

    function resetCreateButton() {
        createBtn.innerHTML = '<i class="fas fa-plus mr-2"></i>Create';
        createBtn.onclick = handleCreateProgram;
    }

    // Reset button when modal closes
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', resetCreateButton);
    });

    /**
     * Create strand/course if it doesn't exist
     */
    async function createStrandCourseIfNeeded(strandCourseInput) {
        try {
            // Check if it's a code (like BSIT) or full name
            const isCode = strandCourseInput.length <= 10 && strandCourseInput.toUpperCase() === strandCourseInput;
            
            const strandCourseData = {
                code: isCode ? strandCourseInput.toUpperCase() : strandCourseInput.substring(0, 10).toUpperCase(),
                name: isCode ? `${strandCourseInput} Program` : strandCourseInput,
                type: 'course', // Default to course, can be changed later
                department: 'General',
                description: `Auto-created from curriculum builder: ${strandCourseInput}`
            };

            const response = await fetch('php/module_3_curriculum_builder_backend.php?action=create_strand_course', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(strandCourseData)
            });

            const result = await response.json();
            
            if (result.success) {
                console.log('Strand/Course created successfully:', result);
                // Optionally reload data to show the new strand/course
                await loadCurriculumData();
            } else {
                // If it already exists, that's fine
                console.log('Strand/Course might already exist:', result.message);
            }
        } catch (error) {
            console.error('Error creating strand/course:', error);
            // Don't throw error, just log it as it's not critical
        }
    }

    function getStrandCourseTypeColor(type) {
        switch(type) {
            case 'strand': return 'bg-green-100 text-green-800';
            case 'course': return 'bg-blue-100 text-blue-800';
            case 'program': return 'bg-purple-100 text-purple-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }
});