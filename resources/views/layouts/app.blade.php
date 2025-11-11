<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriQuest Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <!-- ✅ Include Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== Base Design with Poppins ===== */
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            color: #1c1c1e;
            margin: 0;
            padding-bottom: 90px; /* space for navbar */
            overflow-x: hidden;
        }

        main {
            padding: 1rem;
            display: flex;
            justify-content: center;
        }

        .content-container {
            width: 100%;
            max-width: 420px; /* fits most mobile screens */
        }

        /* ===== Navbar ===== */
        .navbar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 70px;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            z-index: 50;
        }

        .navbar a {
            text-decoration: none;
            color: #9ca3af;
            font-size: 0.75rem;
            font-weight: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
        }

        .navbar a svg {
            width: 24px;
            height: 24px;
            margin-bottom: 2px;
        }

        .navbar a.active {
            color: #1C7C6E; /* ✅ NutriQuest Green */
        }

        .navbar a.active svg {
            color: #1C7C6E;
        }

        /* ===== Add Meal Button (Floating Style like MyFitnessPal) ===== */
        .add-button {
            position: relative;
            top: -15px; /* lifts the button slightly above the navbar */
            background: white;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .add-button svg {
            width: 200px; /* Bigger icon size */
            height: 200px;
            color: #1C7C6E;
            transition: all 0.3s ease;
        }

        .add-button:hover svg {
            transform: scale(1.15);
            color: #145c53;
        }

        @media (max-width: 400px) {
            .add-button svg {
                width: 70px;
                height: 70px;
            }
        }

        /* ===== Carousel (Optional Section) ===== */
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
            min-width: 85%;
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

        /* ===== Chart Responsiveness ===== */
        canvas {
            width: 100% !important;
            height: auto !important;
            max-height: 200px;
        }

        @media (max-width: 400px) {
            .navbar {
                height: 65px;
            }
            .navbar a svg {
                width: 22px;
                height: 22px;
            }
            .add-button svg {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>

<body>
    <main>
        <div class="content-container">
            {{ $slot }}
        </div>
    </main>

    <!-- ✅ Mobile Bottom Navbar -->
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9.5 12 3l9 6.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('diary') }}" class="{{ request()->routeIs('diary') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M4 4h16v17H6.5A2.5 2.5 0 0 1 4 18.5Z"/>
            </svg>
            Diary
        </a>

        <a href="{{ route('add-meal') }}" class="add-button">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M8 12h8M12 8v8"/>
            </svg>
        </a>

        <a href="{{ route('progress') }}" class="{{ request()->routeIs('progress') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20V10M18 20V4M6 20v-4"/>
            </svg>
            Progress
        </a>

        <a href="{{ route('more') }}" class="{{ request()->routeIs('more') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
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
