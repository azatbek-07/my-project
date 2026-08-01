@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="ml-64 flex-1 flex items-center justify-center min-h-screen">
        <div class="text-center">
            <!-- Ikonka -->
            <div class="w-28 h-28 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-lg transform hover:scale-105 transition duration-300">
                <i class="fas fa-dumbbell text-white text-5xl"></i>
            </div>
            
            <!-- Sarlavha -->
            <h1 class="text-5xl font-bold text-secondary mb-4">
                Xush kelibsiz!
            </h1>
            
            <!-- Admin ismi -->
            <p class="text-2xl text-primary font-semibold mb-3">
                {{ Auth::user()->name }}
            </p>
            
            <!-- Tavsif -->
            <p class="text-gray-500 text-lg mb-8">
                FitLife admin paneliga xush kelibsiz
            </p>
            
            <!-- Tezkor harakatlar -->
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#" class="px-6 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-dark transition duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-users mr-2"></i>Foydalanuvchilar
                </a>
                <a href="#" class="px-6 py-3 bg-secondary text-white rounded-lg font-semibold hover:bg-gray-700 transition duration-300 shadow-md hover:shadow-lg">
                    <i class="fas fa-chart-bar mr-2"></i>Hisobotlar
                </a>
            </div>
        </div>
    </div>
@endsection