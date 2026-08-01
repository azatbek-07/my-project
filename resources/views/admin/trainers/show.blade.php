@extends('admin.layouts.app')

@section('title', $trainer->name)

@section('content')
    <div class="flex-1 overflow-auto">
        <!-- Top bar -->
        <div class="bg-white shadow-sm p-4 sticky top-0 z-20">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.trainers') }}" class="text-gray-500 hover:text-primary transition">
                        <i class="fas fa-arrow-left mr-2"></i>Orqaga
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-secondary">Trener ma'lumotlari</h1>
                        <p class="text-gray-500 text-sm">{{ $trainer->name }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.trainers.edit', $trainer->id) }}"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-600 transition duration-300">
                        <i class="fas fa-edit mr-2"></i>Tahrirlash
                    </a>
                    <form action="{{ route('admin.trainers.destroy', $trainer->id) }}" method="POST"
                        onsubmit="return confirm('Haqiqatan ham o\'chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-600 transition duration-300">
                            <i class="fas fa-trash mr-2"></i>O'chirish
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ma'lumotlar -->
        <div class="p-6">
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm p-8">
                    <!-- Rasm -->
                    <div class="text-center mb-8">
                        <img src="{{ filter_var($trainer->image, FILTER_VALIDATE_URL) ? $trainer->image : asset('storage/' . $trainer->image) }}"
                            alt="{{ $trainer->name }}"
                            class="w-48 h-48 rounded-2xl object-cover border-4 border-gray-200 shadow-lg mx-auto">
                    </div>

                    <!-- Ma'lumotlar -->
                    <div class="space-y-6">
                        <!-- Ism -->
                        <div class="border-b pb-4">
                            <p class="text-gray-500 text-sm mb-1">
                                <i class="fas fa-user text-primary mr-2"></i>To'liq ism
                            </p>
                            <p class="text-xl font-bold text-secondary">{{ $trainer->name }}</p>
                        </div>

                        <!-- Lavozim -->
                        <div class="border-b pb-4">
                            <p class="text-gray-500 text-sm mb-1">
                                <i class="fas fa-briefcase text-primary mr-2"></i>Lavozim
                            </p>
                            <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                {{ $trainer->position }}
                            </span>
                        </div>

                        <!-- Tajriba -->
                        <div class="border-b pb-4">
                            <p class="text-gray-500 text-sm mb-1">
                                <i class="fas fa-star text-primary mr-2"></i>Tajriba
                            </p>
                            <p class="text-lg font-semibold text-secondary">{{ $trainer->experience }}</p>
                        </div>

                        <!-- Yaralgan sana -->
                        <div class="border-b pb-4">
                            <p class="text-gray-500 text-sm mb-1">
                                <i class="fas fa-calendar-plus text-primary mr-2"></i>Yaratilgan sana
                            </p>
                            <p class="text-gray-600">{{ $trainer->created_at->format('d.m.Y H:i') }}</p>
                        </div>

                        <!-- Yangilangan sana -->
                        <div>
                            <p class="text-gray-500 text-sm mb-1">
                                <i class="fas fa-calendar-check text-primary mr-2"></i>So'nggi yangilanish
                            </p>
                            <p class="text-gray-600">{{ $trainer->updated_at->format('d.m.Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection