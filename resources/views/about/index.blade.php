@extends('layouts.app')

@section('title', 'Biz haqimizda')

@section('content')

    <!-- About Hero -->
    <section class="pt-24 pb-16 bg-gradient-to-br from-primary to-primary-dark text-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-extrabold mb-4">Biz <span class="text-yellow-300">Haqimizda</span></h1>
            <p class="text-xl">FitLife - bu nafaqat sport zali, balki hayot tarzingizni o'zgartiruvchi joy</p>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-secondary mb-6">Bizning <span class="text-primary">Hikoyamiz</span>
                    </h2>
                    <p class="text-gray-600 mb-4">FitLife 2014 yilda Toshkent shahrida tashkil etilgan. O'shandan beri biz
                        minglab odamlarga o'z maqsadlariga erishishda yordam berdik.</p>
                    <p class="text-gray-600 mb-6">Bizning markazimizda eng zamonaviy jihozlar, professional trenerlar va
                        do'stona muhit mavjud. Har bir mijozga individual yondashuv - bizning asosiy tamoyilimiz.</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Professional jamoa</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Zamonaviy jihozlar</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Qulay joylashuv</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="text-gray-700">Moslashuvchan grafik</span>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1534258936925-c58bed479fcb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                        alt="Fitness zal" class="rounded-2xl shadow-2xl w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">

            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-secondary mb-4">
                    Bizning <span class="text-primary">Jamoa</span>
                </h2>

                <p class="text-gray-600 text-lg">
                    Sizga yordam berishga tayyor professional trenerlar
                </p>
            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

                @foreach ($team as $member)

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                                hover:shadow-2xl transition duration-300">

                        <img src="{{ filter_var($member->image, FILTER_VALIDATE_URL) ? $member->image : asset('storage/' . $member->image) }}"
                            alt="{{ $member->name }}" class="w-full h-64 object-cover">


                        <div class="p-6 text-center">

                            <h3 class="text-xl font-bold text-secondary">
                                {{ $member->name }}
                            </h3>

                            <p class="text-primary font-semibold mb-2">
                                {{ $member->position }}
                            </p>

                            <p class="text-gray-500 text-sm mb-4">
                                {{ $member->experience }}
                            </p>

                            <div class="flex justify-center space-x-4">

                                <a href="#" class="text-gray-400 hover:text-primary transition duration-300">
                                    <i class="fab fa-instagram text-xl"></i>
                                </a>

                                <a href="#" class="text-gray-400 hover:text-primary transition duration-300">
                                    <i class="fab fa-telegram-plane text-xl"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <i class="fas fa-users text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">5,000+</h3>
                    <p class="text-lg">Mamnun mijozlar</p>
                </div>
                <div>
                    <i class="fas fa-award text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">10+</h3>
                    <p class="text-lg">Yillik tajriba</p>
                </div>
                <div>
                    <i class="fas fa-dumbbell text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">100+</h3>
                    <p class="text-lg">Jihoz turlari</p>
                </div>
                <div>
                    <i class="fas fa-trophy text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">50+</h3>
                    <p class="text-lg">Mukofotlar</p>
                </div>
            </div>
        </div>
    </section>

@endsection