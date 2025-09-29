<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management - CRAD Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/sub_module_1.2__admin_curriculum_builder.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Courses Card -->
                <div class="bg-gradient-to-r from-pink-400 to-pink-500 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-pink-100 text-sm font-medium">Total Courses</p>
                            <p class="text-3xl font-bold" id="totalCoursesCount">42</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <i class="fas fa-book text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- New Course Type Card -->
                <div class="bg-gradient-to-r from-blue-400 to-blue-500 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">New Course Type</p>
                            <p class="text-3xl font-bold" id="newCourseTypeCount">39</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <i class="fas fa-plus-circle text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Units Card -->
                <div class="bg-gradient-to-r from-red-400 to-red-500 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100 text-sm font-medium">Total Units</p>
                            <p class="text-3xl font-bold" id="totalUnitsCount">76</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-lg p-3">
                            <i class="fas fa-calculator text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Management Section -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-6">
                    <!-- Header with Search and Actions -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 space-y-4 md:space-y-0">
                        <div class="flex items-center space-x-4">
                            <!-- Search Input -->
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="searchInput"
                                    placeholder="Search courses..." 
                                    class="pl-10 pr-4 py-2 w-64 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                >
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            
                            <!-- Filter Button -->
                            <button id="filterBtn" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <i class="fas fa-filter mr-2"></i>Filter
                            </button>
                        </div>

                        <!-- Create Course Button -->
                        <button id="createCourseBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200 font-medium">
                            <i class="fas fa-plus mr-2"></i>Create courses
                        </button>
                    </div>

                    <!-- Courses Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-left text-sm font-medium">Course Code</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Course Title</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Units</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Course Type</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody id="coursesTableBody" class="divide-y divide-gray-200">
                                <!-- Courses will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="hidden text-center py-12">
                        <i class="fas fa-book text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">No courses found</p>
                        <p class="text-gray-400 text-sm">Create your first course to get started</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="fixed top-4 right-4 z-50"></div>

    <!-- Create Course Modal -->
    <div id="createCourseModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Create courses</h2>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Course Form -->
                <form id="courseForm" class="space-y-6">
                    <!-- Program Selection -->
                    <div>
                        <label for="programId" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                        <select 
                            id="programId" 
                            name="programId"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                            <option value="">Select Program</option>
                            <!-- Programs will be loaded here -->
                        </select>
                    </div>

                    <!-- Course Code and Title Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="courseCode" class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                            <input 
                                type="text" 
                                id="courseCode" 
                                name="courseCode"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="e.g., IT101"
                            >
                        </div>
                        <div>
                            <label for="courseTitle" class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
                            <input 
                                type="text" 
                                id="courseTitle" 
                                name="courseTitle"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="Course name"
                            >
                        </div>
                    </div>

                    <!-- Units -->
                    <div>
                        <label for="units" class="block text-sm font-medium text-gray-700 mb-2">Units</label>
                        <input 
                            type="number" 
                            id="units" 
                            name="units"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            placeholder="e.g., 3"
                            min="1"
                            max="6"
                        >
                    </div>

                    <!-- Course Type and Status Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="courseType" class="block text-sm font-medium text-gray-700 mb-2">Course Type</label>
                            <select 
                                id="courseType" 
                                name="courseType"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select type</option>
                                <option value="Core">Core</option>
                                <option value="Major">Major</option>
                                <option value="Elective">Elective</option>
                                <option value="General Education">General Education</option>
                            </select>
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select 
                                id="status" 
                                name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>


                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea 
                            id="description" 
                            name="description"
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none resize-none"
                            placeholder="Enter course description..."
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
                            <i class="fas fa-save mr-2"></i>Save Course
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

    <script src="js/sub_module_1.2__admin_curriculum_builder.js"></script>
</body>
</html>