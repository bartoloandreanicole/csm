<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Admin - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/module_3_curriculum_builder.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
           
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-6xl custom-card">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-semibold text-gray-500">Curriculum Builder</h5>
            <button id="createProgramBtn" class="flex items-center text-white bg-blue-500 hover:bg-blue-600 font-semibold py-2 px-4 rounded-md transition-colors duration-200 focus:outline-none">
                <i class="fas fa-plus mr-2"></i> Creates Program
            </button>
        </div>
        <div class="border-t border-gray-300 mb-6"></div>

        <div class="my-6">
            <div class="border border-gray-300 rounded-md overflow-hidden overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Strand/Course</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Program name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Subject Code</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Subject Title</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Units</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Academic year</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mb-2"></div>
                                    <p class="text-sm">Loading curriculum data...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="createProgramModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="modal-header-bg p-4 flex justify-between items-center sticky top-0">
                <h5 class="text-lg font-bold text-white">Creates Program Profile</h5>
                <button type="button" class="text-white hover:text-gray-200 text-2xl close-modal transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-full w-8 h-8 flex items-center justify-center hover:bg-white hover:bg-opacity-20">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body-bg p-6 space-y-6">
                <!-- Program Information -->
                <div>
                    <h6 class="font-bold text-gray-700 mb-2">Program Information</h6>
                    <label for="programName" class="block text-sm text-gray-600 mb-1">Program name:</label>
                    <input type="text" id="programName" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light mb-4" placeholder="e.g., Bachelor of Science in Information Technology">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="strandCourse" class="block text-sm text-gray-600 mb-1">Strand & Course:</label>
                            <input type="text" id="strandCourse" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="e.g., Science, Technology, Engineering, and Mathematics (STEM)">
                        </div>
                        <div>
                            <label for="academicYear" class="block text-sm text-gray-600 mb-1">Academic year:</label>
                            <input type="text" id="academicYear" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="e.g., 2024 - 2025">
                        </div>
                    </div>
                </div>

                <!-- Course Information -->
                <div>
                    <h6 class="font-bold text-gray-700 mb-2">Course Information</h6>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="courseCode" class="block text-sm text-gray-600 mb-1">Course Code:</label>
                            <input type="text" id="courseCode" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="e.g., IT101">
                        </div>
                        <div>
                            <label for="courseTitle" class="block text-sm text-gray-600 mb-1">Course Title:</label>
                            <input type="text" id="courseTitle" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="e.g., Introduction to Programming">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="courseDescription" class="block text-sm text-gray-600 mb-1">Course Description:</label>
                            <textarea id="courseDescription" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" rows="3" placeholder="A brief overview of the course content and goals."></textarea>
                        </div>
                        <div>
                            <label for="creditUnits" class="block text-sm text-gray-600 mb-1">Credit Units:</label>
                            <input type="number" id="creditUnits" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light">
                        </div>
                    </div>
                </div>

                <!-- Learning Outcomes & Objectives -->
                <div>
                    <h6 class="font-bold text-gray-700 mb-2">Learning Outcomes & Objectives</h6>
                    <p class="text-sm text-gray-600 mb-2">Define what students should know or be able to do after completing this course.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="learningObjectives" class="block text-sm text-gray-600 mb-1">Learning Objectives:</label>
                            <textarea id="learningObjectives" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" rows="3" placeholder="e.g., To introduce students to fundamental programming concepts."></textarea>
                        </div>
                        <div>
                            <label for="learningOutcomes" class="block text-sm text-gray-600 mb-1">Learning Outcomes:</label>
                            <textarea id="learningOutcomes" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" rows="3" placeholder="Students will be able to write basic code using Python."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Teaching Resources -->
                <div>
                    <h6 class="font-bold text-gray-700 mb-2">Teaching Resources</h6>
                    <p class="text-sm text-gray-600 mb-2">Attach Documents (PDF, DOCX, PPT)</p>
                    <div class="flex items-center space-x-2 mb-2">
                        <label class="block">
                            <input type="file" class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-gray-200 file:text-gray-700
                                hover:file:bg-gray-300
                            "/>
                        </label>
                    </div>

                    <p class="text-sm text-gray-600 mb-2">Add External Links (websites, YouTube)</p>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md input-bg-light" placeholder="e.g., https://www.youtube.com/user/...">
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-6 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-opacity-50">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="button" class="text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 font-semibold py-2 px-6 rounded-lg shadow-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-opacity-50">
                        <i class="fas fa-plus mr-2"></i>Create
                    </button>
                </div>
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
                <p class="text-gray-700 mb-4">Are you sure you want to delete this curriculum entry?</p>
                <p class="text-sm text-gray-500 mb-6">This action cannot be undone. The program and subject will be removed from the curriculum.</p>
                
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
        </div>
    </div>

    <script src="js/module_3_curriculum_builder.js"></script>
</body>
</html>