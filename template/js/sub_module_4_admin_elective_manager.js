// Elective Manager JavaScript
class ElectiveManager {
    constructor() {
        this.electives = [];
        this.programs = [];
        this.courses = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_4_admin_elective_manager_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadElectives();
        this.loadPrograms();
        this.loadCourses();
    }

    bindEvents() {
        // Modal controls
        const modal = document.getElementById('addElectiveModal');
        const openModalButton = document.getElementById('openAddElectiveModal');
        const closeModalButton = document.getElementById('closeAddElectiveModal');

        if (openModalButton) {
            openModalButton.addEventListener('click', () => this.showModal());
        }

        if (closeModalButton) {
            closeModalButton.addEventListener('click', () => this.hideModal());
        }

        // Close modal when clicking backdrop
        if (modal) {
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    this.hideModal();
                }
            });
        }

        // Close modal with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                this.hideModal();
            }
        });

        // Program selection change
        const programSelect = document.getElementById('program_select');
        if (programSelect) {
            programSelect.addEventListener('change', (e) => {
                this.filterCoursesByProgram(e.target.value);
            });
        }

        // Form submission
        const form = document.querySelector('#addElectiveModal form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleFormSubmit();
            });
        }
    }

    showModal() {
        const modal = document.getElementById('addElectiveModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        this.resetForm();
    }

    hideModal() {
        const modal = document.getElementById('addElectiveModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        this.currentEditId = null;
    }

    async loadElectives() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=list`);
            const result = await response.json();
            
            if (result.success) {
                this.electives = result.data;
                this.renderElectives();
            } else {
                this.showMessage('Failed to load electives: ' + result.message, 'error');
                this.renderElectives(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading electives:', error);
            this.showMessage('Error loading electives. Please try again.', 'error');
            this.renderElectives(); // Show empty state
        }
    }

    async loadPrograms() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=programs`);
            const result = await response.json();
            
            if (result.success) {
                this.programs = result.data;
                this.populateProgramDropdown();
            } else {
                console.error('Failed to load programs:', result.message);
            }
        } catch (error) {
            console.error('Error loading programs:', error);
        }
    }

    async loadCourses() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=courses`);
            const result = await response.json();
            
            if (result.success) {
                this.courses = result.data;
            } else {
                console.error('Failed to load courses:', result.message);
            }
        } catch (error) {
            console.error('Error loading courses:', error);
        }
    }

    populateProgramDropdown() {
        const programSelect = document.getElementById('program_select');
        if (programSelect) {
            programSelect.innerHTML = '<option value="">Select a Program</option>';
            this.programs.forEach(program => {
                const option = document.createElement('option');
                option.value = program.id;
                option.textContent = `${program.program_code} - ${program.program_title}`;
                programSelect.appendChild(option);
            });
        }
    }

    filterCoursesByProgram(programId) {
        // This method is now handled by the multi-select dropdown JavaScript
        // The loadCourses function in the HTML handles program filtering
        console.log('Program changed to:', programId);
    }

    renderElectives() {
        const tbody = document.getElementById('electiveTableBody');
        if (!tbody) return;

        if (this.electives.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-list text-3xl mb-2 block"></i>
                        <p class="text-lg">No electives found</p>
                        <p class="text-sm">Add your first elective group to get started</p>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = this.electives.map(elective => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${elective.group_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${elective.elective_code || 'N/A'}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${elective.group_description || 'No description'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${elective.program_title || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button class="text-indigo-600 hover:text-indigo-900 mr-4" onclick="electiveManager.editElective(${elective.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="text-red-600 hover:text-red-900" onclick="electiveManager.deleteElective(${elective.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updateElective(this.currentEditId, formData);
        } else {
            this.createElective(formData);
        }
    }

    getFormData() {
        return {
            elective_name: document.getElementById('elective_name').value.trim(),
            elective_code: document.getElementById('elective_code').value.trim(),
            program_id: document.getElementById('program_select').value,
            course_ids: document.getElementById('selected_courses').value, // Now gets multiple course IDs
            description: document.getElementById('description').value.trim()
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.elective_name) errors.push('Elective name is required');
        if (!data.elective_code) errors.push('Elective code is required');
        if (!data.program_id) errors.push('Program is required');
        if (!data.course_ids || data.course_ids.trim() === '') errors.push('At least one course is required');

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createElective(data) {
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
                this.showMessage('Elective created successfully!', 'success');
                this.hideModal();
                this.loadElectives();
            } else {
                this.showMessage('Failed to create elective: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error creating elective:', error);
            this.showMessage('Error creating elective. Please try again.', 'error');
        }
    }

    async updateElective(id, data) {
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
                this.showMessage('Elective updated successfully!', 'success');
                this.hideModal();
                this.loadElectives();
            } else {
                this.showMessage('Failed to update elective: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error updating elective:', error);
            this.showMessage('Error updating elective. Please try again.', 'error');
        }
    }

    async deleteElective(id) {
        if (!confirm('Are you sure you want to delete this elective?')) {
            return;
        }

        try {
            const response = await fetch(`${this.apiBaseUrl}?action=delete&id=${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Elective deleted successfully!', 'success');
                this.loadElectives();
            } else {
                this.showMessage('Failed to delete elective: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error deleting elective:', error);
            this.showMessage('Error deleting elective. Please try again.', 'error');
        }
    }

    editElective(id) {
        const elective = this.electives.find(e => e.id === id);
        if (elective) {
            this.currentEditId = id;
            this.populateForm(elective);
            this.showModal();
        }
    }

    populateForm(elective) {
        document.getElementById('elective_name').value = elective.group_name || '';
        document.getElementById('elective_code').value = elective.elective_code || '';
        document.getElementById('program_select').value = elective.program_id || '';
        document.getElementById('description').value = elective.group_description || '';
        
        // Trigger program change to load courses for multi-select
        if (elective.program_id) {
            const programSelect = document.getElementById('program_select');
            programSelect.dispatchEvent(new Event('change'));
        }
        
        // Set selected courses after courses are loaded
        setTimeout(() => {
            if (elective.course_ids) {
                // If course_ids is a string of comma-separated IDs
                const courseIds = elective.course_ids.split(',');
                // Clear current selection
                selectedCourses = [];
                // Add each course to selection
                courseIds.forEach(courseId => {
                    const course = allCourses.find(c => c.id === courseId.trim());
                    if (course) {
                        selectedCourses.push({
                            id: course.id,
                            name: course.name,
                            code: course.code
                        });
                    }
                });
                updateSelectedCoursesDisplay();
                updateHiddenInput();
                updateCheckboxes();
            }
        }, 200);
    }

    resetForm() {
        document.getElementById('elective_name').value = '';
        document.getElementById('elective_code').value = '';
        document.getElementById('program_select').value = '';
        document.getElementById('description').value = '';
        
        // Reset multi-select dropdown
        if (typeof selectedCourses !== 'undefined') {
            selectedCourses = [];
            if (typeof updateSelectedCoursesDisplay === 'function') {
                updateSelectedCoursesDisplay();
            }
            if (typeof updateHiddenInput === 'function') {
                updateHiddenInput();
            }
        }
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

// Initialize the elective manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.electiveManager = new ElectiveManager();
});