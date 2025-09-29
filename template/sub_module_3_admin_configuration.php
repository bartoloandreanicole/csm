<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prerequisite Configuration - CRAD Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/sub_module_3_admin_configuration.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
            <!-- Prerequisite Configuration Section -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Prerequisite configuration</h1>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative mb-6">
                        <input 
                            type="text" 
                            id="searchInput"
                            placeholder="Subject Title" 
                            class="pl-10 pr-4 py-2 w-64 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <button id="resetBtn" class="ml-4 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200">
                            Reset
                        </button>
                    </div>

                    <!-- Prerequisites Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-left text-sm font-medium">Code</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Subject Title</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Prerequisites</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Units</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Program</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Year</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody id="prerequisitesTableBody" class="divide-y divide-gray-200">
                                <!-- Prerequisites will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="hidden text-center py-12">
                        <i class="fas fa-sitemap text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">No prerequisites found</p>
                        <p class="text-gray-400 text-sm">Configure prerequisites for your subjects</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="fixed top-4 right-4 z-50"></div>

    <!-- Add Prerequisites Modal -->
    <div id="addPrereqModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Add Pre-requisites</h2>
                    <button id="closeAddModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Add Prerequisites Form -->
                <form id="addPrereqForm" class="space-y-4">
                    <!-- Subject -->
                    <div>
                        <label for="subjectSelect" class="block text-sm font-medium text-gray-700 mb-2">Subject:</label>
                        <select 
                            id="subjectSelect" 
                            name="subjectSelect"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                            <option value="">Select subject</option>
                            <!-- Subjects will be loaded here -->
                        </select>
                    </div>

                    <!-- Choose Pre-requisites -->
                    <div>
                        <label for="prerequisiteSelect" class="block text-sm font-medium text-gray-700 mb-2">Choose Pre-requisite</label>
                        <select 
                            id="prerequisiteSelect" 
                            name="prerequisiteSelect"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                            <option value="">Select prerequisite</option>
                            <!-- Prerequisites will be loaded here -->
                        </select>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end pt-4">
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200"
                        >
                            Add
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Prerequisites Modal -->
    <div id="editPrereqModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Edit Pre-requisites</h2>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Prerequisites Form -->
                <form id="prereqForm" class="space-y-6">
                    <!-- Program and Semester Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="program" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                            <select 
                                id="program" 
                                name="program"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select program</option>
                                <!-- Programs will be loaded here -->
                            </select>
                        </div>
                        <div>
                            <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                            <select 
                                id="semester" 
                                name="semester"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select semester</option>
                                <option value="1">1st Semester</option>
                                <option value="2">2nd Semester</option>
                                <option value="summer">Summer</option>
                            </select>
                        </div>
                    </div>

                    <!-- Year and Units Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                            <select 
                                id="year" 
                                name="year"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select year</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                            </select>
                        </div>
                        <div>
                            <label for="units" class="block text-sm font-medium text-gray-700 mb-2">Units</label>
                            <input 
                                type="number" 
                                id="units" 
                                name="units"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="Units"
                                min="1"
                                max="6"
                            >
                        </div>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject:</label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            placeholder="IT101 - BIG DATA ANALYSIS"
                            readonly
                        >
                    </div>

                    <!-- Choose Pre-requisites -->
                    <div>
                        <label for="choosePrereq" class="block text-sm font-medium text-gray-700 mb-2">Choose Pre-requisite</label>
                        <select 
                            id="choosePrereq" 
                            name="choosePrereq"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                            <option value="">IT101 - BIG DATA ANALYSIS</option>
                            <option value="IT100">IT100 - Introduction to IT</option>
                            <option value="MATH101">MATH101 - College Algebra</option>
                            <option value="PHYS101">PHYS101 - Physics 1</option>
                            <option value="PHYS102">PHYS102 - Physics 2</option>
                            <option value="CS101">CS101 - Programming Fundamentals</option>
                        </select>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200"
                        >
                            <i class="fas fa-save mr-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Delete Prerequisite</h3>
                    </div>
                    <button id="closeConfirmModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Content -->
                <div class="mb-6">
                    <p id="confirmMessage" class="text-gray-600"></p>
                </div>
                
                <!-- Modal Actions -->
                <div class="flex justify-end space-x-3">
                    <button id="confirmCancel" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </button>
                    <button id="confirmAction" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="js/sub_module_3_admin_configuration.js"></script>
</body>
</html>