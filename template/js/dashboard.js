// API Configuration
const API_BASE = 'php/dashboard_backend.php';

// Global chart data storage
let chartData = {
    programStatus: { data: [], labels: [], colors: [] },
    subjectTrends: { labels: [], data: [] },
    popularSubjects: { labels: [], data: [] },
    dashboardStats: {}
};

/**
 * Fetch data from the backend API
 */
async function fetchDashboardData() {
    try {
        // Fetch dashboard statistics
        const statsResponse = await fetch(`${API_BASE}?action=dashboard_stats`);
        const statsResult = await statsResponse.json();
        
        if (statsResult.success) {
            chartData.dashboardStats = statsResult.data;
            updateDashboardStats(statsResult.data);
        }
        
        // Fetch program status chart data
        const programResponse = await fetch(`${API_BASE}?action=program_status_chart`);
        const programResult = await programResponse.json();
        
        if (programResult.success) {
            chartData.programStatus = programResult.data;
        }
        
        // Fetch subject trends chart data
        const trendsResponse = await fetch(`${API_BASE}?action=subject_trends_chart`);
        const trendsResult = await trendsResponse.json();
        
        if (trendsResult.success) {
            chartData.subjectTrends = trendsResult.data;
        }
        
        // Fetch popular subjects chart data
        const popularResponse = await fetch(`${API_BASE}?action=popular_subjects_chart`);
        const popularResult = await popularResponse.json();
        
        if (popularResult.success) {
            chartData.popularSubjects = popularResult.data;
        }
        
    } catch (error) {
        console.error('Error fetching dashboard data:', error);
        // Use fallback data if API fails
        chartData = {
            programStatus: {
                data: [8, 2, 5],
                labels: ['Active', 'In Development', 'Archived'],
                colors: ['#16a34a', '#facc15', '#6b7280']
            },
            subjectTrends: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                data: [3, 4, 5, 3, 5, 7, 5, 7, 4, 3, 4, 5]
            },
            popularSubjects: {
                labels: ['Intro to Programming', 'Calculus I', 'English Comp', 'Database Systems', 'Physics I'],
                data: [240, 210, 190, 170, 160]
            }
        };
    }
}

/**
 * Update dashboard statistics cards with real data
 */
function updateDashboardStats(stats) {
    try {
        // Update Total Programs card
        if (stats.total_programs) {
            const totalPrograms = document.querySelector('.text-3xl.font-bold.text-gray-900');
            if (totalPrograms) {
                totalPrograms.textContent = stats.total_programs.total;
            }
            
            const programDetails = document.querySelector('.text-sm.text-gray-500.mb-2');
            if (programDetails) {
                programDetails.textContent = `(Active:${stats.total_programs.active} Dev:${stats.total_programs.dev})`;
            }
        }
        
        // Update Total Subjects card
        if (stats.total_subjects) {
            const totalSubjectsElements = document.querySelectorAll('.text-3xl.font-bold.text-gray-900');
            if (totalSubjectsElements[1]) {
                totalSubjectsElements[1].textContent = stats.total_subjects.total;
            }
            
            const subjectDetails = document.querySelectorAll('.text-sm.text-gray-500.mb-2');
            if (subjectDetails[1]) {
                subjectDetails[1].textContent = `(Core:${stats.total_subjects.core} Elective:${stats.total_subjects.elective})`;
            }
        }
        
        // Update Active Programs card
        if (stats.active_programs) {
            const activePrograms = document.querySelectorAll('.text-3xl.font-bold.text-gray-900');
            if (activePrograms[2]) {
                activePrograms[2].textContent = stats.active_programs.count;
            }
        }
        
        // Update Subjects Without Prerequisites card
        if (stats.subjects_without_prereq) {
            const noPrereqSubjects = document.querySelectorAll('.text-3xl.font-bold.text-gray-900');
            if (noPrereqSubjects[3]) {
                noPrereqSubjects[3].textContent = stats.subjects_without_prereq.count;
            }
        }
        
    } catch (error) {
        console.error('Error updating dashboard stats:', error);
    }
}

/**
 * Initializes and renders the Program Status Donut Chart.
 */
function renderProgramStatusChart() {
    const ctx = document.getElementById('programStatusChart')?.getContext('2d');
    if (!ctx) return console.error('Program Status Chart canvas not found.');

    // Chart object is globally available because it's loaded via CDN script tag in HTML
    new Chart(ctx, { 
        type: 'doughnut',
        data: {
            labels: chartData.programStatus.labels,
            datasets: [{
                data: chartData.programStatus.data,
                backgroundColor: chartData.programStatus.colors,
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%', // Make it a donut chart
            plugins: {
                legend: {
                    display: false, // Legend is displayed manually in HTML
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += Math.round(context.parsed) + '%';
                            return label;
                        }
                    }
                }
            }
        }
    });
}

/**
 * Initializes and renders the Subject Trends Line Chart.
 */
function renderSubjectTrendsChart() {
    const ctx = document.getElementById('subjectTrendsChart')?.getContext('2d');
    if (!ctx) return console.error('Subject Trends Chart canvas not found.');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.subjectTrends.labels,
            datasets: [{
                label: 'Subjects Added',
                data: chartData.subjectTrends.data,
                borderColor: '#2563eb', // chart-blue
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                fill: false,
                tension: 0.3,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#fff',
                pointHoverRadius: 8,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'start',
                    labels: {
                        boxWidth: 12,
                        boxHeight: 12,
                        usePointStyle: true,
                    }
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 7, // Max value based on the image
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

/**
 * Initializes and renders the Popular Subjects Horizontal Bar Chart.
 */
function renderPopularSubjectsChart() {
    const ctx = document.getElementById('popularSubjectsChart')?.getContext('2d');
    if (!ctx) return console.error('Popular Subjects Chart canvas not found.');

    // Reverse data and labels to match the image's top-to-bottom order (Intro to Programming on top)
    const labels = [...chartData.popularSubjects.labels].reverse();
    const data = [...chartData.popularSubjects.data].reverse();

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: '#3b82f6', // stat-blue
                borderSkipped: false, // Ensure corners are applied
                borderRadius: 4,
                barPercentage: 0.8,
                categoryPercentage: 0.9,
            }]
        },
        options: {
            indexAxis: 'y', // Make it horizontal
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 250, // Max value based on the image
                    ticks: {
                        stepSize: 50,
                        callback: function(value) {
                            return value;
                        }
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', async function() {
    try {
        // Show loading state
        showLoadingState();
        
        // Fetch data from backend
        await fetchDashboardData();
        
        // Render all charts with real data
        renderProgramStatusChart();
        renderSubjectTrendsChart();
        renderPopularSubjectsChart();
        
        // Hide loading state
        hideLoadingState();
        
    } catch (error) {
        console.error('Error initializing dashboard:', error);
        hideLoadingState();
        
        // Render charts with fallback data
        renderProgramStatusChart();
        renderSubjectTrendsChart();
        renderPopularSubjectsChart();
    }
});

/**
 * Show loading state for dashboard
 */
function showLoadingState() {
    const cards = document.querySelectorAll('.text-3xl.font-bold.text-gray-900');
    cards.forEach(card => {
        card.textContent = '...';
    });
}

/**
 * Hide loading state for dashboard
 */
function hideLoadingState() {
    // Loading state will be replaced by actual data
    console.log('Dashboard loaded successfully');
}
