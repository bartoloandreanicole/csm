// Subject Mapping JavaScript
class SubjectMapping {
    constructor() {
        this.subjectMappings = [];
        this.availableSubjects = [];
        this.availablePrograms = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_2_subject_mapping_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadMappings();
        this.loadPrograms();
        // Don't load subjects initially - wait for program selection
    }

    async loadMappings() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=list`);
            const result = await response.json();
            
            if (result.success) {
                this.subjectMappings = result.data.map(mapping => ({
                    id: mapping.id,
                    programCode: mapping.program_code,
                    programName: mapping.program_title,
                    subjectCode: mapping.course_code,
                    subjectTitle: mapping.course_title,
                    units: mapping.units,
                    yearLevel: mapping.year_level,
                    semester: mapping.semester
                }));
                this.renderSubjectMappings();
            } else {
                this.showMessage('Failed to load mappings: ' + result.message, 'error');
                this.renderSubjectMappings(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading mappings:', error);
            this.showMessage('Error loading mappings. Please try again.', 'error');
            this.renderSubjectMappings(); // Show empty state
        }
    }

    async loadPrograms() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=programs`);
            const result = await response.json();
            
            if (result.success) {
                this.availablePrograms = result.data.map(program => ({
                    id: program.id,
                    code: program.program_code,
                    name: program.program_title
                }));
                this.populatePrograms();
            } else {
                console.error('Failed to load programs:', result.message);
            }
        } catch (error) {
            console.error('Error loading programs:', error);
        }
    }

    async loadSubjects(programId = null) {
        if (!programId) {
            // Clear subjects if no program selected
            this.availableSubjects = [];
            this.populateSubjects();
            return;
        }

        try {
            const response = await fetch(`${this.apiBaseUrl}?action=courses&program_id=${programId}`);
            const result = await response.json();
            
            if (result.success) {
                this.availableSubjects = result.data.map(course => ({
                    id: course.id,
                    code: course.course_code,
                    title: course.course_title,
                    units: course.units
                }));
                this.populateSubjects();
            } else {
                console.error('Failed to load subjects:', result.message);
                this.availableSubjects = [];
                this.populateSubjects();
            }
        } catch (error) {
            console.error('Error loading subjects:', error);
            this.availableSubjects = [];
            this.populateSubjects();
        }
    }

    bindEvents() {
        // Form submission
        document.getElementById('subjectForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });

        // Add subject button
        const addBtn = document.getElementById('addSubjectBtn');
        if (addBtn) {
            addBtn.addEventListener('click', () => {
                console.log('Add subject button clicked');
                this.showAddModal();
            });
        } else {
            console.error('Add subject button not found!');
        }

        // Close modal button
        document.getElementById('closeModalBtn').addEventListener('click', () => {
            this.hideAddModal();
        });

        // Cancel button
        document.getElementById('cancelBtn').addEventListener('click', () => {
            this.hideAddModal();
        });

        // Subject selection change
        document.getElementById('selectSubject').addEventListener('change', (e) => {
            this.handleSubjectSelection(e.target.value);
        });

        // Program selection change
        document.getElementById('programSelect').addEventListener('change', (e) => {
            this.handleProgramSelection(e.target.value);
        });

        // Modal events
        document.getElementById('confirmCancel').addEventListener('click', () => {
            this.hideConfirmModal();
        });

        document.getElementById('confirmAction').addEventListener('click', () => {
            this.executeConfirmAction();
        });

        // Edit and delete buttons (event delegation)
        document.getElementById('subjectMappingTableBody').addEventListener('click', (e) => {
            if (e.target.closest('.edit-mapping-btn')) {
                const id = parseInt(e.target.closest('.edit-mapping-btn').dataset.id);
                this.editMapping(id);
            } else if (e.target.closest('.delete-mapping-btn')) {
                const id = parseInt(e.target.closest('.delete-mapping-btn').dataset.id);
                this.confirmDelete(id);
            }
        });

        // Close modal when clicking outside
        document.getElementById('addSubjectModal').addEventListener('click', (e) => {
            if (e.target.id === 'addSubjectModal') {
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
                const addModal = document.getElementById('addSubjectModal');
                const confirmModal = document.getElementById('confirmModal');
                
                if (!addModal.classList.contains('hidden')) {
                    this.hideAddModal();
                } else if (!confirmModal.classList.contains('hidden')) {
                    this.hideConfirmModal();
                }
            }
        });
    }

    populatePrograms() {
        const programSelect = document.getElementById('programSelect');
        programSelect.innerHTML = '<option value="">Select program</option>';
        
        this.availablePrograms.forEach(program => {
            const option = document.createElement('option');
            option.value = program.code;
            option.textContent = `${program.code} - ${program.name}`;
            programSelect.appendChild(option);
        });
    }

    populateSubjects() {
        const subjectSelect = document.getElementById('selectSubject');
        subjectSelect.innerHTML = '<option value="">Choose subject</option>';
        
        this.availableSubjects.forEach(subject => {
            const option = document.createElement('option');
            option.value = subject.code;
            option.textContent = `${subject.code} - ${subject.title}`;
            subjectSelect.appendChild(option);
        });
    }

    handleProgramSelection(programCode) {
        console.log('Program selected:', programCode);
        
        if (programCode) {
            const program = this.availablePrograms.find(p => p.code === programCode);
            if (program) {
                this.loadSubjects(program.id);
            }
        } else {
            // Clear subjects when no program is selected
            this.loadSubjects(null);
        }
    }

    handleSubjectSelection(subjectCode) {
        const subject = this.availableSubjects.find(s => s.code === subjectCode);
        
        if (subject) {
            document.getElementById('selectCode').value = subject.code;
            document.getElementById('selectTitle').value = subject.title;
            document.getElementById('units').value = subject.units;
        } else {
            document.getElementById('selectCode').value = '';
            document.getElementById('selectTitle').value = '';
            document.getElementById('units').value = '';
        }
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updateMapping(this.currentEditId, formData);
        } else {
            this.createMapping(formData);
        }
    }

    getFormData() {
        const programCode = document.getElementById('programSelect').value;
        const program = this.availablePrograms.find(p => p.code === programCode);
        const subjectCode = document.getElementById('selectCode').value.trim();
        const subject = this.availableSubjects.find(s => s.code === subjectCode);
        
        return {
            programId: program ? program.id : null,
            programCode: programCode,
            programName: program ? program.name : '',
            courseId: subject ? subject.id : null,
            subjectCode: subjectCode,
            subjectTitle: document.getElementById('selectTitle').value.trim(),
            units: parseInt(document.getElementById('units').value),
            yearLevel: document.getElementById('yearLevel').value,
            semester: document.getElementById('semester').value
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.programCode) errors.push('Program is required');
        if (!data.subjectCode) errors.push('Subject is required');
        if (!data.subjectTitle) errors.push('Subject title is required');
        if (!data.units || data.units <= 0) errors.push('Valid units is required');
        if (!data.yearLevel) errors.push('Year level is required');
        if (!data.semester) errors.push('Semester is required');

        // Check for duplicate mappings (excluding current edit)
        const existingMapping = this.subjectMappings.find(m => 
            m.programCode === data.programCode && 
            m.subjectCode === data.subjectCode && 
            m.id !== this.currentEditId
        );
        if (existingMapping) {
            errors.push('This subject is already mapped to this program');
        }

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createMapping(data) {
        try {
            // Convert year level and semester to the format expected by backend
            const yearLevelMap = {
                '1': '1st Year',
                '2': '2nd Year', 
                '3': '3rd Year',
                '4': '4th Year'
            };
            
            const semesterMap = {
                '1': '1st Semester',
                '2': '2nd Semester',
                'summer': 'Summer'
            };

            const apiData = {
                course_id: data.courseId,
                program_id: data.programId,
                year_level: yearLevelMap[data.yearLevel] || data.yearLevel,
                semester: semesterMap[data.semester] || data.semester,
                is_required: true,
                order_sequence: 0
            };

            const response = await fetch(`${this.apiBaseUrl}?action=create`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(apiData)
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Subject mapping created successfully!', 'success');
                this.hideAddModal();
                this.loadMappings(); // Reload mappings from server
            } else {
                this.showMessage('Failed to create mapping: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error creating mapping:', error);
            this.showMessage('Error creating mapping. Please try again.', 'error');
        }
    }

    async updateMapping(id, data) {
        try {
            // Convert year level and semester to the format expected by backend
            const yearLevelMap = {
                '1': '1st Year',
                '2': '2nd Year', 
                '3': '3rd Year',
                '4': '4th Year'
            };
            
            const semesterMap = {
                '1': '1st Semester',
                '2': '2nd Semester',
                'summer': 'Summer'
            };

            const apiData = {
                id: id,
                year_level: yearLevelMap[data.yearLevel] || data.yearLevel,
                semester: semesterMap[data.semester] || data.semester,
                is_required: true,
                order_sequence: 0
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
                this.showMessage('Subject mapping updated successfully!', 'success');
                this.hideAddModal();
                this.loadMappings(); // Reload mappings from server
            } else {
                this.showMessage('Failed to update mapping: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error updating mapping:', error);
            this.showMessage('Error updating mapping. Please try again.', 'error');
        }
    }

    editMapping(id) {
        const mapping = this.subjectMappings.find(m => m.id === id);
        if (mapping) {
            this.currentEditId = id;
            this.populateForm(mapping);
            this.showAddModal();
            document.querySelector('#addSubjectModal h2').textContent = 'Edit Subject Mapping';
        }
    }

    populateForm(mapping) {
        document.getElementById('programSelect').value = mapping.programCode;
        document.getElementById('selectSubject').value = mapping.subjectCode;
        document.getElementById('selectCode').value = mapping.subjectCode;
        document.getElementById('selectTitle').value = mapping.subjectTitle;
        document.getElementById('units').value = mapping.units;
        document.getElementById('yearLevel').value = mapping.yearLevel || '';
        document.getElementById('semester').value = mapping.semester || '';
    }

    confirmDelete(id) {
        const mapping = this.subjectMappings.find(m => m.id === id);
        if (mapping) {
            this.pendingDeleteId = id;
            document.getElementById('confirmMessage').textContent = 
                `Are you sure you want to delete the mapping for "${mapping.subjectTitle}" in ${mapping.programName}? This action cannot be undone.`;
            this.showConfirmModal();
        }
    }

    async deleteMapping(id) {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=delete&id=${id}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Subject mapping deleted successfully!', 'success');
                this.loadMappings(); // Reload mappings from server
            } else {
                this.showMessage('Failed to delete mapping: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error deleting mapping:', error);
            this.showMessage('Error deleting mapping. Please try again.', 'error');
        }
    }

    handleSearch(query) {
        const filteredMappings = this.subjectMappings.filter(mapping => 
            mapping.programCode.toLowerCase().includes(query.toLowerCase()) ||
            mapping.programName.toLowerCase().includes(query.toLowerCase()) ||
            mapping.subjectCode.toLowerCase().includes(query.toLowerCase()) ||
            mapping.subjectTitle.toLowerCase().includes(query.toLowerCase())
        );
        this.renderSubjectMappings(filteredMappings);
    }

    renderSubjectMappings(mappingsToRender = this.subjectMappings) {
        const tbody = document.getElementById('subjectMappingTableBody');
        const emptyState = document.getElementById('emptyState');
        
        if (mappingsToRender.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = mappingsToRender.map(mapping => `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">${mapping.programCode}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${mapping.programName}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${mapping.subjectCode}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${mapping.subjectTitle}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${mapping.units}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${mapping.yearLevel}${this.getYearSuffix(mapping.yearLevel)} Year</td>
                <td class="px-4 py-3 text-sm text-gray-700">${this.getSemesterText(mapping.semester)}</td>
                <td class="px-4 py-3 text-sm">
                    <div class="flex space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 edit-mapping-btn" data-id="${mapping.id}" title="Edit Mapping">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 delete-mapping-btn" data-id="${mapping.id}" title="Delete Mapping">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    showAddModal() {
        console.log('showAddModal called');
        const modal = document.getElementById('addSubjectModal');
        if (modal) {
            console.log('Modal found, showing...');
            modal.classList.remove('hidden');
            modal.classList.add('modal-visible', 'show');
            // Focus on first input
            setTimeout(() => {
                const firstInput = document.getElementById('programSelect');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        } else {
            console.error('Modal not found!');
        }
    }

    hideAddModal() {
        const modal = document.getElementById('addSubjectModal');
        modal.classList.add('hidden');
        modal.classList.remove('modal-visible', 'show');
        this.resetForm();
    }

    resetForm() {
        document.getElementById('subjectForm').reset();
        this.currentEditId = null;
        document.querySelector('#addSubjectModal h2').textContent = 'Add Subject';
        this.clearValidation();
        
        // Clear readonly fields
        document.getElementById('selectCode').value = '';
        document.getElementById('selectTitle').value = '';
        document.getElementById('units').value = '';
    }

    clearValidation() {
        const inputs = document.querySelectorAll('#subjectForm input, #subjectForm select, #subjectForm textarea');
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
            this.deleteMapping(this.pendingDeleteId);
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
        return Math.max(...this.subjectMappings.map(m => m.id), 0) + 1;
    }

    getYearSuffix(year) {
        const suffixes = { '1': 'st', '2': 'nd', '3': 'rd', '4': 'th' };
        return suffixes[year] || 'th';
    }

    getSemesterText(semester) {
        const semesterTexts = {
            '1': '1st Semester',
            '2': '2nd Semester',
            'summer': 'Summer'
        };
        return semesterTexts[semester] || semester;
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new SubjectMapping();
});

// Export for potential use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = SubjectMapping;
}