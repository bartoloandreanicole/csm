<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Builder - CRAD Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/sub_module_1__admin_curriculum_builder.css">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <?php include 'php/sidebar.php'; ?>

        <!-- Main Content Area -->
        <div class="flex-1 p-6">
            <!-- Curriculum Builder -->
            <div class="bg-white shadow-lg rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Curriculum Builder</h1>
                        <button id="createProgramBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-plus mr-2"></i>Create Program
                        </button>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative mb-6">
                        <input 
                            type="text" 
                            id="searchInput"
                            placeholder="Search programs..." 
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                        >
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>

                    <!-- Programs Table -->
                    <div class="bg-gray-50 rounded-lg overflow-hidden">
                        <div class="bg-indigo-600 text-white px-4 py-3">
                            <div class="grid grid-cols-6 gap-4 text-sm font-medium">
                                <div>Program</div>
                                <div>Degree</div>
                                <div>Years</div>
                                <div>Units</div>
                                <div>Status</div>
                                <div>Actions</div>
                            </div>
                        </div>
                        
                        <div id="programsList" class="divide-y divide-gray-200">
                            <!-- Programs will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="fixed top-4 right-4 z-50"></div>

    <!-- Create Program Modal -->
    <div id="createProgramModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Create Program</h2>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Program Form -->
                <form id="programForm" class="space-y-6">
                    <!-- Program Code and Title Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="programCode" class="block text-sm font-medium text-gray-700 mb-2">Program Code</label>
                            <input 
                                type="text" 
                                id="programCode" 
                                name="programCode"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                placeholder="e.g., BSIT"
                            >
                        </div>
                        <div>
                            <label for="programTitle" class="block text-sm font-medium text-gray-700 mb-2">Program Title</label>
                            <input 
                                type="text" 
                                id="programTitle" 
                                name="programTitle"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                placeholder="Program name"
                            >
                        </div>
                    </div>

                    <!-- Degree Type and Duration Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="degreeType" class="block text-sm font-medium text-gray-700 mb-2">Degree Type</label>
                            <select 
                                id="degreeType" 
                                name="degreeType"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select degree type</option>
                                <option value="bachelor">Bachelor's Degree</option>
                                <option value="master">Master's Degree</option>
                                <option value="doctorate">Doctorate Degree</option>
                            </select>
                        </div>
                        <div>
                            <label for="totalUnits" class="block text-sm font-medium text-gray-700 mb-2">Total Units</label>
                            <input 
                                type="number" 
                                id="totalUnits" 
                                name="totalUnits"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                placeholder="e.g., 126"
                            >
                        </div>
                    </div>

                    <!-- Effective Year and Status Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="effectiveYear" class="block text-sm font-medium text-gray-700 mb-2">Effective Year</label>
                            <input 
                                type="number" 
                                id="effectiveYear" 
                                name="effectiveYear"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                placeholder="e.g., 2024"
                                min="2020"
                                max="2030"
                            >
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select 
                                id="status" 
                                name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea 
                            id="description" 
                            name="description"
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none resize-none"
                            placeholder="Enter program description..."
                        ></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button 
                            type="button" 
                            id="cancelBtn"
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200"
                        >
                            <i class="fas fa-save mr-2"></i>Save Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Confirm Action</h3>
            <p id="confirmMessage" class="text-gray-600 mb-6"></p>
            <div class="flex justify-end space-x-3">
                <button id="confirmCancel" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button id="confirmAction" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <script src="js/sub_module_1__admin_curriculum_builder.js?v=<?php echo time(); ?>"></script>
</body>
</html>