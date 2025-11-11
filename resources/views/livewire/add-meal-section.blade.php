<div class="min-h-screen flex flex-col items-center bg-gray-50 p-6">

    <input type="text" wire:model.debounce.300ms="search"
           placeholder="Search food..."
           class="w-full max-w-md px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"/>

    <div class="w-full max-w-md mt-5">
        @if($foods->count())
            <div class="bg-white rounded-2xl shadow divide-y divide-gray-200">
                @foreach($foods as $food)
                    <div class="flex justify-between items-center px-5 py-4 hover:bg-gray-50 cursor-pointer">
                        <div class="flex flex-col">
                            <span class="font-semibold">{{ $food->name }}</span>
                            <span class="text-gray-500 text-sm mt-1">
                                P: {{ $food->protein }}g • C: {{ $food->carbs }}g • F: {{ $food->fat }}g • {{ $food->calories }} kcal
                            </span>
                        </div>
                        <button wire:click.stop="selectFood({{ $food->id }})"
                                class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-600 transition text-xl font-bold">
                            +
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            @if($search)
                <p class="mt-3 text-gray-400 text-center">No foods found.</p>
            @endif
        @endif
    </div>

</div>
