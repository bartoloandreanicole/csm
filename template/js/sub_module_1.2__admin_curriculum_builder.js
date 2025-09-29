// Course Management JavaScript
class CourseManager {
    constructor() {
        this.courses = [];
        this.programs = [];
        this.currentEditId = null;
        this.apiBaseUrl = 'php/sub_module_1.2__admin_curriculum_builder_backend.php';
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadCourses();
        this.loadPrograms();
        this.loadStatistics();
        
        // Test if modal exists
        const modal = document.getElementById('createCourseModal');
        console.log('Modal element found:', modal ? 'Yes' : 'No');
        
        // Test if button exists
        const btn = document.getElementById('createCourseBtn');
        console.log('Create button found:', btn ? 'Yes' : 'No');
    }

    async loadCourses() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=list`);
            const result = await response.json();
            
            if (result.success) {
                this.courses = result.data.map(course => ({
                    id: course.id,
                    courseCode: course.course_code,
                    courseTitle: course.course_title,
                    units: course.units,
                    courseType: course.course_type,
                    prerequisites: course.prerequisites || '',
                    programTitle: course.program_title || '',
                    semester: course.semester || '',
                    yearLevel: course.year_level || '',
                    status: course.status.toLowerCase(),
                    description: course.course_description || ''
                }));
                this.renderCourses();
            } else {
                this.showMessage('Failed to load courses: ' + result.message, 'error');
                this.renderCourses(); // Show empty state
            }
        } catch (error) {
            console.error('Error loading courses:', error);
            this.showMessage('Error loading courses. Please try again.', 'error');
            this.renderCourses(); // Show empty state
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

    populateProgramDropdown() {
        const programSelect = document.getElementById('programId');
        if (programSelect) {
            programSelect.innerHTML = '<option value="">Select Program</option>';
            this.programs.forEach(program => {
                const option = document.createElement('option');
                option.value = program.id;
                option.textContent = `${program.program_code} - ${program.program_title}`;
                programSelect.appendChild(option);
            });
        }
    }

    bindEvents() {
        // Form submission
        document.getElementById('courseForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });

        // Create course button
        const createBtn = document.getElementById('createCourseBtn');
        if (createBtn) {
            createBtn.addEventListener('click', () => {
                console.log('Create course button clicked'); // Debug log
                this.showCreateModal();
            });
        } else {
            console.error('Create course button not found!');
        }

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
        document.getElementById('coursesTableBody').addEventListener('click', (e) => {
            if (e.target.closest('.edit-course-btn')) {
                const id = parseInt(e.target.closest('.edit-course-btn').dataset.id);
                this.editCourse(id);
            } else if (e.target.closest('.delete-course-btn')) {
                const id = parseInt(e.target.closest('.delete-course-btn').dataset.id);
                this.confirmDelete(id);
            }
        });

        // Close modal when clicking outside
        document.getElementById('createCourseModal').addEventListener('click', (e) => {
            if (e.target.id === 'createCourseModal') {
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
                const createModal = document.getElementById('createCourseModal');
                const confirmModal = document.getElementById('confirmModal');
                
                if (!createModal.classList.contains('hidden')) {
                    this.hideCreateModal();
                } else if (!confirmModal.classList.contains('hidden')) {
                    this.hideConfirmModal();
                }
            }
        });
    }

    handleFormSubmit() {
        const formData = this.getFormData();
        
        if (!this.validateForm(formData)) {
            return;
        }

        if (this.currentEditId) {
            this.updateCourse(this.currentEditId, formData);
        } else {
            this.createCourse(formData);
        }
    }

    getFormData() {
        return {
            programId: document.getElementById('programId').value,
            courseCode: document.getElementById('courseCode').value.trim(),
            courseTitle: document.getElementById('courseTitle').value.trim(),
            units: parseInt(document.getElementById('units').value),
            courseType: document.getElementById('courseType').value,
            status: document.getElementById('status').value,
            description: document.getElementById('description').value.trim()
        };
    }

    validateForm(data) {
        const errors = [];

        if (!data.programId) errors.push('Program is required');
        if (!data.courseCode) errors.push('Course code is required');
        if (!data.courseTitle) errors.push('Course title is required');
        if (!data.units || data.units <= 0 || data.units > 6) errors.push('Units must be between 1 and 6');
        if (!data.courseType) errors.push('Course type is required');

        // Check for duplicate course codes (excluding current edit)
        const existingCourse = this.courses.find(c => 
            c.courseCode.toLowerCase() === data.courseCode.toLowerCase() && 
            c.id !== this.currentEditId
        );
        if (existingCourse) {
            errors.push('Course code already exists');
        }

        if (errors.length > 0) {
            this.showMessage(errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    async createCourse(data) {
        try {
            const apiData = {
                course_code: data.courseCode,
                course_title: data.courseTitle,
                course_description: data.description || '',
                units: parseInt(data.units),
                program_id: parseInt(data.programId),
                course_type: data.courseType,
                status: data.status || 'Active'
            };

            console.log('Creating course with data:', apiData);

            const response = await fetch(`${this.apiBaseUrl}?action=create`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(apiData)
            });

            const result = await response.json();
            console.log('Create course response:', result);
            
            if (result.success) {
                this.showMessage('Course created successfully!', 'success');
                this.hideCreateModal();
                this.loadCourses(); // Reload courses from server
                this.loadStatistics();
            } else {
                this.showMessage('Failed to create course: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error creating course:', error);
            this.showMessage('Error creating course. Please try again.', 'error');
        }
    }

    async updateCourse(id, data) {
        try {
            const apiData = {
                id: id,
                course_code: data.courseCode,
                course_title: data.courseTitle,
                course_description: data.description || '',
                units: parseInt(data.units),
                program_id: parseInt(data.programId),
                course_type: data.courseType,
                status: data.status || 'Active'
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
                this.showMessage('Course updated successfully!', 'success');
                this.hideCreateModal();
                this.loadCourses(); // Reload courses from server
                this.loadStatistics();
            } else {
                this.showMessage('Failed to update course: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error updating course:', error);
            this.showMessage('Error updating course. Please try again.', 'error');
        }
    }

    editCourse(id) {
        const course = this.courses.find(c => c.id === id);
        if (course) {
            this.currentEditId = id;
            this.populateForm(course);
            this.showCreateModal();
            document.querySelector('#createCourseModal h2').textContent = 'Edit Course';
        }
    }

    populateForm(course) {
        document.getElementById('courseCode').value = course.courseCode;
        document.getElementById('courseTitle').value = course.courseTitle;
        document.getElementById('units').value = course.units;
        document.getElementById('courseType').value = course.courseType;
        document.getElementById('status').value = course.status;
        document.getElementById('description').value = course.description || '';
    }

    confirmDelete(id) {
        const course = this.courses.find(c => c.id === id);
        if (course) {
            this.pendingDeleteId = id;
            document.getElementById('confirmMessage').textContent = 
                `Are you sure you want to delete "${course.courseTitle}"? This action cannot be undone.`;
            this.showConfirmModal();
        }
    }

    async deleteCourse(id) {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=delete&id=${id}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Course deleted successfully!', 'success');
                this.loadCourses(); // Reload courses from server
                this.loadStatistics();
            } else {
                this.showMessage('Failed to delete course: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error deleting course:', error);
            this.showMessage('Error deleting course. Please try again.', 'error');
        }
    }

    handleSearch(query) {
        const filteredCourses = this.courses.filter(course => 
            course.courseTitle.toLowerCase().includes(query.toLowerCase()) ||
            course.courseCode.toLowerCase().includes(query.toLowerCase()) ||
            course.courseType.toLowerCase().includes(query.toLowerCase()) ||
            course.programTitle.toLowerCase().includes(query.toLowerCase())
        );
        this.renderCourses(filteredCourses);
    }

    renderCourses(coursesToRender = this.courses) {
        const tbody = document.getElementById('coursesTableBody');
        const emptyState = document.getElementById('emptyState');
        
        if (coursesToRender.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = coursesToRender.map(course => `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">${course.courseCode}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${course.courseTitle}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${course.units}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${course.courseType}</td>
                <td class="px-4 py-3 text-sm">
                    <div class="flex space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 edit-course-btn" data-id="${course.id}" title="Edit Course">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 delete-course-btn" data-id="${course.id}" title="Delete Course">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    async loadStatistics() {
        try {
            const response = await fetch(`${this.apiBaseUrl}?action=statistics`);
            const result = await response.json();
            
            if (result.success) {
                const stats = result.data;
                document.getElementById('totalCoursesCount').textContent = stats.totalCourses || 0;
                document.getElementById('totalUnitsCount').textContent = stats.totalUnits || 0;
                document.getElementById('newCourseTypeCount').textContent = stats.courseTypes || 0;
            } else {
                // Fallback to local calculation if API fails
                this.updateStatisticsLocal();
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
            // Fallback to local calculation
            this.updateStatisticsLocal();
        }
    }

    updateStatisticsLocal() {
        const totalCourses = this.courses.length;
        const totalUnits = this.courses.reduce((sum, course) => sum + course.units, 0);
        const newCourseTypes = new Set(this.courses.map(course => course.courseType)).size;

        document.getElementById('totalCoursesCount').textContent = totalCourses;
        document.getElementById('totalUnitsCount').textContent = totalUnits;
        document.getElementById('newCourseTypeCount').textContent = newCourseTypes;
    }

    showCreateModal() {
        console.log('showCreateModal called'); // Debug log
        const modal = document.getElementById('createCourseModal');
        if (modal) {
            console.log('Modal found, showing...'); // Debug log
            modal.classList.remove('hidden');
            modal.classList.add('modal-visible', 'show');
            // Focus on first input
            setTimeout(() => {
                const firstInput = document.getElementById('courseCode');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        } else {
            console.error('Modal not found!');
        }
    }

    hideCreateModal() {
        const modal = document.getElementById('createCourseModal');
        modal.classList.add('hidden');
        modal.classList.remove('modal-visible', 'show');
        this.resetForm();
    }

    resetForm() {
        document.getElementById('courseForm').reset();
        this.currentEditId = null;
        document.querySelector('#createCourseModal h2').textContent = 'Create courses';
        this.clearValidation();
    }

    clearValidation() {
        const inputs = document.querySelectorAll('#courseForm input, #courseForm select, #courseForm textarea');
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
            this.deleteCourse(this.pendingDeleteId);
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
        return Math.max(...this.courses.map(c => c.id), 0) + 1;
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new CourseManager();
});

// Export for potential use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CourseManager;
}