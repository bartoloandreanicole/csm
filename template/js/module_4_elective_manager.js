document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const addCategoryBtn = document.getElementById('addCategoryBtn');
    const categoryModal = document.getElementById('categoryModal');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const closeModalBtns = document.querySelectorAll('.close-modal');
    const categoryForm = document.getElementById('categoryForm');
    const submitBtn = document.getElementById('submitBtn');
    const modalTitle = document.getElementById('modalTitle');
    const selectProgram = document.getElementById('selectProgram');
    const modalProgram = document.getElementById('modalProgram');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const categoriesTableBody = document.querySelector('tbody');

    // API Base URL
    const API_BASE = 'php/module_4_elective_manager_backend.php';

    // Global data storage
    let programs = [];
    let categories = [];
    let currentEditId = null;
    let deleteItemId = null;

    // Initialize the page
    init();

    function init() {
        loadAllData();
        setupEventListeners();
    }

    function setupEventListeners() {
        // Modal controls
        addCategoryBtn.addEventListener('click', () => openModal('add'));
        closeModalBtns.forEach(btn => {
            btn.addEventListener('click', closeModal);
        });

        // Close modal when clicking outside
        categoryModal.addEventListener('click', (e) => {
            if (e.target === categoryModal) {
                closeModal();
            }
        });

        // Form submission
        categoryForm.addEventListener('submit', handleFormSubmit);

        // Program filter
        selectProgram.addEventListener('change', filterCategories);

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

    async function loadAllData() {
        try {
            showLoading();
            const response = await fetch(`${API_BASE}?action=get_all_data`);
            const result = await response.json();

            if (result.success) {
                programs = result.data.programs || [];
                categories = result.data.categories || [];
                
                populateProgramSelects();
                renderCategoriesTable();
                showSuccess('Data loaded successfully!');
            } else {
                showError('Failed to load data: ' + result.message);
            }
        } catch (error) {
            console.error('Error loading data:', error);
            showError('Failed to load data. Please try again.');
        } finally {
            hideLoading();
        }
    }

    function populateProgramSelects() {
        // Populate main program filter
        selectProgram.innerHTML = '<option value="">All Programs</option>';
        
        // Populate modal program select
        modalProgram.innerHTML = '<option value="">Select a program...</option>';
        
        programs.forEach(program => {
            const option1 = document.createElement('option');
            option1.value = program.id;
            option1.textContent = program.program_name;
            selectProgram.appendChild(option1);

            const option2 = document.createElement('option');
            option2.value = program.id;
            option2.textContent = program.program_name;
            modalProgram.appendChild(option2);
        });
    }

    function renderCategoriesTable() {
        if (!categoriesTableBody) return;

        if (categories.length === 0) {
            categoriesTableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4 block"></i>
                        <p class="text-lg">No elective categories found</p>
                        <p class="text-sm">Click "Add New Category" to get started</p>
                    </td>
                </tr>
            `;
            return;
        }

        categoriesTableBody.innerHTML = categories.map(category => `
            <tr class="hover:bg-gray-50 transition-colors duration-200">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">${category.program_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${category.category_name || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">${category.description || 'No description'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button class="inline-flex items-center px-3 py-1.5 mr-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-opacity-50 transition-all duration-200 transform hover:scale-105" onclick="editCategory(${category.id})" title="Edit">
                        <i class="fas fa-edit mr-1.5"></i>Edit
                    </button>
                    <button class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-opacity-50 transition-all duration-200 transform hover:scale-105" onclick="showDeleteConfirmation(${category.id})" title="Delete">
                        <i class="fas fa-trash mr-1.5"></i>Delete
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function filterCategories() {
        const selectedProgramId = selectProgram.value;
        
        if (!selectedProgramId) {
            // Show all categories
            renderCategoriesTable();
            return;
        }

        // Filter categories by selected program
        const filteredCategories = categories.filter(category => 
            category.program_id == selectedProgramId
        );

        // Temporarily update categories for rendering
        const originalCategories = categories;
        categories = filteredCategories;
        renderCategoriesTable();
        categories = originalCategories;
    }

    function openModal(mode, categoryId = null) {
        currentEditId = categoryId;
        
        if (mode === 'add') {
            modalTitle.textContent = 'Add New Category';
            submitBtn.innerHTML = '<i class="fas fa-plus mr-2"></i>Add Category';
            clearForm();
        } else if (mode === 'edit') {
            modalTitle.textContent = 'Edit Category';
            submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update Category';
            loadCategoryData(categoryId);
        }
        
        categoryModal.classList.remove('hidden');
        categoryModal.classList.add('flex');
    }

    function closeModal() {
        categoryModal.classList.remove('flex');
        categoryModal.classList.add('hidden');
        clearForm();
        currentEditId = null;
    }

    function clearForm() {
        document.getElementById('modalProgram').value = '';
        document.getElementById('categoryName').value = '';
        document.getElementById('categoryDescription').value = '';
    }

    async function loadCategoryData(categoryId) {
        try {
            const category = categories.find(c => c.id == categoryId);
            if (category) {
                document.getElementById('modalProgram').value = category.program_id;
                document.getElementById('categoryName').value = category.category_name;
                document.getElementById('categoryDescription').value = category.description || '';
            }
        } catch (error) {
            console.error('Error loading category data:', error);
            showError('Failed to load category data');
        }
    }

    async function handleFormSubmit(e) {
        e.preventDefault();
        
        const formData = {
            program_id: document.getElementById('modalProgram').value,
            category_name: document.getElementById('categoryName').value.trim(),
            description: document.getElementById('categoryDescription').value.trim()
        };

        if (!formData.program_id || !formData.category_name) {
            showError('Program and category name are required');
            return;
        }

        try {
            showLoading();
            
            let url, method;
            if (currentEditId) {
                url = `${API_BASE}?action=update_category`;
                method = 'PUT';
                formData.id = currentEditId;
            } else {
                url = `${API_BASE}?action=create_category`;
                method = 'POST';
            }

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                showSuccess(result.message);
                closeModal();
                loadAllData(); // Reload data
            } else {
                showError(result.message);
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            showError('Failed to save category. Please try again.');
        } finally {
            hideLoading();
        }
    }

    function showDeleteConfirmation(categoryId) {
        deleteItemId = categoryId;
        deleteConfirmModal.classList.remove('hidden');
        deleteConfirmModal.classList.add('flex');
    }

    function hideDeleteConfirmation() {
        deleteConfirmModal.classList.remove('flex');
        deleteConfirmModal.classList.add('hidden');
        deleteItemId = null;
    }

    async function confirmDelete() {
        if (!deleteItemId) return;

        try {
            showLoading();
            const response = await fetch(`${API_BASE}?action=delete_category&id=${deleteItemId}`, {
                method: 'DELETE'
            });

            const result = await response.json();

            if (result.success) {
                showSuccess(result.message);
                hideDeleteConfirmation();
                loadAllData(); // Reload data
            } else {
                showError(result.message);
            }
        } catch (error) {
            console.error('Error deleting category:', error);
            showError('Failed to delete category. Please try again.');
        } finally {
            hideLoading();
        }
    }

    // Global functions for table buttons
    window.editCategory = function(categoryId) {
        openModal('edit', categoryId);
    };

    window.showDeleteConfirmation = showDeleteConfirmation;

    // Utility functions
    function showLoading() {
        // Create loading overlay if it doesn't exist
        let loadingOverlay = document.getElementById('loadingOverlay');
        if (!loadingOverlay) {
            loadingOverlay = document.createElement('div');
            loadingOverlay.id = 'loadingOverlay';
            loadingOverlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            loadingOverlay.innerHTML = `
                <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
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

    function showNotification(message, type) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `notification fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
});