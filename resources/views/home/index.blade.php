@extends('layouts.app')

@section('title', 'Asosiy sahifa')

@section('content')

    <!-- Hero Section -->
    <section class="pt-24 pb-16 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-secondary leading-tight mb-6">
                        Tanangizni <span class="text-primary">O'zgartiring</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8">
                        Professional trenerlar va zamonaviy jihozlar bilan maqsadingizga erishing. 
                        FitLife bilan sog'lom hayotni boshlang!
                    </p>
                    <div class="flex flex-wrap gap-4 mb-12">
                        <a href="/contact" class="bg-primary text-white px-8 py-4 rounded-full font-semibold hover:bg-primary-dark transition duration-300 transform hover:-translate-y-1 shadow-lg">
                            Hoziroq boshlang
                        </a>
                        <a href="/about" class="border-2 border-secondary text-secondary px-8 py-4 rounded-full font-semibold hover:bg-secondary hover:text-white transition duration-300 transform hover:-translate-y-1">
                            Ko'proq bilish
                        </a>
                    </div>
                    <div class="flex gap-12">
                        <div>
                            <h3 class="text-4xl font-extrabold text-primary">10+</h3>
                            <p class="text-gray-600">Yillik tajriba</p>
                        </div>
                        <div>
                            <h3 class="text-4xl font-extrabold text-primary">5000+</h3>
                            <p class="text-gray-600">Mamnun mijozlar</p>
                        </div>
                        <div>
                            <h3 class="text-4xl font-extrabold text-primary">50+</h3>
                            <p class="text-gray-600">Professional trenerlar</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                         alt="Fitness trener" 
                         class="rounded-2xl shadow-2xl w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-secondary mb-4">Bizning <span class="text-primary">Xizmatlar</span></h2>
                <p class="text-gray-600 text-lg">Siz uchun eng yaxshi xizmatlarni taklif qilamiz</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 text-center">
                    <div class="text-primary text-5xl mb-6">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary mb-4">Shaxsiy Trenirovka</h3>
                    <p class="text-gray-600">Professional trener bilan individual mashg'ulotlar. Sizning maqsadingizga mos dastur tuzamiz.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 text-center">
                    <div class="text-primary text-5xl mb-6">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary mb-4">Guruhli Mashg'ulotlar</h3>
                    <p class="text-gray-600">Yoga, aerobika, zumba va boshqa guruhli darslar. Motivatsiya va energiya!</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 text-center">
                    <div class="text-primary text-5xl mb-6">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary mb-4">Dieta Rejalashtirish</h3>
                    <p class="text-gray-600">Professional dietologlar tomonidan shaxsiy ovqatlanish rejasi. Sog'lom ovqatlanish san'ati.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 text-center">
                    <div class="text-primary text-5xl mb-6">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary mb-4">Kardio Zona</h3>
                    <p class="text-gray-600">Zamonaviy kardio jihozlar: yugurish yo'laklari, velosipedlar, elliptik trenajyorlar.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-secondary mb-4">A'zolik <span class="text-primary">Narxlari</span></h2>
                <p class="text-gray-600 text-lg">O'zingizga mos paketni tanlang</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Basic Plan -->
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h3 class="text-2xl font-bold text-secondary mb-4">Boshlang'ich</h3>
                    <div class="text-4xl font-extrabold text-primary mb-6">
                        149,000<span class="text-lg text-gray-500 font-normal">/oy</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Sport zalga to'liq kirish
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Kardio zona
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> 1 marta bepul trening
                        </li>
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-times text-red-500 mr-3"></i> Shaxsiy trener
                        </li>
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-times text-red-500 mr-3"></i> Dieta rejasi
                        </li>
                    </ul>
                    <a href="/contact" class="block text-center border-2 border-primary text-primary px-6 py-3 rounded-full font-semibold hover:bg-primary hover:text-white transition duration-300">
                        Tanlash
                    </a>
                </div>
                
                <!-- Professional Plan -->
                <div class="bg-primary text-white p-8 rounded-2xl shadow-2xl transform scale-105 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-yellow-400 text-gray-900 px-6 py-1 rounded-full text-sm font-bold">
                        Eng mashhur
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Professional</h3>
                    <div class="text-4xl font-extrabold mb-6">
                        249,000<span class="text-lg font-normal">/oy</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check mr-3"></i> Sport zalga to'liq kirish
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check mr-3"></i> Kardio zona
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check mr-3"></i> 4 marta bepul trening
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check mr-3"></i> Shaxsiy trener (2/sessiya)
                        </li>
                        <li class="flex items-center opacity-50">
                            <i class="fas fa-times mr-3"></i> Dieta rejasi
                        </li>
                    </ul>
                    <a href="/contact" class="block text-center bg-white text-primary px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition duration-300">
                        Tanlash
                    </a>
                </div>
                
                <!-- VIP Plan -->
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
                    <h3 class="text-2xl font-bold text-secondary mb-4">VIP</h3>
                    <div class="text-4xl font-extrabold text-primary mb-6">
                        399,000<span class="text-lg text-gray-500 font-normal">/oy</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Sport zalga to'liq kirish
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Kardio zona
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Cheksiz treninglar
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Shaxsiy trener
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check text-green-500 mr-3"></i> Shaxsiy dieta rejasi
                        </li>
                    </ul>
                    <a href="/contact" class="block text-center border-2 border-primary text-primary px-6 py-3 rounded-full font-semibold hover:bg-primary hover:text-white transition duration-300">
                        Tanlash
                    </a>
                </div>
            </div>
        </div>
    </section>

 @endsection