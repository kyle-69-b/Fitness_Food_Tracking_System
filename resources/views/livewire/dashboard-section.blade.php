<div x-data class="min-h-screen bg-gray-50 flex flex-col items-center p-4 space-y-4">

    <!-- Header -->
    <header class="w-full flex items-center justify-between px-4 py-3">
        <!-- Profile -->
        <div class="flex items-center">
            <img src="/images/jastin.jpg" alt="Profile" class="w-11 h-11 rounded-full object-cover shadow-md">
        </div>

        <!-- Center Logo -->
        <div class="flex-1 flex justify-center relative">
            <img src="/images/nutriquest-logo sm.png" alt="NutriQuest Logo" class="h-10 md:h-10 object-contain drop-shadow-md">
        </div>

        <!-- Notifications -->
        <div class="flex items-center">
            <button @click="alert('Notifications clicked!')" class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-700" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3c0 .386-.145.738-.405 1.009L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full w-3 h-3 flex items-center justify-center"></span>
            </button>
        </div>
    </header>

    <!-- Today + Edit -->
    <div class="w-full flex justify-between items-center px-2">
        <h1 class="text-xl font-semibold text-gray-800">Today</h1>
        <button class="bg-gray-100 text-sm px-4 py-1.5 rounded-full text-gray-600 hover:bg-gray-200 transition">Edit</button>
    </div>

    <!-- Logging Progress Card -->
    <div class="w-full bg-white rounded-3xl shadow-md p-6 flex flex-col items-center">
        <h2 class="text-base text-gray-600 text-center">Logging Progress</h2>
        <p class="text-center font-semibold text-green-600 text-lg mt-1">Crushing it!</p>

        <!-- Smooth Half Curve -->
        <div class="w-44 h-24 mt-3 relative">
            <canvas id="curvedProgressArc"></canvas>
        </div>

        <p class="text-sm text-center mt-3 text-gray-600 leading-snug">
            You’ve logged <span class="font-bold">3 meals</span> and
            <span class="font-bold">104g of protein</span>.
        </p>
    </div>

    <!-- MACRO Label -->
    <div class="w-full flex justify-start mb-2">
        <span class="text-xs font-semibold text-gray-400 tracking-wide">MACRO</span>
    </div>

    <!-- Single White Card with 3 Macros -->
    <div class="bg-white rounded-[2rem] shadow-sm p-6 flex justify-around items-center w-full max-w-3xl transition hover:shadow-md">
        <!-- Carbs -->
        <div class="flex flex-col items-center">
            <canvas id="carbsChart" class="w-24 h-24 mb-2"></canvas>
            <p class="text-lg font-semibold text-gray-700">Carbs</p>
            <p class="text-sm text-gray-500">768 Remaining</p>
        </div>

        <!-- Fats -->
        <div class="flex flex-col items-center">
            <canvas id="fatsChart" class="w-24 h-24 mb-2"></canvas>
            <p class="text-lg font-semibold text-gray-700">Fats</p>
            <p class="text-sm text-gray-500">1430 Remaining</p>
        </div>

        <!-- Protein -->
        <div class="flex flex-col items-center">
            <canvas id="proteinChart" class="w-24 h-24 mb-2"></canvas>
            <p class="text-lg font-semibold text-gray-700">Protein</p>
            <p class="text-sm text-gray-500">470 Remaining</p>
        </div>
    </div>

    <!-- Steps + Exercise Card -->
    <div class="grid grid-cols-2 gap-4 w-full">

        <!-- Steps Card -->
        <div x-data="{ open: false }" class="bg-white rounded-3xl shadow-md p-6 flex flex-col items-center justify-center text-center transition hover:shadow-lg relative cursor-pointer">
            <p class="text-lg font-semibold text-gray-800">Steps</p>
            <p class="text-sm text-gray-500 mt-1">Connect to track steps</p>

            <!-- Pop-up Card -->
            <div x-show="open" x-transition class="fixed inset-0 bg-gray-200 bg-opacity-50 flex justify-center items-center z-50">
                <div class="bg-white rounded-2xl shadow-lg w-80 p-6 flex flex-col items-center space-y-4 relative">
                    <p class="text-lg font-bold text-gray-800">Steps Options</p>

                    <button class="flex items-center bg-green-500 text-white px-4 py-2 rounded-full hover:bg-green-600 transition w-full justify-center">
                        <span class="mr-2 text-xl">+</span> Add a Device
                    </button>

                    <label class="flex items-center space-x-2 text-gray-700">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-green-500">
                        <span>Don’t Track Steps</span>
                    </label>

                    <button @click="open=false" class="mt-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-300 transition w-full">Return</button>
                </div>
            </div>

            <div @click="open = true" class="absolute inset-0"></div>
        </div>

        <!-- Exercise Card -->
        <div x-data="{ open: false }" class="bg-white rounded-3xl shadow-md p-6 flex flex-col items-center justify-center text-center transition hover:shadow-lg relative cursor-pointer">
            <p class="text-lg font-semibold text-gray-800">Exercise</p>
            <p class="text-sm text-gray-500 mt-1">Connect to track workouts</p>

            <!-- Pop-up Card -->
            <div x-show="open" x-transition class="fixed inset-0 bg-gray-200 bg-opacity-50 flex justify-center items-center z-50">
                <div class="bg-white rounded-2xl shadow-lg w-80 p-6 flex flex-col items-center space-y-4 relative">
                    <p class="text-lg font-bold text-gray-800">Exercise Options</p>

                    <button class="bg-blue-500 text-white px-4 py-2 rounded-full w-full hover:bg-blue-600 transition">Cardiovascular</button>
                    <button class="bg-yellow-500 text-white px-4 py-2 rounded-full w-full hover:bg-yellow-600 transition">Strength</button>
                    <button class="bg-purple-500 text-white px-4 py-2 rounded-full w-full hover:bg-purple-600 transition">Workout Routines</button>

                    <button @click="open=false" class="mt-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-300 transition w-full">Return</button>
                </div>
            </div>

            <div @click="open = true" class="absolute inset-0"></div>
        </div>
    </div>
</div>

<!-- Libraries -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Half-Arc Smooth Progress Curve
    const arcCtx = document.getElementById("curvedProgressArc");
    new Chart(arcCtx, {
        type: "doughnut",
        data: {
            datasets: [{
                data: [70, 30],
                backgroundColor: ["#1C7C6E", "#F1F5F9"],
                borderWidth: 0,
                cutout: "85%"
            }]
        },
        options: {
            rotation: 270,
            circumference: 180,
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { enabled: false } }
        }
    });

    // Macro Circular Charts
    function macroChart(id, color, value) {
        new Chart(document.getElementById(id), {
            type: "doughnut",
            data: {
                datasets: [{
                    data: [value, 100 - value],
                    backgroundColor: [color, "#F3F4F6"],
                    cutout: "70%"
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                rotation: -90,
                circumference: 360
            }
        });
    }

    macroChart("carbsChart", "#3B82F6", 70);
    macroChart("fatsChart", "#F59E0B", 40);
    macroChart("proteinChart", "#10B981", 80);
});
</script>
