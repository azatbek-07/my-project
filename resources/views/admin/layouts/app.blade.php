<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - FitLife</title>
    
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    @if (!file_exists(public_path('hot')) && !file_exists(public_path('build/manifest.json')))
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ff6b35',
                        'primary-dark': '#e55a2b',
                        secondary: '#2c3e50',
                    }
                }
            }
        }
    </script>
    @endif
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-secondary text-white fixed h-full z-30">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 text-2xl font-bold">
                    <i class="fas fa-dumbbell text-primary text-3xl"></i>
                    <span>Fit<span class="text-primary">Life</span></span>
                </a>
                <p class="text-gray-400 text-sm mt-1">Admin Panel</p>
            </div>

            <!-- Admin Info -->
            <div class="p-4 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                        <i class="fas fa-user-shield text-white"></i>
                    </div>
                    <div>
                        <p class="font-semibold">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-gray-400 text-xs">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-2 overflow-y-auto" style="height: calc(100vh - 250px);">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-700' }} rounded-lg transition">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.trainers') }}" 
                   class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.trainers*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-700' }} rounded-lg transition">
                    <i class="fas fa-chalkboard-teacher w-5"></i>
                    <span>Trenerlar</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-700 absolute bottom-0 w-64 bg-secondary">
                <form action="{{ route('logout') }}" method="POST" id="logout-form" class="hidden">
                    @csrf
                </form>
                <a href="#" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-red-500 rounded-lg transition w-full">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Chiqish</span>
                </a>
            </div>
        </div>

        <!-- Mobile sidebar toggle -->
        <button id="sidebarToggle" class="fixed top-4 left-4 z-40 md:hidden bg-secondary text-white w-10 h-10 rounded-lg flex items-center justify-center">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Overlay for mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden" onclick="toggleSidebar()"></div>

        <!-- Main Content -->
        <div class="md:ml-64 flex-1 flex flex-col min-h-screen overflow-auto">
            @yield('content')
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        const sidebar = document.querySelector('.w-64');
        const overlay = document.getElementById('sidebarOverlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        document.getElementById('sidebarToggle').addEventListener('click', toggleSidebar);
    </script>
</body>

</html>