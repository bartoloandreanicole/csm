<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course and Strand Assignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="sub_module_5_course_strand_admin.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-2xl font-semibold text-gray-700">Course Strand Assignment</h1>
                <button 
                    id="openAssignmentModal"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out"
                >
                    Create Assignment
                </button>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-4">
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject Code</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject Name</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Units</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Year Level</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Semester</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody id="assignmentsTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Assignments will be loaded here dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="assignmentModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-black bg-opacity-70 transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <div id="assignmentModalPanel" 
                         class="relative w-full max-w-3xl transform overflow-hidden rounded-lg bg-gray-100 text-left shadow-2xl transition-all duration-300 opacity-0 scale-95">
                        
                        <div class="h-full flex flex-col">
                            <div class="bg-indigo-700 p-4 text-center">
                                <h3 class="text-xl font-semibold text-white" id="modal-title">Select Program</h3>
                            </div>

                            <form action="#" method="POST" class="flex flex-col flex-1 overflow-y-auto">
                                <div class="p-6 space-y-4 flex-1">
                                    
                                    <div class="grid grid-cols-3 gap-3">
                                        <div class="col-span-1">
                                            <label for="select_program" class="block text-sm font-medium text-gray-700">Select Program</label>
                                            <select id="select_program" name="select_program" required
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="">Select Program</option>
                                                <!-- Programs will be loaded here -->
                                            </select>
                                        </div>
                                        <div class="col-span-1">
                                            <label for="select_major" class="block text-sm font-medium text-gray-700">Select Major</label>
                                            <input type="text" id="select_major" name="select_major" placeholder="Enter strand name (optional)"
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        </div>
                                        <div class="col-span-1">
                                            <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
                                            <select id="semester" name="semester" required
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="">Select Semester</option>
                                                <option value="1st Semester">1st Semester</option>
                                                <option value="2nd Semester">2nd Semester</option>
                                                <option value="Summer">Summer</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <hr class="border-gray-300 my-4">

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label for="course_select" class="block text-sm font-medium text-gray-700">Select Course</label>
                                            <select id="course_select" name="course_select" required
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="">Select Course</option>
                                                <!-- Courses will be loaded here -->
                                            </select>
                                        </div>
                                        <div>
                                            <label for="course_info" class="block text-sm font-medium text-gray-700">Course Information</label>
                                            <div id="course_info" class="mt-1 p-3 bg-gray-50 rounded-lg border border-gray-300 text-sm text-gray-600">
                                                Select a course to view details
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-3 gap-3">
                                        <div>
                                            <label for="units_display" class="block text-sm font-medium text-gray-700">Units</label>
                                            <input type="text" id="units_display" name="units_display" readonly
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-gray-50 py-2 px-3 text-sm text-gray-600" 
                                                placeholder="Auto-filled from course">
                                        </div>
                                        <div>
                                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                            <select id="status" name="status" required
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="">Select Status</option>
                                                <option value="Assigned">Assigned</option>
                                                <option value="Unassigned">Unassigned</option>
                                                <option value="Pending">Pending</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
                                            <select id="year_level" name="year_level" required
                                                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="">Select Year Level</option>
                                                <option value="1st Year">1st Year</option>
                                                <option value="2nd Year">2nd Year</option>
                                                <option value="3rd Year">3rd Year</option>
                                                <option value="4th Year">4th Year</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-200">
                                    <button type="submit"
                                        class="inline-flex w-full justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700 sm:ml-3 sm:w-auto"
                                    >
                                        Save Assignment
                                    </button>
                                    <button 
                                        type="button" 
                                        id="closeAssignmentModal"
                                        class="mt-3 inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:mt-0 sm:w-auto"
                                    >
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Prevent other JavaScript modules from interfering
        window.CURRENT_MODULE = 'course_strand_assignment';
        
        // Disable other modules if they try to load
        window.addEventListener('error', function(e) {
            if (e.message && e.message.includes('Cannot read properties of undefined')) {
                console.warn('Prevented JavaScript conflict:', e.message);
                e.preventDefault();
            }
        });
    </script>
    <script src="js/sub_module_5_course_strand_admin.js?v=<?php echo time(); ?>"></script>
</body>
</html>