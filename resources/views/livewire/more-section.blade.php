<div class="p-6 bg-white rounded-2xl shadow-lg max-w-md mx-auto">

    @if($currentView == '')
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-6">More</h2>

        <ul class="space-y-4">
            <li class="flex justify-between items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 cursor-pointer transition-all shadow-sm" wire:click="open('profile')">
                <span class="text-gray-700 font-medium">Profile</span>
                <span class="text-gray-400">›</span>
            </li>

            <li class="flex justify-between items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 cursor-pointer transition-all shadow-sm" wire:click="open('settings')">
                <span class="text-gray-700 font-medium">Settings</span>
                <span class="text-gray-400">›</span>
            </li>

            <li class="flex justify-between items-center p-4 bg-yellow-50 rounded-xl hover:bg-yellow-100 cursor-pointer transition-all shadow-sm" wire:click="open('reminders')">
                <span class="text-gray-700 font-medium">Reminders</span>
                <span class="text-gray-400">›</span>
            </li>

            <li class="flex justify-between items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 cursor-pointer transition-all shadow-sm" wire:click="open('privacy')">
                <span class="text-gray-700 font-medium">Privacy</span>
                <span class="text-gray-400">›</span>
            </li>

            <li class="flex justify-between items-center p-4 bg-red-50 rounded-xl hover:bg-red-100 cursor-pointer transition-all shadow-sm" wire:click="open('logout')">
                <span class="text-red-500 font-semibold">Log Out</span>
                <span class="text-gray-400">›</span>
            </li>
        </ul>

    @elseif($currentView == 'profile')
        <h2 class="text-2xl font-bold mb-4">Edit Profile</h2>

        @if (session()->has('message'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <div class="space-y-3">
            <!-- Bind directly to user properties -->
            <input type="text" class="w-full p-2 border rounded" wire:model.defer="user.name" placeholder="Name">
            <input type="email" class="w-full p-2 border rounded" wire:model.defer="user.email" placeholder="Email">

            <div class="flex space-x-3">
                <!-- No parameters needed -->
                <button class="bg-green-500 text-white px-4 py-2 rounded" wire:click="updateProfile">Save</button>
                <button class="bg-gray-300 px-4 py-2 rounded" wire:click="$set('currentView','')">Back</button>
            </div>
        </div>

    @elseif($currentView == 'settings')
        <h2 class="text-2xl font-bold mb-4">Settings</h2>
        <p>Settings page content goes here...</p>
        <button class="bg-gray-300 px-4 py-2 rounded mt-3" wire:click="$set('currentView','')">Back</button>

    @elseif($currentView == 'reminders')
        <h2 class="text-2xl font-bold mb-4">Reminders</h2>
        <p>Reminders page content goes here...</p>
        <button class="bg-gray-300 px-4 py-2 rounded mt-3" wire:click="$set('currentView','')">Back</button>

    @elseif($currentView == 'privacy')
        <h2 class="text-2xl font-bold mb-4">Privacy</h2>
        <p>Privacy settings content goes here...</p>
        <button class="bg-gray-300 px-4 py-2 rounded mt-3" wire:click="$set('currentView','')">Back</button>

    @elseif($currentView == 'logout')
        <h2 class="text-2xl font-bold mb-4 text-red-600">Are you sure you want to log out?</h2>
        <div class="flex space-x-3">
            <a href="{{ route('logout') }}" class="bg-red-500 text-white px-4 py-2 rounded">Log Out</a>
            <button class="bg-gray-300 px-4 py-2 rounded" wire:click="$set('currentView','')">Cancel</button>
        </div>
    @endif

</div>
