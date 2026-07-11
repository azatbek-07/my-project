<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FitLife')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
</head>

<body class="font-sans">
   <!-- Navigation -->
<nav class="bg-white shadow-lg fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">

            <a href="{{ route('home') }}" class="flex items-center space-x-2 text-2xl font-bold text-secondary">
                <i class="fas fa-dumbbell text-primary text-3xl"></i>
                <span>Fit<span class="text-primary">Life</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">

                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : 'text-gray-700 hover:text-primary font-semibold transition duration-300' }}">
                    Bosh sahifa
                </a>

                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : 'text-gray-700 hover:text-primary font-semibold transition duration-300' }}">
                    Biz haqimizda
                </a>

                <a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : 'text-gray-700 hover:text-primary font-semibold transition duration-300' }}">
                    Aloqa
                </a>

            </div>

            <!-- Mobile Button -->
            <button id="menuBtn" class="md:hidden text-secondary text-2xl">
                <i class="fas fa-bars"></i>
            </button>

        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4">

            <a href="{{ route('home') }}"
                class="block py-2 {{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary font-semibold' }}">
                Bosh sahifa
            </a>

            <a href="{{ route('about') }}"
                class="block py-2 {{ request()->routeIs('about') ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary font-semibold' }}">
                Biz haqimizda
            </a>

            <a href="{{ route('contact') }}"
                class="block py-2 {{ request()->routeIs('contact') ? 'text-primary font-semibold' : 'text-gray-700 hover:text-primary font-semibold' }}">
                Aloqa
            </a>

        </div>
    </div>
</nav>


    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">
                        <i class="fas fa-dumbbell text-primary"></i> Fit<span class="text-primary">Life</span>
                    </h3>
                    <p class="text-gray-300 mb-4">Professional fitness markazi. 10 yildan ortiq tajriba bilan sizning
                        sog'ligingiz uchun xizmat qilamiz.</p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition duration-300">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition duration-300">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Tezkor havolalar</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-300 hover:text-primary transition duration-300">Bosh sahifa</a>
                        </li>
                        <li><a href="/about" class="text-gray-300 hover:text-primary transition duration-300">Biz
                                haqimizda</a></li>
                        <li><a href="/contact"
                                class="text-gray-300 hover:text-primary transition duration-300">Aloqa</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Ish vaqti</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>Dushanba - Juma: 06:00 - 23:00</li>
                        <li>Shanba: 07:00 - 22:00</li>
                        <li>Yakshanba: 08:00 - 20:00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
                <p>&copy; 2024 FitLife. Barcha huquqlar himoyalangan.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>