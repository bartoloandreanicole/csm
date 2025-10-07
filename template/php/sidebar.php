<?php
// Fetch user profile data
session_start();
require_once 'db_connection.php';

// Initialize default values
$user_name = 'Admin User';
$user_role = 'Super Admin';
$profile_image = 'https://placehold.co/40x40';

// Check if user is logged in and fetch profile data
if (isset($_SESSION['user_id'])) {
    try {
        $user_id = $_SESSION['user_id'];
        $db = getDbConnection();
        
        $user = $db->fetchOne(
            "SELECT Login_ID, Account_Type, name, email, img FROM accounts WHERE Login_ID = ? AND is_verified = 1", 
            [$user_id]
        );
        
        if ($user) {
            
            // Set user name
            $user_name = !empty($user['name']) ? htmlspecialchars($user['name']) : 'Admin User';
            
            // Determine user role based on Account_Type
            switch ($user['Account_Type']) {
                case 1:
                    $user_role = 'Super Admin';
                    break;
                case 2:
                    $user_role = 'Admin';
                    break;
                case 3:
                    $user_role = 'User';
                    break;
                default:
                    $user_role = 'User';
            }
            
            // Handle profile image
            if (!empty($user['img'])) {
                // Convert blob to base64 for display
                $profile_image = 'data:image/jpeg;base64,' . base64_encode($user['img']);
            }
        }
    } catch (Exception $e) {
        // Keep default values if there's an error
        error_log('Error fetching user profile: ' . $e->getMessage());
    }
}
?>

<div class="sidebar bg-gradient-to-b from-indigo-50 to-white w-64 flex flex-col border-r border-gray-200">
    <div class="px-4 py-6 flex-1 flex flex-col overflow-y-auto">
        <div class="flex items-center justify-center mb-8 px-2">
            <div>
                <img src="img/sms.png" alt="University Logo" class="h-16">
            </div>
            <h4 class="font-bold text-indigo-800 text-lg">SMS Admin</h4>
        </div>

        <nav class="flex-1">
            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-2 mb-1">Main</p>
                <a href="dashboard.php" class="sidebar-item active flex items-center px-2 py-3 rounded-lg font-medium">
                    <i class="fas fa-tachometer-alt mr-3 text-indigo-600"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-2 mb-1">Management</p>
                <details class="group">
                    <summary class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1 cursor-pointer list-none">
                        <i class="fas fa-user-graduate mr-3 w-5 text-center text-gray-500"></i>
                        <span>Curriculum Builder</span>
                        <span class="ml-auto flex items-center gap-2">
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">24 New</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </span>
                    </summary>
                    <div class="pl-9 pr-2 py-1 space-y-1">
                        <a href="sub_module_1__admin_curriculum_builder.php" class="flex items-center px-2 py-2 text-gray-600 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg">
                            <i class="far fa-circle mr-3 w-5 text-center text-gray-400"></i>
                            <span>Program Builder</span>
                        </a>
                        <a href="sub_module_1.2__admin_curriculum_builder.php" class="flex items-center px-2 py-2 text-gray-600 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg">
                            <i class="far fa-circle mr-3 w-5 text-center text-gray-400"></i>
                            <span>Course Builder</span>
                        </a>
                    </div>
                </details>
                <a href="sub_module_2_subject_mapping.php" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-clipboard-list mr-3 w-5 text-center text-gray-500"></i>
                    <span>Subject Mapping</span>
                </a>
                <a href="sub_module_3_admin_configuration.php" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-book mr-3 w-5 text-center text-gray-500"></i>
                    <span>Pre Requisite</span>
                </a>
                <a href="sub_module_4_admin_elective_manager.php" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-certificate mr-3 w-5 text-center text-gray-500"></i>
                    <span>Elective Manager</span>
                    <span class="ml-auto bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">3 Updates</span>
                </a>

                <a href="sub_module_5_course_strand_admin.php" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-certificate mr-3 w-5 text-center text-gray-500"></i>
                    <span>Course/Strand Assignment</span>
                    <span class="ml-auto bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">3 Updates</span>
                </a>
            </div>

            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-2 mb-1">Operations</p>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-money-bill-wave mr-3 w-5 text-center text-gray-500"></i>
                    <span>Payments</span>
                </a>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-chalkboard-teacher mr-3 w-5 text-center text-gray-500"></i>
                    <span>Faculty</span>
                </a>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-calendar-alt mr-3 w-5 text-center text-gray-500"></i>
                    <span>Class Scheduling</span>
                </a>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-icons mr-3 w-5 text-center text-gray-500"></i>
                    <span>Co-curricular</span>
                </a>
            </div>

            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-2 mb-1">Learning</p>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-laptop-code mr-3 w-5 text-center text-gray-500"></i>
                    <span>Online Learning</span>
                </a>
                <a href="#" class="sidebar-item flex items-center px-2 py-2 text-gray-700 rounded-lg mb-1">
                    <i class="fas fa-flask mr-3 w-5 text-center text-gray-500"></i>
                    <span>CRAD (Research)</span>
                    <span class="ml-auto bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">5 New</span>
                </a>
            </div>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-200 relative">
        <div class="flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
            <div class="relative">
                <img src="<?php echo $profile_image; ?>" alt="<?php echo $user_name; ?> profile" class="rounded-full mr-3 border-2 border-indigo-200 w-10 h-10 object-cover">
                <span class="absolute bottom-0 right-3 h-3 w-3 bg-green-500 rounded-full border-2 border-white"></span>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium"><?php echo $user_name; ?></p>
                <p class="text-xs text-gray-500"><?php echo $user_role; ?></p>
            </div>
            <div class="relative">
                <button id="userMenuButton" class="text-gray-400 hover:text-indigo-600 transition-colors focus:outline-none">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                
                <!-- Dropdown Menu -->
                <div id="userDropdown" class="hidden absolute bottom-full right-0 mb-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                    <div class="py-2">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                            <i class="fas fa-user-circle mr-3 text-gray-400"></i>
                            <span>Account Settings</span>
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <a href="php/logout.php" class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt mr-3 text-red-500"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for dropdown functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userMenuButton = document.getElementById('userMenuButton');
            const userDropdown = document.getElementById('userDropdown');
            
            if (userMenuButton && userDropdown) {
                // Toggle dropdown on button click
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
                
                // Close dropdown when pressing Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</div>