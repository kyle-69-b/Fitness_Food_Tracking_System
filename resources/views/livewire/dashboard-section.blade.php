<div x-data class="min-h-screen bg-gray-50 flex flex-col items-center p-4 space-y-4 overflow-x-hidden">

    <!-- ===== HEADER ===== -->
    <header class="w-full flex items-center justify-between px-4 py-3">
        <div class="flex items-center">
            <img src="/images/jastin.jpg" alt="Profile" class="w-11 h-11 rounded-full object-cover shadow-md">
        </div>

        <div class="flex-1 flex justify-center relative">
            <img src="/images/nutriquest-logo sm.png" alt="NutriQuest Logo" class="h-10 md:h-10 object-contain drop-shadow-md">
        </div>

        <div class="flex items-center">
            <button @click="alert('Notifications clicked!')" class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3c0 .386-.145.738-.405 1.009L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full w-3 h-3 flex items-center justify-center"></span>
            </button>
        </div>
    </header>

    <!-- ===== TODAY + EDIT ===== -->
    <div class="w-full flex justify-between items-center px-2">
        <h1 class="text-xl font-semibold text-gray-800">Today</h1>
        <button class="bg-gray-100 text-sm px-4 py-1.5 rounded-full text-gray-600 hover:bg-gray-200 transition">Edit</button>
    </div>

    <!-- === LOGGING PROGRESS CARD === -->
    <div class="carousel-card relative bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center w-full max-w-sm snap-start flex-shrink-0">
        <h2 class="text-lg font-semibold text-center text-gray-700 mb-2">Logging Progress</h2>
        <p class="text-center font-semibold text-green-600 text-base mb-3">Crushing it!</p>

        <div class="w-36 h-36 relative">
            <canvas id="curvedProgressArc"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-lg font-bold text-gray-800">3 / 5 Meals</span>
                <span class="text-sm text-gray-500 mt-0.5">Logged</span>
            </div>
        </div>

        <p class="text-xs text-center mt-4 text-gray-600 leading-snug">
            You’ve logged <span class="font-bold">3 meals</span> and
            <span class="font-bold">104g of protein</span>.
        </p>
    </div>

    <!-- === CAROUSEL CONTAINER === -->
    <div class="carousel-container relative w-full">
        <div id="cardCarousel" class="carousel flex overflow-x-auto gap-4 p-4 scroll-smooth snap-x snap-mandatory">

            <!-- MACRO CARD -->
            <div class="carousel-card relative bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center w-full max-w-sm snap-start flex-shrink-0">
                <h2 class="text-lg font-semibold mb-6 text-center">MACRO</h2>
                <div class="flex justify-around w-full">
                    <!-- CARBS -->
                    <div class="flex flex-col items-center relative">
                        <p class="text-base font-semibold mb-3" style="color: #3B82F6;">Carbs</p>
                        <div class="relative flex items-center justify-center">
                            <canvas id="carbsChart" class="w-28 h-28"></canvas>
                            <div class="absolute flex flex-col items-center justify-center">
                                <p class="text-lg font-bold text-gray-800 leading-tight">768</p>
                                <p class="text-xs text-gray-500 mt-0.5">Remaining</p>
                            </div>
                        </div>
                    </div>
                    <!-- FATS -->
                    <div class="flex flex-col items-center relative">
                        <p class="text-base font-semibold mb-3" style="color: #F59E0B;">Fats</p>
                        <div class="relative flex items-center justify-center">
                            <canvas id="fatsChart" class="w-28 h-28"></canvas>
                            <div class="absolute flex flex-col items-center justify-center">
                                <p class="text-lg font-bold text-gray-800 leading-tight">1430</p>
                                <p class="text-xs text-gray-500 mt-0.5">Remaining</p>
                            </div>
                        </div>
                    </div>
                    <!-- PROTEIN -->
                    <div class="flex flex-col items-center relative">
                        <p class="text-base font-semibold mb-3" style="color: #10B981;">Protein</p>
                        <div class="relative flex items-center justify-center">
                            <canvas id="proteinChart" class="w-28 h-28"></canvas>
                            <div class="absolute flex flex-col items-center justify-center">
                                <p class="text-lg font-bold text-gray-800 leading-tight">470</p>
                                <p class="text-xs text-gray-500 mt-0.5">Remaining</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CALORIE GOAL CARD -->
            <div class="carousel-card relative bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center w-full max-w-sm snap-start flex-shrink-0">
                <h2 class="text-lg font-semibold mb-6 text-center">Calorie Goal</h2>
                <div class="relative w-40 h-40 md:w-44 md:h-44">
                    <canvas id="calorieChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span id="caloriesRemainingText" class="text-xl font-bold text-gray-800">550</span>
                        <span class="text-sm text-gray-500">Remaining</span>
                    </div>
                </div>
                <div class="flex justify-between mt-4 w-full text-sm px-4">
                    <span>Goal: <strong id="calorieGoal">2000</strong> kcal</span>
                    <span>Consumed: <strong id="caloriesConsumedFooter">1450</strong> kcal</span>
                </div>
            </div>

        </div>

        <!-- DOT INDICATORS -->
        <div id="carouselDots" class="flex justify-center mt-4 space-x-2">
            <span class="dot w-2.5 h-2.5 bg-gray-300 rounded-full"></span>
            <span class="dot w-2.5 h-2.5 bg-gray-300 rounded-full"></span>
        </div>
    </div>

<div class="w-full max-w-4xl mx-auto flex gap-4 p-4">

  <!-- === Steps Card === -->
  <div x-data="{ open: false, dontTrack: false }" class="flex-1">
    <div
      @click="open = true"
      class="bg-white rounded-2xl shadow-md p-6 flex flex-col justify-center cursor-pointer hover:shadow-lg transition h-40">

      <div class="text-center">
        <p class="text-gray-800 font-semibold text-lg mb-1">Steps</p>
        <p class="text-gray-500 text-sm">Connect to track steps</p>
      </div>
    </div>

    <!-- Steps Modal -->
    <div
      x-show="open"
      x-transition
      class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
      <div
        @click.away="open = false"
        class="bg-white rounded-2xl p-6 w-80 max-w-sm shadow-lg space-y-4">

        <h2 class="text-lg font-semibold text-gray-800 text-center">Track Steps</h2>

        <button
          class="w-full flex items-center justify-center gap-2 bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600 transition">
          <span class="text-xl font-bold">+</span> Add Device
        </button>

        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" x-model="dontTrack" class="w-4 h-4 rounded border-gray-300">
          <span class="text-gray-700 text-sm">Don’t track steps</span>
        </label>

        <button @click="open = false" class="w-full text-center text-gray-500 hover:text-gray-700 text-sm">Cancel</button>
      </div>
    </div>
  </div>

  <!-- === Exercise Card === -->
  <div x-data="{ open: false }" class="flex-1 relative">
    <div
      class="bg-white rounded-2xl shadow-md p-6 flex flex-col justify-center cursor-pointer hover:shadow-lg transition h-40">

      <!-- Header with Exercise text and + icon -->
      <div class="flex items-center justify-between mb-2">
        <p @click="window.location.href='/diary'" class="text-gray-800 font-semibold text-lg m-0 cursor-pointer">Exercise</p>
        <button @click.stop="open = true" class="text-3xl font-extrabold text-gray-800 leading-none">+</button>
      </div>

      <!-- Card details (navigates to diary) -->
      <div class="text-center">
        <p @click="window.location.href='/diary'" class="text-gray-500 text-sm mb-1 cursor-pointer">250 kcal</p>
        <p @click="window.location.href='/diary'" class="text-gray-400 text-xs cursor-pointer">2 exercises • 1 hr</p>
      </div>
    </div>

    <!-- Exercise Modal -->
    <div
      x-show="open"
      x-transition
      class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
      <div
        @click.away="open = false"
        class="bg-white rounded-2xl p-6 w-80 max-w-sm shadow-lg space-y-4">

        <h2 class="text-lg font-semibold text-gray-800 text-center">Exercises</h2>

        <!-- Exercise Choices -->
        <div class="flex flex-col gap-3">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="exerciseType" value="cardiovascular" class="w-4 h-4 text-green-500">
            <span class="text-gray-800 font-medium">Cardiovascular</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="exerciseType" value="strength" class="w-4 h-4 text-yellow-500">
            <span class="text-gray-800 font-medium">Strength</span>
          </label>
        </div>

        <button @click="open = false" class="w-full text-center text-gray-500 hover:text-gray-700 text-sm">Cancel</button>
      </div>
    </div>
  </div>

</div>









    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Logging Progress Arc
        new Chart(document.getElementById("curvedProgressArc"), {
            type: "doughnut",
            data: { datasets: [{ data: [70, 30], backgroundColor: ["#1C7C6E", "#F1F5F9"], borderWidth: 0, cutout: "85%" }] },
            options: { rotation: 270, circumference: 180, plugins: { legend: { display: false }, tooltip: { enabled: false } }, responsive: true, maintainAspectRatio: false }
        });

        // Macro charts
        function createMacroChart(id, color, value) {
            new Chart(document.getElementById(id), {
                type: "doughnut",
                data: { datasets: [{ data: [value, 100 - value], backgroundColor: [color, "#F3F4F6"], cutout: "70%" }] },
                options: { plugins: { legend: { display: false } }, rotation: -90, circumference: 360, responsive: true, maintainAspectRatio: false }
            });
        }
        createMacroChart("carbsChart", "#3B82F6", 70);
        createMacroChart("fatsChart", "#F59E0B", 40);
        createMacroChart("proteinChart", "#10B981", 80);
        createMacroChart("calorieChart", "#1C7C6E", Math.round(1450 / 2000 * 100));

        document.getElementById("caloriesRemainingText").innerText = 2000 - 1450;
        document.getElementById("caloriesConsumedFooter").innerText = 1450;

        // Carousel animation + dots
        const carousel = document.getElementById('cardCarousel');
        const cards = carousel.querySelectorAll('.carousel-card');
        const dots = document.querySelectorAll('#carouselDots .dot');

        function updateActiveCard() {
            const carouselCenter = carousel.scrollLeft + carousel.offsetWidth / 2;
            cards.forEach((card, index) => {
                const cardCenter = card.offsetLeft + card.offsetWidth / 2;
                const distance = Math.abs(carouselCenter - cardCenter);
                const scale = Math.max(0.9, 1 - distance / 800);
                card.style.transform = `scale(${scale})`;
                if (distance < card.offsetWidth / 2) {
                    dots.forEach(dot => dot.classList.remove('active'));
                    dots[index].classList.add('active');
                }
            });
        }
        carousel.addEventListener('scroll', updateActiveCard);
        window.addEventListener('resize', updateActiveCard);
        updateActiveCard();
    </script>

    <!-- ===== STYLES ===== -->
    <style>
        .carousel { scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; overflow-x: auto; gap: 1rem; padding: 1rem 0; }
        .carousel::-webkit-scrollbar { display: none; }
        .carousel-card { scroll-snap-align: start; transition: transform 0.3s ease, box-shadow 0.3s ease; border-radius: 1rem; }
        .carousel-card:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        canvas { width: 100% !important; height: 100% !important; }
        .dot { width: 6px; height: 6px; border-radius: 50%; background-color: #D1D5DB; transition: all 0.3s ease; }
        .dot.active { width: 8px; height: 8px; background-color: #1C7C6E; }
    </style>
</div>



