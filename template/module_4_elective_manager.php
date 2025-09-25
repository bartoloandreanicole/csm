<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Admin - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/module_4_elective_manager.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-6xl custom-card">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-semibold text-gray-500">Elective Manager</h5>
            <button id="addCategoryBtn" class="flex items-center text-white btn-add-category hover:bg-blue-600 font-semibold py-2 px-4 rounded-md transition-colors duration-200 focus:outline-none">
                <i class="fas fa-plus mr-2"></i> add new category
            </button>
        </div>
        <div class="border-t border-gray-300 mb-6"></div>

        <div class="my-6">
            <div class="mb-4">
                <label for="selectProgram" class="block text-sm font-medium text-gray-700">Select Programs...</label>
                <select id="selectProgram" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option>BS in Information Technology</option>
                    <option>Bachelor of Science in Accountancy</option>
                    <option>Senior High School - STEM</option>
                </select>
            </div>
            <div class="border border-gray-300 rounded-md overflow-hidden overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Program</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Category Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Description</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">BS in Information Technology</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Computer Science Electives</td>
                            <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">Subjects focused on IT, programming, and web development.</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="btn-edit mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Bachelor of Science in Accountancy</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Business Electives</td>
                            <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">Subjects focused on IT, programming, and web development.</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="btn-edit mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Senior High School - STEM</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Humanities & Social Sciences</td>
                            <td class="px-6 py-4 whitespace-normal text-sm text-gray-500">Subjects on arts, history and social issues.</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="btn-edit mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
      
    <!-- Add/Edit Category Modal -->
    <div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <!-- Modal Header -->
            <div class="modal-header-bg p-4 rounded-t-xl flex justify-between items-center">
                <h5 class="text-lg font-bold text-white" id="modalTitle">Add New Category</h5>
                <button type="button" class="text-white hover:text-gray-200 text-2xl close-modal transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-full w-8 h-8 flex items-center justify-center hover:bg-white hover:bg-opacity-20">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body-bg p-6">
                <form id="categoryForm">
                    <div class="mb-4">
                        <label for="modalProgram" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                        <select id="modalProgram" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">Select a program...</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="categoryName" class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" id="categoryName" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., Computer Science Electives" required>
                    </div>
                    
                    <div class="mb-6">
                        <label for="categoryDescription" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="categoryDescription" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Brief description of this elective category..."></textarea>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" class="close-modal px-6 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-opacity-50">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" id="submitBtn" class="text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 font-semibold py-2 px-6 rounded-lg shadow-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-50">
                            <i class="fas fa-plus mr-2"></i>Add Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <!-- Modal Header -->
            <div class="bg-red-500 p-4 rounded-t-xl flex items-center">
                <div class="bg-white bg-opacity-20 rounded-full p-2 mr-3">
                    <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                </div>
                <h5 class="text-lg font-bold text-white">Confirm Delete</h5>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <p class="text-gray-700 mb-4">Are you sure you want to delete this elective category?</p>
                <p class="text-sm text-gray-500 mb-6">This action cannot be undone. The category will be removed from the system.</p>
                
                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3">
                    <button type="button" id="cancelDeleteBtn" class="px-6 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-opacity-50">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="button" id="confirmDeleteBtn" class="text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 font-semibold py-2 px-6 rounded-lg shadow-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-opacity-50">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
      
    <script src="js/module_4_elective_manager.js"></script>
</body>
</html>