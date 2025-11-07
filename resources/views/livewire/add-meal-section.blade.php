<div class="flex flex-col items-center justify-start min-h-screen bg-gray-50 text-gray-800 px-4 pt-6 pb-24">

    {{-- Header --}}
    <h2 class="text-2xl font-semibold mb-1">🍽 Log Food</h2>
    <p class="text-gray-500 mb-4">Track what you eat today</p>

    {{-- Add Meal Form --}}
    <div class="bg-white w-full max-w-md rounded-2xl shadow-md p-5 mb-6">
        <form wire:submit.prevent="addFood" class="flex flex-col space-y-3">
            <div>
                <input wire:model="mealName" type="text" placeholder="Food name (e.g. Apple)"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />
            </div>
            <div>
                <input wire:model="calories" type="number" placeholder="Calories (e.g. 95)"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />
            </div>
            <button type="submit"
                class="w-full bg-blue-500 text-white rounded-xl py-2 font-semibold hover:bg-blue-600 transition">+ Add Meal</button>
        </form>
    </div>

    {{-- Logged Foods Carousel --}}
    @if(!empty($foodList))
        <div x-data="{ scroll: 0 }" class="w-full max-w-md overflow-x-auto no-scrollbar" x-on:wheel.prevent="$el.scrollLeft += $event.deltaY">
            <div class="flex space-x-4 transition-transform duration-300" style="scroll-snap-type: x mandatory;">
                @foreach ($foodList as $index => $food)
                    <div class="min-w-[180px] bg-white rounded-2xl shadow-md p-4 flex-shrink-0 scroll-snap-align-start">
                        <h3 class="font-semibold text-lg">{{ $food['meal'] }}</h3>
                        <p class="text-gray-500 text-sm">{{ $food['calories'] }} kcal</p>
                        <button wire:click="removeFood({{ $index }})"
                            class="mt-2 text-red-500 text-sm hover:text-red-600 transition">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <p class="text-gray-400 italic mt-6">No foods logged yet</p>
    @endif

</div>
