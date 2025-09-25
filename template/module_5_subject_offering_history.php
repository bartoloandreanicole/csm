<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Admin - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/module_5_subject_offering_history.css">

</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
             <!-- Main UI Card -->
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-6xl custom-card">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-semibold text-gray-500">Subject Offering History</h5>
            <button id="addOfferingBtn" class="flex items-center text-white btn-add-offering font-semibold py-2 px-4 rounded-md transition-colors duration-200 focus:outline-none">
                <i class="fas fa-plus mr-2"></i> Add New Offering
            </button>
        </div>
        <div class="border-t border-gray-300 mb-6"></div>

        <!-- Filter Section -->
        <div class="mb-4">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="flex-1">
                    <label for="academicYearSelect" class="block text-sm font-medium text-gray-700">Academic Year:</label>
                    <select id="academicYearSelect" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Select year...</option>
                        <!-- Dynamic content will be loaded here -->
                    </select>
                </div>
                <div class="flex-1">
                    <label for="semesterSelect" class="block text-sm font-medium text-gray-700">Semester:</label>
                    <select id="semesterSelect" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Select semester...</option>
                        <!-- Dynamic content will be loaded here -->
                    </select>
                </div>
                <button class="mt-4 md:mt-1 flex items-center text-white bg-blue-500 hover:bg-blue-600 font-semibold py-2 px-4 rounded-md transition-colors duration-200 focus:outline-none">
                    <i class="fas fa-search mr-2"></i> Select
                </button>
            </div>
        </div>

        <!-- Table Section -->
        <div class="my-6">
            <div class="border border-gray-300 rounded-md overflow-hidden overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Course/Strand</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Subject code</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Title</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Units</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Section</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Time</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Room</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Instructor</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Dynamic content will be loaded here -->
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mb-2"></div>
                                    <p class="text-sm">Loading subject offerings...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center mt-6">
                <button class="flex items-center text-white bg-green-500 hover:bg-green-600 font-semibold py-2 px-6 rounded-md shadow-md transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i> Select an offering
                </button>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="addOfferingModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="modal-header-bg p-4 flex justify-between items-center sticky top-0">
                <h5 class="text-lg font-bold">Add New Offering</h5>
                <button type="button" class="text-white text-2xl close-modal">&times;</button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body-bg p-6 space-y-4">
                <h6 id="modalCurrentOfferings" class="text-sm font-semibold text-gray-700">Current Offerings</h6>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="modalCourseSelect" class="block text-sm text-gray-600 mb-1">Course/Strand:</label>
                        <select id="modalCourseSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                            <option value="">Select course/strand...</option>
                            <!-- Dynamic content will be loaded here -->
                        </select>
                    </div>
                    <div>
                        <label for="subjectCode" class="block text-sm text-gray-600 mb-1">Subject code:</label>
                        <input type="text" id="subjectCode" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="CS101">
                    </div>
                    <div>
                        <label for="subjectTitle" class="block text-sm text-gray-600 mb-1">Subject Title:</label>
                        <input type="text" id="subjectTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="Computer Science">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="units" class="block text-sm text-gray-600 mb-1">Units:</label>
                        <select id="units" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                            <option value="">Select units...</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                        </select>
                    </div>
                    <div>
                        <label for="section" class="block text-sm text-gray-600 mb-1">Section:</label>
                        <input type="text" id="section" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="4102">
                    </div>
                    <div>
                        <label for="time" class="block text-sm text-gray-600 mb-1">Time:</label>
                        <select id="time" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                            <option value="">Select time...</option>
                            <!-- Dynamic content will be loaded here -->
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="room" class="block text-sm text-gray-600 mb-1">Room:</label>
                        <select id="room" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                            <option value="">Select Room...</option>
                        </select>
                    </div>
                    <div>
                        <label for="instructor" class="block text-sm text-gray-600 mb-1">Instructor:</label>
                        <select id="instructor" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                            <option value="">Select Instructor...</option>
                            <!-- Dynamic content will be loaded here -->
                        </select>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="button" class="flex items-center text-white btn-add-offering hover:bg-green-600 font-semibold py-2 px-6 rounded-md shadow-md transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i> Add offering list
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <script src="js/module_5_subject_offering_history.js"></script>
     
</body>
</html>