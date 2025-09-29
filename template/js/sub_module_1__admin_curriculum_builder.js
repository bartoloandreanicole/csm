// Curriculum Builder JavaScript
class CurriculumBuilder {
    constructor() {
        this.programs = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_1__admin_curriculum_builder_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadPrograms();
        this.setCurrentYear();
    }

    bindEvents() {
        // Form submission
        document.getElementById('programForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });

        // Create program button
        document.getElementById('createProgramBtn').addEventListener('click', () => {
            this.showCreateForm();
        });

        // Close modal button
        document.getElementById('closeModalBtn').addEventListener('click', () => {
            this.hideCreateModal();
        });

        // Cancel button
        document.getElementById('cancelBtn').addEventListener('click', () => {
            this.hideCreateModal();
        });

        // Modal events
        document.getElementById('confirmCancel').addEventListener('click', () => {
            this.hideConfirmModal();
        });

        document.getElementById('confirmAction').addEventListener('click', () => {
            this.executeConfirmAction();
        });

        // Edit and delete buttons (event delegation)
        document.getElementById('programsList').addEventListener('click', (e) => {
            if (e.target.closest('.edit-btn')) {
                const id = parseInt(e.target.closest('.edit-btn').dataset.id);
                this.editProgram(id);
            } else if (e.target.closest('.delete-btn')) {
                const id = parseInt(e.target.closest('.delete-btn').dataset.id);
                this.confirmDelete(id);
            }
        });

        // Close modal when clicking outside
        document.getElementById('createProgramModal').addEventListener('click', (e) => {
            if (e.target.id === 'createProgramModal') {
                this.hideCreateModal();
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
                const createModal = document.getElementById('createProgramModal');
                const confirmModal = document.getElementById('confirmModal');
                
                if (!createModal.classList.contains('hidden')) {
                    this.hideCreateModal();
                } else if (!confirmModal.classList.contains('hidden')) {
                    this.hideConfirmModal();
                }
            }
        });
    }

    setCurrentYear() {
        const currentYear = new Date().getFullYear();
        document.getElementById('effectiveYear').value = currentYear;
    }

    async loadPrograms() {
        try {
            // Show loading state
            const container = document.getElementById('programsList');
            container.innerHTML = `
                <div class="px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-spinner fa-spin text-3xl mb-2"></i>
                    <p>Loading programs...</p>
                </div>
            `;

            console.log('Fetching programs from:', `${this.apiBaseUrl}?action=list`);
            const response = await fetch(`${this.apiBaseUrl}?action=list`);
            console.log('Response status:', response.status);
            
            const result = await response.json();
            console.log('API Response:', result);
            
            if (result.success) {
                this.programs = result.data.map(program => ({
                    id: program.id,
                    code: program.program_code || '',
                    title: program.program_title || '',
                    degreeType: (program.degree_type || '').toLowerCase(),
                    totalUnits: program.total_units || 0,
                    effectiveYear: program.effective_year || new Date().getFullYear(),
                    status: (program.status || 'draft').toLowerCase(),
                    description: program.description || ''
                }));
                console.log('Mapped programs:', this.programs);
                this.renderPrograms();
            } else {
                console.error('API Error:', result.message);
                this.showMessage('Failed to load programs: ' + result.message, 'error');
                this.renderPrograms(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading programs:', error);
            this.showMessage('Error loading programs. Please try again.', 'error');
            this.renderPrograms(); // Show empty state
        }
    }

    formatDegreeTypeForAPI(degreeType) {
        const mapping = {
            'bachelor': 'Bachelor',
            'master': 'Master',
            'doctorate': 'Doctorate'
        };
        return mapping[degreeType] || 'Bachelor';
    }

    formatStatusForAPI(status) {
        const mapping = {
            'active': 'Active',
            'inactive': 'Inactive',
            'draft': 'Draft'
        };
        return mapping[status] || 'Draft';
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updateProgram(this.currentEditId, formData);
        } else {
            this.createProgram(formData);
        }
    }

    getFormData() {
        return {
            code: document.getElementById('programCode').value.trim(),
            title: document.getElementById('programTitle').value.trim(),
            degreeType: document.getElementById('degreeType').value,
            totalUnits: parseInt(document.getElementById('totalUnits').value),
            effectiveYear: parseInt(document.getElementById('effectiveYear').value),
            status: document.getElementById('status').value,
            description: document.getElementById('description').value.trim()
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.code) errors.push('Program code is required');
        if (!data.title) errors.push('Program title is required');
        if (!data.degreeType) errors.push('Degree type is required');
        if (!data.totalUnits || data.totalUnits <= 0) errors.push('Valid total units is required');
        if (!data.effectiveYear || data.effectiveYear < 2020 || data.effectiveYear > 2030) {
            errors.push('Effective year must be between 2020 and 2030');
        }

        // Check for duplicate program codes (excluding current edit)
        const existingProgram = this.programs.find(p => 
            p.code.toLowerCase() === data.code.toLowerCase() && 
            p.id !== this.currentEditId
        );
        if (existingProgram) {
            errors.push('Program code already exists');
        }

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createProgram(data) {
        try {
            const apiData = {
                program_code: data.code,
                program_title: data.title,
                degree_type: this.formatDegreeTypeForAPI(data.degreeType),
                total_units: data.totalUnits,
                effective_year: data.effectiveYear,
                status: this.formatStatusForAPI(data.status),
                description: data.description
            };

            console.log('Creating program with data:', apiData);

            const response = await fetch(`${this.apiBaseUrl}?action=create`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(apiData)
            });

            console.log('Create response status:', response.status);
            const responseText = await response.text();
            console.log('Raw response:', responseText);
            
            let result;
            try {
                result = JSON.parse(responseText);
                console.log('Parsed response:', result);
            } catch (parseError) {
                console.error('Failed to parse JSON response:', parseError);
                this.showMessage('Server returned invalid response: ' + responseText, 'error');
                return;
            }
            
            if (result.success) {
                this.showMessage('Program created successfully!', 'success');
                this.resetForm();
                this.hideCreateModal();
                this.loadPrograms(); // Reload programs from server
            } else {
                this.showMessage('Failed to create program: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error creating program:', error);
            this.showMessage('Error creating program. Please try again.', 'error');
        }
    }

    async updateProgram(id, data) {
        try {
            const apiData = {
                id: id,
                program_code: data.code,
                program_title: data.title,
                degree_type: this.formatDegreeTypeForAPI(data.degreeType),
                total_units: data.totalUnits,
                effective_year: data.effectiveYear,
                status: this.formatStatusForAPI(data.status),
                description: data.description
            };

            const response = await fetch(`${this.apiBaseUrl}?action=update`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(apiData)
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Program updated successfully!', 'success');
                this.resetForm();
                this.hideCreateModal();
                this.loadPrograms(); // Reload programs from server
            } else {
                this.showMessage('Failed to update program: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error updating program:', error);
            this.showMessage('Error updating program. Please try again.', 'error');
        }
    }

    editProgram(id) {
        const program = this.programs.find(p => p.id === id);
        if (program) {
            this.currentEditId = id;
            this.populateForm(program);
            this.showCreateModal();
            document.querySelector('#createProgramModal h2').textContent = 'Edit Program';
        }
    }

    populateForm(program) {
        document.getElementById('programCode').value = program.code;
        document.getElementById('programTitle').value = program.title;
        document.getElementById('degreeType').value = program.degreeType;
        document.getElementById('totalUnits').value = program.totalUnits;
        document.getElementById('effectiveYear').value = program.effectiveYear;
        document.getElementById('status').value = program.status;
        document.getElementById('description').value = program.description || '';
    }

    confirmDelete(id) {
        const program = this.programs.find(p => p.id === id);
        if (program) {
            this.pendingDeleteId = id;
            document.getElementById('confirmMessage').textContent = 
                `Are you sure you want to delete "${program.title}"? This action cannot be undone.`;
            this.showConfirmModal();
        }
    }

    async deleteProgram(id) {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=delete&id=${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Program deleted successfully!', 'success');
                this.loadPrograms(); // Reload programs from server
            } else {
                this.showMessage('Failed to delete program: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error deleting program:', error);
            this.showMessage('Error deleting program. Please try again.', 'error');
        }
    }

    handleSearch(query) {
        const filteredPrograms = this.programs.filter(program => 
            program.title.toLowerCase().includes(query.toLowerCase()) ||
            program.code.toLowerCase().includes(query.toLowerCase()) ||
            program.degreeType.toLowerCase().includes(query.toLowerCase())
        );
        this.renderPrograms(filteredPrograms);
    }

    renderPrograms(programsToRender = this.programs) {
        const container = document.getElementById('programsList');
        
        if (programsToRender.length === 0) {
            container.innerHTML = `
                <div class="px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <p>No programs found</p>
                </div>
            `;
            return;
        }

        container.innerHTML = programsToRender.map(program => `
            <div class="program-row px-4 py-3 hover:bg-gray-100 transition-colors duration-150">
                <div class="grid grid-cols-6 gap-4 items-center text-sm">
                    <div class="font-medium text-gray-900">${program.title}</div>
                    <div class="text-gray-600">${this.formatDegreeType(program.degreeType)}</div>
                    <div class="text-gray-600">${this.calculateYears(program.totalUnits)} years</div>
                    <div class="text-gray-600">${program.totalUnits}</div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${this.getStatusClass(program.status)}">
                            ${this.formatStatus(program.status)}
                        </span>
                    </div>
                    <div class="flex space-x-2">
                        <button class="text-indigo-600 hover:text-indigo-800 edit-btn" data-id="${program.id}" title="Edit Program">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 delete-btn" data-id="${program.id}" title="Delete Program">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    formatDegreeType(type) {
        const types = {
            bachelor: "Bachelor's",
            master: "Master's",
            doctorate: "Doctorate",
            certificate: "Certificate",
            diploma: "Diploma"
        };
        return types[type] || type;
    }

    calculateYears(units) {
        // Assuming 30-32 units per year on average
        return Math.ceil(units / 31);
    }

    getStatusClass(status) {
        const classes = {
            active: 'bg-green-100 text-green-800',
            inactive: 'bg-red-100 text-red-800',
            draft: 'bg-yellow-100 text-yellow-800'
        };
        return classes[status] || 'bg-gray-100 text-gray-800';
    }

    formatStatus(status) {
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    showCreateForm() {
        this.showCreateModal();
    }

    showCreateModal() {
        const modal = document.getElementById('createProgramModal');
        modal.classList.remove('hidden');
        modal.classList.add('show');
        // Focus on first input
        setTimeout(() => {
            document.getElementById('programCode').focus();
        }, 100);
    }

    hideCreateModal() {
        const modal = document.getElementById('createProgramModal');
        modal.classList.add('hidden');
        modal.classList.remove('show');
        this.resetForm();
    }

    resetForm() {
        document.getElementById('programForm').reset();
        this.currentEditId = null;
        this.setCurrentYear();
        document.querySelector('#createProgramModal h2').textContent = 'Create Program';
        this.clearValidation();
    }

    clearValidation() {
        const inputs = document.querySelectorAll('#programForm input, #programForm select, #programForm textarea');
        inputs.forEach(input => {
            input.classList.remove('invalid', 'valid');
        });
    }

    showConfirmModal() {
        const modal = document.getElementById('confirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('show');
    }

    hideConfirmModal() {
        const modal = document.getElementById('confirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('show');
    }

    executeConfirmAction() {
        if (this.pendingDeleteId) {
            this.deleteProgram(this.pendingDeleteId);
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
        return Math.max(...this.programs.map(p => p.id), 0) + 1;
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new CurriculumBuilder();
});

// Export for potential use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CurriculumBuilder;
}