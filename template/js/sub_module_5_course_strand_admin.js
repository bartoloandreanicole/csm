// Course Strand Assignment Manager
class StrandAssignmentManager {
    constructor() {
        this.assignments = [];
        this.programs = [];
        this.courses = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_5_course_strand_admin_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadAssignments();
        this.loadPrograms();
    }

    bindEvents() {
        // Modal controls
        const modal = document.getElementById('assignmentModal');
        const modalPanel = document.getElementById('assignmentModalPanel');
        const openButton = document.getElementById('openAssignmentModal');
        const closeButton = document.getElementById('closeAssignmentModal');
        const backdrop = modal.querySelector('.bg-opacity-70');

        if (openButton) {
            openButton.addEventListener('click', () => this.showModal());
        }

        if (closeButton) {
            closeButton.addEventListener('click', () => this.hideModal());
        }

        if (backdrop) {
            backdrop.addEventListener('click', () => this.hideModal());
        }

        // Close modal with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                this.hideModal();
            }
        });

        // Program selection change
        const programSelect = document.getElementById('select_program');
        if (programSelect) {
            programSelect.addEventListener('change', (e) => {
                this.loadCoursesByProgram(e.target.value);
            });
        }

        // Course selection change
        const courseSelect = document.getElementById('course_select');
        if (courseSelect) {
            courseSelect.addEventListener('change', (e) => {
                this.updateCourseInfo(e.target.value);
            });
        }

        // Form submission
        const form = document.querySelector('#assignmentModal form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleFormSubmit();
            });
        }
    }

    showModal() {
        const modal = document.getElementById('assignmentModal');
        const modalPanel = document.getElementById('assignmentModalPanel');
        
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        setTimeout(() => {
            modalPanel.classList.remove('opacity-0', 'scale-95');
            modalPanel.classList.add('opacity-100', 'scale-100');
        }, 10);
        
        this.resetForm();
    }

    hideModal() {
        const modal = document.getElementById('assignmentModal');
        const modalPanel = document.getElementById('assignmentModalPanel');
        
        modalPanel.classList.remove('opacity-100', 'scale-100');
        modalPanel.classList.add('opacity-0', 'scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 300);
        
        this.currentEditId = null;
    }

    async loadAssignments() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=assignments`);
            const result = await response.json();
            
            if (result.success) {
                this.assignments = result.data;
                this.renderAssignments();
            } else {
                this.showMessage('Failed to load assignments: ' + result.message, 'error');
                this.renderAssignments(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading assignments:', error);
            this.showMessage('Error loading assignments. Please try again.', 'error');
            this.renderAssignments(); // Show empty state
        }
    }

    async loadPrograms() {
        try {
            console.log('Loading programs from:', `${this.apiBaseUrl}?action=programs`);
            const response = await fetch(`${this.apiBaseUrl}?action=programs`);
            console.log('Programs response status:', response.status);
            const result = await response.json();
            console.log('Programs result:', result);
            
            if (result.success) {
                this.programs = result.data;
                this.populateProgramDropdown();
            } else {
                console.error('Failed to load programs:', result.message);
                this.showMessage('Failed to load programs: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error loading programs:', error);
            this.showMessage('Error loading programs. Please check console for details.', 'error');
        }
    }

    async loadCoursesByProgram(programId) {
        if (!programId) {
            document.getElementById('course_select').innerHTML = '<option value="">Select Course</option>';
            this.updateCourseInfo('');
            return;
        }

        try {
            console.log('Loading courses for program:', programId);
            const response = await fetch(`${this.apiBaseUrl}?action=courses&program_id=${programId}`);
            console.log('Courses response status:', response.status);
            const result = await response.json();
            console.log('Courses result:', result);
            
            if (result.success) {
                this.courses = result.data;
                this.populateCourseDropdown();
            } else {
                console.error('Failed to load courses:', result.message);
                this.showMessage('Failed to load courses: ' + result.message, 'error');
                this.courses = [];
                this.populateCourseDropdown();
            }
        } catch (error) {
            console.error('Error loading courses:', error);
            this.showMessage('Error loading courses. Please check console for details.', 'error');
            this.courses = [];
            this.populateCourseDropdown();
        }
    }

    populateProgramDropdown() {
        console.log('Populating program dropdown with:', this.programs);
        const programSelect = document.getElementById('select_program');
        console.log('Program select element:', programSelect);
        
        if (programSelect) {
            programSelect.innerHTML = '<option value="">Select Program</option>';
            this.programs.forEach(program => {
                console.log('Adding program:', program);
                const option = document.createElement('option');
                option.value = program.id;
                option.textContent = `${program.program_code} - ${program.program_title}`;
                programSelect.appendChild(option);
            });
            console.log('Program dropdown populated with', this.programs.length, 'programs');
        } else {
            console.error('Program select element not found!');
        }
    }

    populateCourseDropdown() {
        const courseSelect = document.getElementById('course_select');
        if (courseSelect) {
            courseSelect.innerHTML = '<option value="">Select Course</option>';
            
            this.courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = `${course.course_code} - ${course.course_title}`;
                option.dataset.units = course.units;
                option.dataset.type = course.course_type;
                option.dataset.description = course.course_description || '';
                courseSelect.appendChild(option);
            });
        }
    }

    updateCourseInfo(courseId) {
        const courseInfoDiv = document.getElementById('course_info');
        const unitsDisplay = document.getElementById('units_display');
        
        if (!courseId) {
            courseInfoDiv.innerHTML = 'Select a course to view details';
            unitsDisplay.value = '';
            return;
        }

        const course = this.courses.find(c => c.id == courseId);
        if (course) {
            courseInfoDiv.innerHTML = `
                <strong>${course.course_code}</strong><br>
                <span class="text-gray-600">${course.course_title}</span><br>
                <span class="text-sm text-gray-500">Type: ${course.course_type}</span><br>
                <span class="text-sm text-gray-500">Units: ${course.units}</span>
            `;
            unitsDisplay.value = course.units;
        }
    }

    renderAssignments() {
        const tbody = document.getElementById('assignmentsTableBody');
        if (!tbody) return;

        if (this.assignments.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-clipboard-list text-3xl mb-2 block"></i>
                        <p class="text-lg">No course strand assignments found</p>
                        <p class="text-sm">Create your first assignment to get started</p>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = this.assignments.map(assignment => `
            <tr class="hover:bg-gray-50">
                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900">${assignment.course_code || 'N/A'}</td>
                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900">${assignment.course_title || 'N/A'}</td>
                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">${assignment.units || 'N/A'}</td>
                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">${assignment.year_level || 'N/A'}</td>
                <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">${assignment.semester || 'N/A'}</td>
                <td class="px-3 py-3 whitespace-nowrap text-sm">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${this.getStatusColor(assignment.assignment_status)}">
                        ${assignment.assignment_status || 'Pending'}
                    </span>
                </td>
                <td class="px-3 py-3 whitespace-nowrap text-sm font-medium space-x-2">
                    <button class="text-gray-600 hover:text-blue-600" onclick="assignmentManager.editAssignment(${assignment.id})" title="Edit">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button class="text-gray-600 hover:text-red-600" onclick="assignmentManager.deleteAssignment(${assignment.id})" title="Delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    getStatusColor(status) {
        switch (status) {
            case 'Assigned':
                return 'bg-green-100 text-green-800';
            case 'Unassigned':
                return 'bg-red-100 text-red-800';
            case 'Pending':
                return 'bg-yellow-100 text-yellow-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updateAssignment(this.currentEditId, formData);
        } else {
            this.createAssignment(formData);
        }
    }

    getFormData() {
        return {
            program_id: document.getElementById('select_program').value,
            course_id: document.getElementById('course_select').value,
            strand_name: document.getElementById('select_major').value.trim(),
            year_level: document.getElementById('year_level').value,
            semester: document.getElementById('semester').value,
            assignment_status: document.getElementById('status').value
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.program_id) errors.push('Program is required');
        if (!data.course_id) errors.push('Course is required');
        if (!data.year_level) errors.push('Year level is required');
        if (!data.semester) errors.push('Semester is required');
        if (!data.assignment_status) errors.push('Status is required');

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createAssignment(data) {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=create`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Course strand assignment created successfully!', 'success');
                this.hideModal();
                this.loadAssignments();
            } else {
                this.showMessage('Failed to create assignment: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error creating assignment:', error);
            this.showMessage('Error creating assignment. Please try again.', 'error');
        }
    }

    async updateAssignment(id, data) {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=update`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({id, ...data})
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Course strand assignment updated successfully!', 'success');
                this.hideModal();
                this.loadAssignments();
            } else {
                this.showMessage('Failed to update assignment: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error updating assignment:', error);
            this.showMessage('Error updating assignment. Please try again.', 'error');
        }
    }

    async deleteAssignment(id) {
        if (!confirm('Are you sure you want to delete this course strand assignment?')) {
            return;
        }

        try {
            const response = await fetch(`${this.apiBaseUrl}?action=delete&id=${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Course strand assignment deleted successfully!', 'success');
                this.loadAssignments();
            } else {
                this.showMessage('Failed to delete assignment: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error deleting assignment:', error);
            this.showMessage('Error deleting assignment. Please try again.', 'error');
        }
    }

    editAssignment(id) {
        const assignment = this.assignments.find(a => a.id === id);
        if (assignment) {
            this.currentEditId = id;
            this.populateForm(assignment);
            this.showModal();
        }
    }

    populateForm(assignment) {
        document.getElementById('select_program').value = assignment.program_id || '';
        document.getElementById('select_major').value = assignment.strand_name || '';
        document.getElementById('year_level').value = assignment.year_level || '';
        document.getElementById('semester').value = assignment.semester || '';
        document.getElementById('status').value = assignment.assignment_status || '';
        
        // Load courses for the selected program
        if (assignment.program_id) {
            this.loadCoursesByProgram(assignment.program_id);
        }
        
        // Set course after courses are loaded
        setTimeout(() => {
            if (assignment.course_id) {
                document.getElementById('course_select').value = assignment.course_id;
                this.updateCourseInfo(assignment.course_id);
            }
        }, 100);
    }

    resetForm() {
        document.getElementById('select_program').value = '';
        document.getElementById('select_major').value = '';
        document.getElementById('course_select').innerHTML = '<option value="">Select Course</option>';
        document.getElementById('year_level').value = '';
        document.getElementById('semester').value = '';
        document.getElementById('status').value = '';
        document.getElementById('units_display').value = '';
        document.getElementById('course_info').innerHTML = 'Select a course to view details';
    }

    showMessage(message, type) {
        // Create or update message container
        let container = document.getElementById('messageContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'messageContainer';
            container.className = 'fixed top-4 right-4 z-50';
            document.body.appendChild(container);
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `p-4 mb-4 rounded-lg shadow-lg transition-opacity duration-300 ${
            type === 'success' ? 'bg-green-100 text-green-800 border border-green-300' : 
            'bg-red-100 text-red-800 border border-red-300'
        }`;
        messageDiv.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;

        container.appendChild(messageDiv);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            messageDiv.style.opacity = '0';
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.parentNode.removeChild(messageDiv);
                }
            }, 300);
        }, 5000);
    }
}

// Initialize the assignment manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Only initialize if we're on the course strand assignment page
    if (document.getElementById('assignmentModal')) {
        window.assignmentManager = new StrandAssignmentManager();
    }
});