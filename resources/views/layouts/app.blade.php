<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        /* Apple-like aesthetic */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", Roboto, sans-serif;
            background: #f8f9fb;
            color: #1c1c1e;
            margin: 0;
            padding-bottom: 80px; /* space for navbar */
        }

        /* Navbar styling */
        .navbar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 70px;
            border-top: 1px solid #e2e2e2;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }

        .navbar a {
            text-decoration: none;
            color: #8e8e93;
            font-size: 0.85rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
        }

        .navbar a.active {
            color: #007aff;
        }

        .navbar a svg {
            width: 24px;
            height: 24px;
            margin-bottom: 2px;
        }

        /* Carousel section */
        .carousel {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 16px;
            padding: 10px;
        }

        .carousel::-webkit-scrollbar {
            display: none;
        }

        .carousel-item {
            min-width: 80%;
            flex: none;
            scroll-snap-align: start;
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .carousel-item:hover {
            transform: scale(1.02);
        }

        main {
            padding: 20px;
        }
    </style>
</head>
<body>

    <main>
        {{ $slot }}
    </main>

    <!-- ✅ Apple-style Bottom Navbar -->
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-home">
                <path d="M3 9.5 12 3l9 6.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('diary') }}" class="{{ request()->routeIs('diary') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M4 4h16v17H6.5A2.5 2.5 0 0 1 4 18.5Z"/>
            </svg>
            Diary
        </a>

        <a href="{{ route('add-meal') }}" class="add-button">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle"
                 style="width: 42px; height: 42px; color: #007aff;">
                <circle cx="12" cy="12" r="10"/>
                <path d="M8 12h8M12 8v8"/>
            </svg>
        </a>

        <a href="{{ route('progress') }}" class="{{ request()->routeIs('progress') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart">
                <path d="M12 20V10M18 20V4M6 20v-4"/>
            </svg>
            Progress
        </a>

        <a href="{{ route('more') }}" class="{{ request()->routeIs('more') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-more-horizontal">
                <circle cx="6" cy="12" r="1"/>
                <circle cx="12" cy="12" r="1"/>
                <circle cx="18" cy="12" r="1"/>
            </svg>
            More
        </a>
    </nav>

    @livewireScripts
</body>
</html>
