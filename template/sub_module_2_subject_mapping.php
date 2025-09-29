<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Mapping - CRAD Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/sub_module_2_subject_mapping.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
            <!-- Subject Mapping Section -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Subject Mapping</h1>
                        <button id="addSubjectBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200 font-medium">
                            <i class="fas fa-plus mr-2"></i>Add Subject
                        </button>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative mb-6">
                        <input 
                            type="text" 
                            id="searchInput"
                            placeholder="Search..." 
                            class="pl-10 pr-4 py-2 w-64 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>

                    <!-- Subject Mapping Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-left text-sm font-medium">Program code</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Program Name</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Subject Code</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Subject Title</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Units</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Year Level</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Semester</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody id="subjectMappingTableBody" class="divide-y divide-gray-200">
                                <!-- Subject mappings will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="hidden text-center py-12">
                        <i class="fas fa-sitemap text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">No subject mappings found</p>
                        <p class="text-gray-400 text-sm">Add your first subject mapping to get started</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="fixed top-4 right-4 z-50"></div>

    <!-- Add Subject Modal -->
    <div id="addSubjectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Add Subject</h2>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Subject Form -->
                <form id="subjectForm" class="space-y-6">
                    <!-- Program Selection -->
                    <div>
                        <label for="programSelect" class="block text-sm font-medium text-gray-700 mb-2">Program</label>
                        <select 
                            id="programSelect"
                            name="programSelect"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        >
                            <option value="">Select program</option>
                            <!-- Programs will be loaded here -->
                        </select>
                    </div>

                    <!-- Subject Selection Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="selectSubject" class="block text-sm font-medium text-gray-700 mb-2">Select subject</label>
                            <select 
                                id="selectSubject" 
                                name="selectSubject"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Choose subject</option>
                                <!-- Subjects will be loaded here -->
                            </select>
                        </div>
                        <div>
                            <label for="selectCode" class="block text-sm font-medium text-gray-700 mb-2">select code</label>
                            <input 
                                type="text" 
                                id="selectCode" 
                                name="selectCode"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="Subject code"
                                readonly
                            >
                        </div>
                    </div>

                    <!-- Subject Title and Units Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="selectTitle" class="block text-sm font-medium text-gray-700 mb-2">select title</label>
                            <input 
                                type="text" 
                                id="selectTitle" 
                                name="selectTitle"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="Subject title"
                                readonly
                            >
                        </div>
                        <div>
                            <label for="units" class="block text-sm font-medium text-gray-700 mb-2">units</label>
                            <input 
                                type="number" 
                                id="units" 
                                name="units"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                                placeholder="Units"
                                readonly
                            >
                        </div>
                    </div>

                    <!-- Year Level and Semester Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="yearLevel" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                            <select 
                                id="yearLevel" 
                                name="yearLevel"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            >
                                <option value="">Select year level</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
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
                            <i class="fas fa-plus mr-2"></i>Add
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

    <script src="js/sub_module_2_subject_mapping.js"></script>
</body>
</html>