// Prerequisite Configuration JavaScript
class PrerequisiteConfiguration {
    constructor() {
        this.prerequisites = [];
        this.availablePrograms = [];
        this.availablePrerequisites = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_3_admin_configuration_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadPrerequisites();
        this.loadPrograms();
        this.loadAvailablePrerequisites();
    }

    async loadPrerequisites() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=list`);
            const result = await response.json();
            
            console.log('Prerequisites API response:', result);
            
            if (result.success) {
                this.prerequisites = result.data.map(prereq => ({
                    id: prereq.id || 0,
                    code: prereq.course_code || 'undefined',
                    subjectTitle: prereq.course_title || 'undefined',
                    prerequisites: prereq.prerequisite_code || 'undefined',
                    units: prereq.units || 'undefined',
                    program: prereq.program_code || 'undefined',
                    year: prereq.year_level || 'undefined Year',
                    semester: prereq.semester || 'undefined'
                }));
                this.renderPrerequisites();
            } else {
                this.showMessage('Failed to load prerequisites: ' + result.message, 'error');
                this.renderPrerequisites(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading prerequisites:', error);
            this.showMessage('Error loading prerequisites. Please try again.', 'error');
            this.renderPrerequisites(); // Show empty state
        }
    }

    async loadPrograms() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=programs`);
            const result = await response.json();
            
            if (result.success) {
                this.availablePrograms = result.data.map(program => ({
                    id: program.id,
                    code: program.program_code || 'undefined',
                    name: program.program_title || 'undefined'
                }));
                this.populatePrograms();
            } else {
                console.error('Failed to load programs:', result.message);
            }
        } catch (error) {
            console.error('Error loading programs:', error);
        }
    }

    async loadAvailablePrerequisites() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=courses`);
            const result = await response.json();
            
            if (result.success) {
                this.availablePrerequisites = result.data.map(course => ({
                    id: course.id,
                    code: course.course_code || 'undefined',
                    title: course.course_title || 'undefined'
                }));
                this.populatePrerequisites();
            } else {
                console.error('Failed to load available prerequisites:', result.message);
            }
        } catch (error) {
            console.error('Error loading available prerequisites:', error);
        }
    }

    bindEvents() {
        // Form submission
        document.getElementById('prereqForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit();
        });

        // Add form submission
        document.getElementById('addPrereqForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleAddFormSubmit();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });


        // Reset button
        const resetButton = document.getElementById('resetBtn');
        if (resetButton) {
            resetButton.addEventListener('click', () => {
                this.handleReset();
            });
        } else {
            console.warn('Reset button not found');
        }

        // Close modal buttons using more robust event delegation
        document.addEventListener('click', (e) => {
            const target = e.target;
            
            // Check if click is on X button or its child elements (like the icon)
            const closeEditBtn = target.closest('#closeModalBtn');
            const closeAddBtn = target.closest('#closeAddModalBtn');
            const closeConfirmBtn = target.closest('#closeConfirmModalBtn');
            
            if (closeEditBtn) {
                console.log('Edit modal X button clicked');
                e.preventDefault();
                e.stopPropagation();
                this.hideEditModal();
                return;
            }
            
            if (closeAddBtn) {
                console.log('Add modal X button clicked');
                e.preventDefault();
                e.stopPropagation();
                this.hideAddModal();
                return;
            }
            
            if (closeConfirmBtn) {
                console.log('Confirm modal X button clicked');
                e.preventDefault();
                e.stopPropagation();
                this.hideConfirmModal();
                return;
            }
        });

        // Modal events
        document.getElementById('confirmCancel').addEventListener('click', () => {
            this.hideConfirmModal();
        });

        document.getElementById('confirmAction').addEventListener('click', () => {
            this.executeConfirmAction();
        });

        // Select Prerequisites, Edit and delete buttons (event delegation)
        document.getElementById('prerequisitesTableBody').addEventListener('click', (e) => {
            if (e.target.closest('.select-prereq-btn')) {
                const id = parseInt(e.target.closest('.select-prereq-btn').dataset.id);
                this.selectPrerequisites(id);
            } else if (e.target.closest('.edit-prereq-btn')) {
                const id = parseInt(e.target.closest('.edit-prereq-btn').dataset.id);
                this.editPrerequisite(id);
            } else if (e.target.closest('.delete-prereq-btn')) {
                const id = parseInt(e.target.closest('.delete-prereq-btn').dataset.id);
                this.confirmDelete(id);
            }
        });

        // Close modal when clicking outside
        document.getElementById('editPrereqModal').addEventListener('click', (e) => {
            if (e.target.id === 'editPrereqModal') {
                this.hideEditModal();
            }
        });

        // Close add modal when clicking outside
        document.getElementById('addPrereqModal').addEventListener('click', (e) => {
            if (e.target.id === 'addPrereqModal') {
                this.hideAddModal();
            }
        });

        // Close confirm modal when clicking outside
        document.getElementById('confirmModal').addEventListener('click', (e) => {
            if (e.target.id === 'confirmModal') {
                this.hideConfirmModal();
            }
        });

        // Keyboard support for modals
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const editModal = document.getElementById('editPrereqModal');
                const addModal = document.getElementById('addPrereqModal');
                const confirmModal = document.getElementById('confirmModal');
                
                if (!editModal.classList.contains('hidden')) {
                    this.hideEditModal();
                } else if (!addModal.classList.contains('hidden')) {
                    this.hideAddModal();
                } else if (!confirmModal.classList.contains('hidden')) {
                    this.hideConfirmModal();
                }
            }
        });
    }

    populatePrograms() {
        const programSelect = document.getElementById('program');
        programSelect.innerHTML = '<option value="">Select program</option>';
        
        this.availablePrograms.forEach(program => {
            const option = document.createElement('option');
            option.value = program.code;
            option.textContent = program.name;
            programSelect.appendChild(option);
        });
    }

    populatePrerequisites() {
        const prereqSelect = document.getElementById('choosePrereq');
        if (prereqSelect) {
            prereqSelect.innerHTML = '<option value="">Choose prerequisite</option>';
            
            this.availablePrerequisites.forEach(prereq => {
                const option = document.createElement('option');
                option.value = prereq.code;
                option.textContent = `${prereq.code} - ${prereq.title}`;
                prereqSelect.appendChild(option);
            });
        }
        
        // Also populate the add modal dropdowns
        this.populateAddModalDropdowns();
    }
    
    populateAddModalDropdowns() {
        // Populate subject dropdown in add modal
        const subjectSelect = document.getElementById('subjectSelect');
        if (subjectSelect) {
            subjectSelect.innerHTML = '<option value="">Select subject</option>';
            
            this.availablePrerequisites.forEach(course => {
                const option = document.createElement('option');
                option.value = course.code;
                option.textContent = `${course.code} - ${course.title}`;
                subjectSelect.appendChild(option);
            });
        }
        
        // Populate prerequisite dropdown in add modal
        const prerequisiteSelect = document.getElementById('prerequisiteSelect');
        if (prerequisiteSelect) {
            prerequisiteSelect.innerHTML = '<option value="">Select prerequisite</option>';
            
            this.availablePrerequisites.forEach(prereq => {
                const option = document.createElement('option');
                option.value = prereq.code;
                option.textContent = `${prereq.code} - ${prereq.title}`;
                prerequisiteSelect.appendChild(option);
            });
        }
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updatePrerequisite(this.currentEditId, formData);
        } else {
            this.createPrerequisite(formData);
        }
    }

    handleAddFormSubmit() {
        const formData = this.getAddFormData();
        
        if (!this.validateAddForm(formData)) {
            return;
        }

        this.createPrerequisiteFromAdd(formData);
    }

    getFormData() {
        const programCode = document.getElementById('program').value;
        const program = this.availablePrograms.find(p => p.code === programCode);
        const prereqCode = document.getElementById('choosePrereq').value;
        const prereq = this.availablePrerequisites.find(p => p.code === prereqCode);
        
        return {
            program: programCode,
            programName: program ? program.name : '',
            semester: document.getElementById('semester').value,
            year: document.getElementById('year').value,
            units: parseInt(document.getElementById('units').value),
            subject: document.getElementById('subject').value.trim(),
            choosePrereq: prereqCode,
            prerequisiteName: prereq ? prereq.title : ''
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.program) errors.push('Program is required');
        if (!data.semester) errors.push('Semester is required');
        if (!data.year) errors.push('Year is required');
        if (!data.units || data.units <= 0) errors.push('Valid units is required');
        if (!data.subject) errors.push('Subject is required');
        if (!data.choosePrereq) errors.push('Prerequisite is required');

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    createPrerequisite(data) {
        const newPrerequisite = {
            id: this.getNextId(),
            code: this.extractCodeFromSubject(data.subject),
            subjectTitle: this.extractTitleFromSubject(data.subject),
            prerequisites: data.prerequisiteName,
            units: data.units,
            program: data.program,
            year: data.year,
            semester: data.semester
        };

        this.prerequisites.push(newPrerequisite);
        this.renderPrerequisites();
        this.hideEditModal();
        this.showMessage('Prerequisite configuration updated successfully!', 'success');
    }

    updatePrerequisite(id, data) {
        const index = this.prerequisites.findIndex(p => p.id === id);
        if (index !== -1) {
            this.prerequisites[index] = {
                id,
                code: this.extractCodeFromSubject(data.subject),
                subjectTitle: this.extractTitleFromSubject(data.subject),
                prerequisites: data.prerequisiteName,
                units: data.units,
                program: data.program,
                year: data.year,
                semester: data.semester
            };
            this.renderPrerequisites();
            this.hideEditModal();
            this.showMessage('Prerequisite configuration updated successfully!', 'success');
        }
    }

    extractCodeFromSubject(subject) {
        const match = subject.match(/^([A-Z]+\d+)/);
        return match ? match[1] : '';
    }

    extractTitleFromSubject(subject) {
        const parts = subject.split(' - ');
        return parts.length > 1 ? parts[1] : subject;
    }

    selectPrerequisites(id) {
        const prerequisite = this.prerequisites.find(p => p.id === id);
        if (prerequisite) {
            this.currentConfigureId = id;
            this.populateConfigureModal(prerequisite);
            this.showAddModal();
            document.querySelector('#addPrereqModal h2').textContent = `Select Prerequisites for ${prerequisite.code}`;
        }
    }

    populateConfigureModal(prerequisite) {
        // Set the subject dropdown to the selected course
        const subjectSelect = document.getElementById('subjectSelect');
        if (subjectSelect) {
            subjectSelect.value = prerequisite.code;
            subjectSelect.disabled = true; // Disable since we're configuring this specific course
        }
        
        // Clear the prerequisite selection
        const prerequisiteSelect = document.getElementById('prerequisiteSelect');
        if (prerequisiteSelect) {
            prerequisiteSelect.value = '';
        }
    }

    editPrerequisite(id) {
        const prerequisite = this.prerequisites.find(p => p.id === id);
        if (prerequisite) {
            this.currentEditId = id;
            this.populateForm(prerequisite);
            this.showEditModal();
            document.querySelector('#editPrereqModal h2').textContent = 'Edit Pre-requisites';
        }
    }

    populateForm(prerequisite) {
        document.getElementById('program').value = prerequisite.program;
        document.getElementById('semester').value = prerequisite.semester;
        document.getElementById('year').value = prerequisite.year;
        document.getElementById('units').value = prerequisite.units;
        document.getElementById('subject').value = `${prerequisite.code} - ${prerequisite.subjectTitle}`;
        
        // Find and select the prerequisite
        const prereqOption = Array.from(document.getElementById('choosePrereq').options)
            .find(option => option.textContent.includes(prerequisite.prerequisites));
        if (prereqOption) {
            document.getElementById('choosePrereq').value = prereqOption.value;
        }
    }

    confirmDelete(id) {
        const prerequisite = this.prerequisites.find(p => p.id === id);
        if (prerequisite) {
            this.pendingDeleteId = id;
            document.getElementById('confirmMessage').textContent = 
                `Are you sure you want to delete the prerequisite configuration for "${prerequisite.subjectTitle}"? This action cannot be undone.`;
            this.showConfirmModal();
        }
    }

    deletePrerequisite(id) {
        const index = this.prerequisites.findIndex(p => p.id === id);
        if (index !== -1) {
            this.prerequisites.splice(index, 1);
            this.renderPrerequisites();
            this.showMessage('Prerequisite configuration deleted successfully!', 'success');
        }
    }

    handleSearch(query) {
        const filteredPrerequisites = this.prerequisites.filter(prerequisite => 
            prerequisite.code.toLowerCase().includes(query.toLowerCase()) ||
            prerequisite.subjectTitle.toLowerCase().includes(query.toLowerCase()) ||
            prerequisite.prerequisites.toLowerCase().includes(query.toLowerCase()) ||
            prerequisite.program.toLowerCase().includes(query.toLowerCase())
        );
        this.renderPrerequisites(filteredPrerequisites);
    }

    handleReset() {
        document.getElementById('searchInput').value = '';
        this.renderPrerequisites();
    }

    renderPrerequisites(prerequisitesToRender = this.prerequisites) {
        const tbody = document.getElementById('prerequisitesTableBody');
        const emptyState = document.getElementById('emptyState');
        
        if (prerequisitesToRender.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = prerequisitesToRender.map(prerequisite => `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">${prerequisite.code}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${prerequisite.subjectTitle}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${prerequisite.prerequisites}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${prerequisite.units}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${prerequisite.program}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${this.getYearText(prerequisite.year)}</td>
                <td class="px-4 py-3 text-sm">
                    <div class="flex space-x-2">
                        <button class="text-green-600 hover:text-green-800 select-prereq-btn px-2 py-1 border border-green-600 rounded text-xs" data-id="${prerequisite.id}" title="Select Prerequisites">
                            Select Prerequisites
                        </button>
                        <button class="text-blue-600 hover:text-blue-800 edit-prereq-btn" data-id="${prerequisite.id}" title="Edit Prerequisites">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 delete-prereq-btn" data-id="${prerequisite.id}" title="Delete Prerequisites">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    getYearText(year) {
        const yearTexts = {
            '1': '1st Year',
            '2': '2nd Year',
            '3': '3rd Year',
            '4': '4th Year'
        };
        return yearTexts[year] || `${year} Year`;
    }

    showEditModal() {
        console.log('showEditModal called');
        const modal = document.getElementById('editPrereqModal');
        if (modal) {
            console.log('Modal found, showing...');
            modal.classList.remove('hidden');
            modal.classList.add('modal-visible', 'show');
            // Focus on first input
            setTimeout(() => {
                const firstInput = document.getElementById('program');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        } else {
            console.error('Modal not found!');
        }
    }

    hideEditModal() {
        const modal = document.getElementById('editPrereqModal');
        modal.classList.add('hidden');
        modal.classList.remove('modal-visible', 'show');
        this.resetForm();
    }

    resetForm() {
        document.getElementById('prereqForm').reset();
        this.currentEditId = null;
        document.querySelector('#editPrereqModal h2').textContent = 'Edit Pre-requisites';
        this.clearValidation();
    }

    clearValidation() {
        const inputs = document.querySelectorAll('#prereqForm input, #prereqForm select, #prereqForm textarea');
        inputs.forEach(input => {
            input.classList.remove('invalid', 'valid');
        });
    }

    showConfirmModal() {
        console.log('showConfirmModal called');
        const modal = document.getElementById('confirmModal');
        if (modal) {
            console.log('Confirm modal found, showing...');
            modal.classList.remove('hidden');
            modal.classList.add('modal-visible', 'show');
        } else {
            console.error('Confirm modal not found!');
        }
    }

    hideConfirmModal() {
        console.log('hideConfirmModal called');
        const modal = document.getElementById('confirmModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('modal-visible', 'show');
        }
    }

    executeConfirmAction() {
        if (this.pendingDeleteId) {
            this.deletePrerequisite(this.pendingDeleteId);
            this.pendingDeleteId = null;
        }
        this.hideConfirmModal();
    }

    showMessage(text, type = 'info') {
        const container = document.getElementById('messageContainer');
        const messageId = 'msg-' + Date.now();
        
        const messageDiv = document.createElement('div');
        messageDiv.id = messageId;
        messageDiv.className = `message message-${type}`;
        messageDiv.innerHTML = `
            <div class="flex items-center justify-between">
                <span><i class="fas fa-${this.getMessageIcon(type)} mr-2"></i>${text}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-current opacity-70 hover:opacity-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        container.appendChild(messageDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            const element = document.getElementById(messageId);
            if (element) {
                element.remove();
            }
        }, 5000);
    }

    getMessageIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    getNextId() {
        return Math.max(...this.prerequisites.map(p => p.id), 0) + 1;
    }

    // Add Modal Methods
    showAddModal() {
        console.log('showAddModal called');
        const modal = document.getElementById('addPrereqModal');
        if (modal) {
            console.log('Add modal found, showing...');
            modal.classList.remove('hidden');
            modal.classList.add('modal-visible', 'show');
            // Focus on first input
            setTimeout(() => {
                const firstInput = document.getElementById('subjectSelect');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        } else {
            console.error('Add modal not found!');
        }
    }

    hideAddModal() {
        const modal = document.getElementById('addPrereqModal');
        modal.classList.add('hidden');
        modal.classList.remove('modal-visible', 'show');
        this.resetAddForm();
        
        // Reset modal title and enable subject dropdown
        document.querySelector('#addPrereqModal h2').textContent = 'Add Pre-requisites';
        const subjectSelect = document.getElementById('subjectSelect');
        if (subjectSelect) {
            subjectSelect.disabled = false;
        }
        this.currentConfigureId = null;
    }

    resetAddForm() {
        document.getElementById('addPrereqForm').reset();
        this.clearAddValidation();
    }

    clearAddValidation() {
        const inputs = document.querySelectorAll('#addPrereqForm input, #addPrereqForm select, #addPrereqForm textarea');
        inputs.forEach(input => {
            input.classList.remove('invalid', 'valid');
        });
    }

    getAddFormData() {
        const subjectCode = document.getElementById('subjectSelect').value;
        const prereqCode = document.getElementById('prerequisiteSelect').value;
        const prereq = this.availablePrerequisites.find(p => p.code === prereqCode);
        
        return {
            subject: subjectCode,
            choosePrereq: prereqCode,
            prerequisiteName: prereq ? prereq.title : ''
        };
    }

    validateAddForm(data) {
        const errors = [];

        if (!data.subject) errors.push('Subject is required');
        if (!data.choosePrereq) errors.push('Prerequisite is required');

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createPrerequisiteFromAdd(data) {
        try {
            // Find the course and prerequisite from available data
            const course = this.availablePrerequisites.find(c => c.code === data.subject);
            const prerequisite = this.availablePrerequisites.find(p => p.code === data.choosePrereq);
            
            console.log('Selected course:', course);
            console.log('Selected prerequisite:', prerequisite);
            console.log('Form data:', data);
            
            if (!course || !prerequisite) {
                this.showMessage('Invalid course or prerequisite selection. Please make sure both course and prerequisite are selected.', 'error');
                return;
            }

            if (!course.id || !prerequisite.id) {
                this.showMessage('Course or prerequisite ID is missing. Please refresh the page and try again.', 'error');
                return;
            }

            // Get program ID from the course data (assuming the first program for now)
            const programId = this.availablePrograms.length > 0 ? this.availablePrograms[0].id || 1 : 1;

            // Prepare data for API call
            const apiData = {
                course_id: parseInt(course.id),
                prerequisite_course_id: parseInt(prerequisite.id),
                program_id: parseInt(programId),
                is_strict: true
            };
            
            console.log('API Data being sent:', apiData);

            const response = await fetch(`${this.apiBaseUrl}?action=create_prerequisite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(apiData)
            });

            const result = await response.json();
            console.log('API Response:', result);
            
            if (result.success) {
                this.showMessage('Prerequisite configuration added successfully!', 'success');
                this.hideAddModal();
                this.loadPrerequisites(); // Reload data from server
            } else {
                this.showMessage('Failed to add prerequisite: ' + (result.message || 'Unknown error'), 'error');
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error creating prerequisite:', error);
            this.showMessage('Error creating prerequisite. Please try again.', 'error');
        }
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new PrerequisiteConfiguration();
});

// Export for potential use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PrerequisiteConfiguration;
}
