<div class="flex flex-col px-4 pt-4 pb-24 bg-gray-50 min-h-screen">
    <h1 class="text-xl font-semibold mb-2">Diary</h1>
    <p class="text-gray-500 mb-4">{{ now()->format('l, F j') }}</p>

    @php
        $mealsByType = \App\Models\Meal::with('food')->whereDate('date', now())->get()->groupBy('meal_type');
    @endphp

    @foreach(['Breakfast','Lunch','Dinner','Snacks'] as $mealType)
        <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <h2 class="font-semibold text-gray-800">{{ $mealType }}</h2>
                <a href="{{ route('add-meal') }}" class="text-blue-500 text-sm font-medium">+ Add Food</a>
            </div>
            @if(isset($mealsByType[$mealType]))
                @foreach($mealsByType[$mealType] as $meal)
                    <div class="bg-white p-4 rounded-xl shadow-sm mb-2 flex justify-between items-center">
                        <span>{{ $meal->food->name }}</span>
                        <span>{{ $meal->food->calories }} kcal</span>
                    </div>
                @endforeach
            @else
                <p class="text-gray-400 italic text-sm">No meals logged</p>
            @endif
        </div>
    @endforeach
</div>
