<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Admin - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <?php include 'php/sidebar.php'; ?>

        <div class="flex-1 overflow-auto p-6">
           

          <!-- Tailwind Configuration and Custom Styles -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-lavender': '#f9f0fa', // Custom pale pink/lavender background
                        'stat-green': '#10b981',
                        'stat-red': '#ef4444',
                        'stat-blue': '#3b82f6',
                        'donut-active': '#16a34a',
                        'donut-dev': '#facc15',
                        'donut-archive': '#6b7280',
                        'chart-blue': '#2563eb',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styles for the 3-dot menu icon */
        .three-dots::after, .three-dots::before, .three-dots {
            content: '';
            display: block;
            width: 4px;
            height: 4px;
            background-color: #6b7280;
            border-radius: 50%;
        }
        .three-dots { position: relative; }
        .three-dots::before { position: absolute; top: -6px; }
        .three-dots::after { position: absolute; top: 6px; }
    </style>
</head>
<body class="bg-primary-lavender min-h-screen p-4 font-sans">

    <!-- Main Dashboard Container -->
    <div class="max-w-7xl mx-auto bg-white shadow-2xl rounded-xl p-4 sm:p-8">

        <!-- Header Section -->
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <h1 class="text-2xl font-extrabold text-gray-800 mb-4 sm:mb-0">
                DASHBOARD 
            </h1>
            <div class="flex items-center space-x-4">
                <div class="relative inline-block text-left">
                    <label for="range-select" class="text-sm text-gray-500 mr-2 hidden sm:inline">Range</label>
                    <select id="range-select" class="appearance-none bg-gray-50 border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2 pr-8 cursor-pointer">
                        <option>Last 6 months</option>
                        <option>Last 3 months</option>
                        <option>Last 12 months</option>
                    </select>
                    <svg class="absolute right-1 top-1/2 -mt-2 w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
                <div class="three-dots cursor-pointer p-2"></div>
            </div>
        </header>

        <!-- Stats Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <!-- Card 1: Total Programs -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-5">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-sm font-medium text-gray-500">Total Programs</h2>
                    <span class="text-xs font-semibold bg-blue-500 text-white px-2 py-0.5 rounded-full uppercase">Prog</span>
                </div>
                <p class="text-3xl font-bold text-gray-900">15</p>
                <p class="text-sm text-gray-500 mb-2">(Active:6 Dev:2)</p>
                <div class="flex items-center text-stat-green text-sm font-medium">
                </div>
            </div>

            <!-- Card 2: Total Subjects -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-5">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-sm font-medium text-gray-500">Total Subjects</h2>
                    <span class="text-xs font-semibold bg-stat-green text-white px-2 py-0.5 rounded-full uppercase">Subj</span>
                </div>
                <p class="text-3xl font-bold text-gray-900">230</p>
                <p class="text-sm text-gray-500 mb-2">(Core:35 Elective:79 )</p>
                <p class="text-sm text-gray-500 mb-2">...</p>
                <div class="flex items-center text-stat-red text-sm font-medium">
                </div>
            </div>

            <!-- Card 3: Active Programs -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-5">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-sm font-medium text-gray-500">Active Programs</h2>
                    <span class="text-xs font-semibold bg-stat-blue text-white px-2 py-0.5 rounded-full uppercase">Active</span>
                </div>
                <p class="text-3xl font-bold text-gray-900">8</p>
                <p class="text-sm text-gray-500 mb-6">&nbsp;</p> <!-- Spacing to align with others -->
                <div class="flex items-center text-stat-green text-sm font-medium">
                </div>
            </div>

            <!-- Card 4: Subject Without Prerequisite -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-5">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-sm font-medium text-gray-500">Subject Without Prerequisite</h2>
                    <span class="text-xs font-semibold bg-yellow-600 text-white px-2 py-0.5 rounded-full uppercase">No-Pre</span>
                </div>
                <p class="text-3xl font-bold text-gray-900">40</p>
                <p class="text-sm text-gray-500 mb-2">—standalone subjects</p>
                <p class="text-sm text-gray-500 mb-4">&nbsp;</p>
            </div>
        </div>

        <!-- Charts Grid (Program Status and Subject Trends) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- Chart 1: Program Status (Donut Chart) -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Program Status</h2>
                <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                    <div class="w-full md:w-1/2 flex justify-center h-48">
                        <canvas id="programStatusChart"></canvas>
                    </div>
                    <div class="w-full md:w-1/2 text-sm text-gray-600 pl-4">
                        <p class="mb-4">Click segment to view programs</p>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-donut-active mr-2"></span>
                                Active
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-donut-dev mr-2"></span>
                                In Development
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-donut-archive mr-2"></span>
                                Archived
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Subject Trends (Line Chart) -->
            <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Subject Trends</h2>
                <p class="text-xs text-gray-500 mb-4">Subjects added (hover for numbers)</p>
                <div class="h-64">
                    <canvas id="subjectTrendsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart 3: Popular Subjects (Horizontal Bar Chart) -->
        <div class="bg-white border border-gray-100 shadow-lg rounded-xl p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Popular Subjects</h2>
            <p class="text-sm text-gray-500 mb-6">Top 5 most enrolled (demo)</p>
            <div class="h-96">
                <canvas id="popularSubjectsChart"></canvas>
            </div>
            <p class="text-sm text-gray-500 mt-4">Click a bar to view subject details</p>
        </div>

    </div>

    <!-- Link to external JavaScript file, ensuring all DOM elements are loaded -->
    <script src="js/dashboard.js"></script>

        </div>
    </div>
</body>
</html>