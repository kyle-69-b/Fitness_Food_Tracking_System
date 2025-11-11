<div class="p-6 bg-white rounded-3xl shadow-lg max-w-4xl mx-auto border border-green-100 mt-8">
    <h2 class="text-3xl font-bold text-green-700 mb-4 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
        </svg>
        Detailed Report
    </h2>

    <p class="text-gray-500 mb-6">View your complete progress logs and history.</p>

    <table class="min-w-full bg-white border border-green-100 rounded-xl shadow-sm overflow-hidden">
        <thead class="bg-green-100 text-green-800">
            <tr>
                <th class="py-3 px-4 text-left">Date</th>
                <th class="py-3 px-4 text-left">Steps</th>
                <th class="py-3 px-4 text-left">Calories Burned</th>
                <th class="py-3 px-4 text-left">Weight</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr class="border-b hover:bg-green-50 transition">
                    <td class="py-3 px-4">{{ $report->date }}</td>
                    <td class="py-3 px-4">{{ $report->steps }}</td>
                    <td class="py-3 px-4">{{ $report->calories_burned }}</td>
                    <td class="py-3 px-4">{{ $report->weight }} kg</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="flex justify-center mt-8">
        <a href="{{ url('/progress') }}" class="bg-green-600 hover:bg-green-700 text-black font-semibold py-2 px-8 rounded-full shadow-md flex items-center gap-2 transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Progress
        </a>
    </div>
</div>
