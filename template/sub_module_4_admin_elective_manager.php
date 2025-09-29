<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elective Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="sub_module_4_admin_elective_manager.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-semibold text-gray-800">Elective Manager</h1>
                <button 
                    id="openAddElectiveModal"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out flex items-center space-x-2"
                >
                    <i class="fas fa-plus"></i>
                    <span>Add Electives</span>
                </button>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Elective Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="electiveTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Elective groups will be loaded here -->
                        </tbody>
                </table>
                <div class="p-4 bg-white border-t border-gray-200 text-sm text-gray-600">
                    Showing 1 to 10 of 50 entries
                </div>
            </div>

            <div id="addElectiveModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                            <form action="#" method="POST">
                                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                    <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Add Electives</h3>
                                    <div class="mt-4 space-y-4">
                                        
                                        <div>
                                            <label for="elective_name" class="block text-sm font-medium text-gray-700">Elective Name</label>
                                            <input type="text" name="elective_name" id="elective_name" required
                                                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>

                                        <div>
                                            <label for="elective_code" class="block text-sm font-medium text-gray-700">Elective Code</label>
                                            <input type="text" name="elective_code" id="elective_code" required
                                                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>

                                        <div>
                                            <label for="program_select" class="block text-sm font-medium text-gray-700">Program</label>
                                            <select id="program_select" name="program_select" required
                                                class="mt-1 block w-full rounded-md border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                                                <option value="">Select a Program</option>
                                                <!-- Programs will be loaded here -->
                                            </select>
                                        </div>

                                        <div>
                                            <label for="course_select" class="block text-sm font-medium text-gray-700">Courses (Select Multiple)</label>
                                            <div class="mt-1 relative">
                                                <!-- Multi-select dropdown container -->
                                                <div id="course_multiselect_container" class="relative">
                                                    <div id="course_multiselect_display" 
                                                         class="min-h-[38px] w-full rounded-md border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm cursor-pointer flex flex-wrap gap-1 items-center"
                                                         onclick="toggleCourseDropdown()">
                                                        <span id="course_placeholder" class="text-gray-500">Select courses to group...</span>
                                                    </div>
                                                    
                                                    <!-- Dropdown list -->
                                                    <div id="course_dropdown_list" 
                                                         class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm hidden">
                                                        <div class="px-3 py-2 border-b border-gray-200">
                                                            <input type="text" id="course_search" placeholder="Search courses..." 
                                                                   class="w-full px-2 py-1 border border-gray-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                                                   onkeyup="filterCourses(this.value)">
                                                        </div>
                                                        <div id="course_options_container">
                                                            <!-- Course options will be loaded here -->
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Hidden input to store selected course IDs -->
                                                <input type="hidden" id="selected_courses" name="selected_courses" value="">
                                            </div>
                                        </div>

                                        <div>
                                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                            <textarea id="description" name="description" rows="3"
                                                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                    <button type="submit"
                                        class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto"
                                    >
                                        Save
                                    </button>
                                    <button 
                                        type="button" 
                                        id="closeAddElectiveModal"
                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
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
        // Multi-select course dropdown functionality
        let selectedCourses = [];
        let allCourses = [];
        
        function toggleCourseDropdown() {
            const dropdown = document.getElementById('course_dropdown_list');
            dropdown.classList.toggle('hidden');
        }
        
        function selectCourse(courseId, courseName, courseCode) {
            // Check if course is already selected
            const existingIndex = selectedCourses.findIndex(course => course.id === courseId);
            
            if (existingIndex === -1) {
                // Add course to selection
                selectedCourses.push({
                    id: courseId,
                    name: courseName,
                    code: courseCode
                });
            } else {
                // Remove course from selection
                selectedCourses.splice(existingIndex, 1);
            }
            
            updateSelectedCoursesDisplay();
            updateHiddenInput();
            updateCheckboxes();
        }
        
        function removeCourse(courseId) {
            selectedCourses = selectedCourses.filter(course => course.id !== courseId);
            updateSelectedCoursesDisplay();
            updateHiddenInput();
            updateCheckboxes();
        }
        
        function updateSelectedCoursesDisplay() {
            const display = document.getElementById('course_multiselect_display');
            const placeholder = document.getElementById('course_placeholder');
            
            // Clear current display
            display.innerHTML = '';
            
            if (selectedCourses.length === 0) {
                placeholder.textContent = 'Select courses to group...';
                display.appendChild(placeholder);
            } else {
                // Add selected course tags
                selectedCourses.forEach(course => {
                    const tag = document.createElement('span');
                    tag.className = 'inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800';
                    tag.innerHTML = `
                        ${course.code} - ${course.name}
                        <button type="button" onclick="removeCourse('${course.id}')" class="ml-1 inline-flex items-center justify-center w-4 h-4 rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-600 focus:outline-none">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    `;
                    display.appendChild(tag);
                });
                
                // Add placeholder for remaining space
                const remainingSpace = document.createElement('span');
                remainingSpace.className = 'flex-1 min-w-0';
                display.appendChild(remainingSpace);
            }
        }
        
        function updateHiddenInput() {
            const hiddenInput = document.getElementById('selected_courses');
            hiddenInput.value = selectedCourses.map(course => course.id).join(',');
        }
        
        function updateCheckboxes() {
            const checkboxes = document.querySelectorAll('.course-checkbox');
            checkboxes.forEach(checkbox => {
                const courseId = checkbox.value;
                checkbox.checked = selectedCourses.some(course => course.id === courseId);
            });
        }
        
        function filterCourses(searchTerm) {
            const options = document.querySelectorAll('.course-option');
            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchTerm.toLowerCase())) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        }
        
        async function loadCourses(programId = null) {
            const container = document.getElementById('course_options_container');
            
            try {
                // Fetch courses from the database
                let apiUrl = 'php/sub_module_4_admin_elective_manager_backend.php?action=courses';
                if (programId) {
                    apiUrl += `&program_id=${programId}`;
                }
                
                const response = await fetch(apiUrl);
                const result = await response.json();
                
                let courses = [];
                if (result.success && result.data) {
                    courses = result.data.map(course => ({
                        id: course.id.toString(),
                        code: course.course_code,
                        name: course.course_title,
                        program_id: course.program_id.toString()
                    }));
                }
                
                allCourses = courses;
            } catch (error) {
                console.error('Error loading courses:', error);
                allCourses = [];
            }
            
            container.innerHTML = '';
            
            if (allCourses.length === 0) {
                container.innerHTML = '<div class="px-3 py-2 text-gray-500 text-sm">No courses available for this program</div>';
                return;
            }
            
            allCourses.forEach(course => {
                const option = document.createElement('div');
                option.className = 'course-option px-3 py-2 hover:bg-gray-100 cursor-pointer flex items-center';
                option.innerHTML = `
                    <input type="checkbox" class="course-checkbox mr-2" value="${course.id}" 
                           onchange="selectCourse('${course.id}', '${course.name}', '${course.code}')">
                    <span class="text-sm">${course.code} - ${course.name}</span>
                `;
                container.appendChild(option);
            });
            
            updateCheckboxes();
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const container = document.getElementById('course_multiselect_container');
            const dropdown = document.getElementById('course_dropdown_list');
            
            if (!container.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Load courses when program changes
        document.getElementById('program_select').addEventListener('change', function() {
            const programId = this.value;
            selectedCourses = []; // Clear selected courses when program changes
            updateSelectedCoursesDisplay();
            updateHiddenInput();
            loadCourses(programId);
        });
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadCourses();
        });
    </script>
    <script src="js/sub_module_4_admin_elective_manager.js?v=<?php echo time(); ?>"></script>
</body>
</html>