<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress | Fitness Activity Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 flex justify-center items-center min-h-screen">

    <div class="p-6 bg-white rounded-3xl shadow-lg max-w-3xl w-full border border-[#B6E0D9]">
        <!-- Header -->
        <h2 class="text-3xl font-bold text-[#1C7C6E] mb-1 flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#1C7C6E]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l6-6 4 4 8-8" />
            </svg>
            Progress
        </h2>
        <p class="text-gray-500 mb-6 text-center">Your fitness trends over time</p>

        <!-- Chart Section -->
        <div class="bg-gradient-to-r from-[#E0F3F0] to-[#B6E0D9] rounded-2xl p-4 shadow-inner border border-[#B6E0D9]">
            <canvas id="progressChart" class="w-full h-44"></canvas>
        </div>

        <!-- Statistics Section -->
        <div class="mt-6 grid grid-cols-3 gap-4">
            <!-- Weight -->
            <div class="bg-[#B6E0D9] hover:bg-[#99c9bb] hover:scale-105 transform transition-all duration-300 p-4 rounded-xl shadow-sm border border-[#B6E0D9] flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#1C7C6E] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
                <p class="text-sm text-gray-600">Weight</p>
                <h3 class="font-bold text-[#1C7C6E] text-lg">68kg</h3>
            </div>

            <!-- BMI -->
            <div class="bg-white hover:bg-[#E0F3F0] hover:scale-105 transform transition-all duration-300 p-4 rounded-xl shadow-sm border border-[#B6E0D9] flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6" />
                </svg>
                <p class="text-sm text-gray-600">BMI</p>
                <h3 class="font-bold text-[#1C7C6E] text-lg">22.5</h3>
            </div>

            <!-- Goal -->
            <div class="bg-[#E0F3F0] hover:bg-[#B6E0D9] hover:scale-105 transform transition-all duration-300 p-4 rounded-xl shadow-sm border border-[#B6E0D9] flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-gray-600">Goal</p>
                <h3 class="font-bold text-[#1C7C6E] text-lg">65kg</h3>
            </div>
        </div>

        <!-- View Detailed Report Section -->
        <div class="flex justify-center mt-10">
            <a href="{{ url('/detailed-report') }}"
               class="group bg-[#1C7C6E] hover:bg-[#155c53] text-white font-semibold py-3 px-10 rounded-full
                      shadow-lg flex items-center gap-3 transition-all duration-300 transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-white group-hover:translate-x-1 transition-transform duration-300"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span>View Detailed Report</span>
            </a>
        </div>

        <p class="text-sm text-gray-500 text-center mt-2">
            Click to view your full fitness data and progress history
        </p>
    </div>

    <!-- Chart.js Script -->
    <script>
        const ctx = document.getElementById('progressChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Weight (kg)',
                    data: [68, 67.8, 67.5, 67.3, 67.1, 66.9, 66.7],
                    borderColor: '#1C7C6E',
                    borderWidth: 2,
                    pointBackgroundColor: '#1C7C6E',
                    tension: 0.4,
                    fill: false
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { display: false },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>

</body>
</html>
