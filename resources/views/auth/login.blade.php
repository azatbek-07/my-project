@extends('layouts.app')

@section('title', 'Kirish')

@section('content')



<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
        <!-- Sarlavha -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center">
                    <i class="fas fa-dumbbell text-white text-2xl"></i>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-secondary">Xush kelibsiz!</h2>
            <p class="text-gray-500 mt-2">Hisobingizga kiring</p>
        </div>

        <!-- Xatolik xabarlari -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    <p class="text-red-700 text-sm">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </p>
                </div>
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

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
                        autofocus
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
                        placeholder="••••••••"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 @error('password') border-red-500 @enderror"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword()"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    >
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Eslab qolish va parolni unutish -->
            <div class="flex items-center justify-between">
                <label class="flex items-center text-gray-600 hover:text-gray-800 cursor-pointer">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary"
                    >
                    <span class="ml-2 text-sm">Eslab qolish</span>
                </label>
                <a href="" class="text-sm text-primary hover:text-primary-dark font-semibold transition duration-300">
                    Parolni unutdingizmi?
                </a>
            </div>

            <!-- Kirish tugmasi -->
            <button 
                type="submit"
                class="w-full bg-primary text-white py-3 rounded-lg font-bold text-lg hover:bg-primary-dark transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Kirish
            </button>
        </form>

        

        

        <!-- Ro'yxatdan o'tish havolasi -->
        <p class="text-center text-gray-600 mt-6">
            Hisobingiz yo'qmi? 
            <a href="{{ route('register') }}" class="text-primary font-bold hover:text-primary-dark transition duration-300">
                Ro'yxatdan o'tish
            </a>
        </p>
    </div>
</div>

<script>
    // Parolni ko'rsatish/yashirish funksiyasi
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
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
</script>


@endsection