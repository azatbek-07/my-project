@extends('layouts.app')

@section('title', 'Register')

@section('content')



<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
        <!-- Sarlavha -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center">
                    <i class="fas fa-user-plus text-white text-2xl"></i>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-secondary">Ro'yxatdan o'tish</h2>
            <p class="text-gray-500 mt-2">Yangi hisob yarating</p>
        </div>

        <!-- Xatolik xabarlari -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2 mt-0.5"></i>
                    <div>
                        <p class="text-red-700 text-sm font-semibold mb-1">Iltimos, xatoliklarni to'g'irlang:</p>
                        <ul class="list-disc list-inside text-red-600 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Register Form -->
        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Ism -->
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-user text-primary mr-2"></i>To'liq ism
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus
                        placeholder="Ismingizni kiriting"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 @error('name') border-red-500 @enderror"
                    >
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-envelope text-primary mr-2"></i>Email
                </label>
                <div class="relative">
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}" 
                        required
                        placeholder="sizning@email.uz"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 @error('email') border-red-500 @enderror"
                    >
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            
            <!-- Parol -->
            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-lock text-primary mr-2"></i>Parol
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        required
                        placeholder="Kamida 8 ta belgi"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 @error('password') border-red-500 @enderror"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword('password', 'toggleIcon1')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    >
                        <i class="fas fa-eye" id="toggleIcon1"></i>
                    </button>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Parol kuchi indikatori -->
                <div class="mt-2 flex gap-1" id="passwordStrength">
                    <div class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                    <div class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                    <div class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                    <div class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="passwordMessage"></p>
            </div>

            <!-- Parolni tasdiqlash -->
            <div>
                <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-lock text-primary mr-2"></i>Parolni tasdiqlang
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        required
                        placeholder="Parolni qayta kiriting"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword('password_confirmation', 'toggleIcon2')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    >
                        <i class="fas fa-eye" id="toggleIcon2"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="confirmMessage"></p>
            </div>

            

            <!-- Ro'yxatdan o'tish tugmasi -->
            <button 
                type="submit"
                class="w-full bg-primary text-white py-3 rounded-lg font-bold text-lg hover:bg-primary-dark transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
            >
                <i class="fas fa-user-check mr-2"></i>Ro'yxatdan o'tish
            </button>
        </form>

       

        

        <!-- Kirish havolasi -->
        <p class="text-center text-gray-600 mt-6">
            Hisobingiz bormi? 
            <a href="{{ route('login') }}" class="text-primary font-bold hover:text-primary-dark transition duration-300">
                Kirish
            </a>
        </p>
    </div>
</div>

<script>
    // Parolni ko'rsatish/yashirish funksiyasi
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Parol kuchini tekshirish
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBars = document.querySelectorAll('#passwordStrength div');
        const message = document.getElementById('passwordMessage');
        
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]+/)) strength++;
        if (password.match(/[A-Z]+/)) strength++;
        if (password.match(/[0-9]+/)) strength++;
        if (password.match(/[!@#$%^&*(),.?":{}|<>]+/)) strength++;
        
        strengthBars.forEach((bar, index) => {
            bar.classList.remove('bg-gray-200', 'bg-red-500', 'bg-yellow-500', 'bg-green-500');
            if (index < strength) {
                if (strength <= 2) bar.classList.add('bg-red-500');
                else if (strength <= 3) bar.classList.add('bg-yellow-500');
                else bar.classList.add('bg-green-500');
            } else {
                bar.classList.add('bg-gray-200');
            }
        });
        
        if (strength === 0) message.textContent = '';
        else if (strength <= 2) message.textContent = 'Kuchsiz parol';
        else if (strength <= 3) message.textContent = 'O\'rtacha parol';
        else if (strength <= 4) message.textContent = 'Kuchli parol';
        else message.textContent = 'Juda kuchli parol';
    });

    // Parollar mosligini tekshirish
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;
        const message = document.getElementById('confirmMessage');
        
        if (confirmPassword === '') {
            message.textContent = '';
            this.classList.remove('border-green-500', 'border-red-500');
        } else if (password === confirmPassword) {
            message.textContent = '✓ Parollar mos';
            message.classList.add('text-green-500');
            message.classList.remove('text-red-500');
            this.classList.add('border-green-500');
            this.classList.remove('border-red-500');
        } else {
            message.textContent = '✗ Parollar mos emas';
            message.classList.add('text-red-500');
            message.classList.remove('text-green-500');
            this.classList.add('border-red-500');
            this.classList.remove('border-green-500');
        }
    });
</script>

@endsection