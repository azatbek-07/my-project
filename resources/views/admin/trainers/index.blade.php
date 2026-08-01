@extends('admin.layouts.app')

@section('title', 'Trenerlar')

@section('content')
<div class="ml-64 flex-1 overflow-auto">
    <!-- Top bar -->
    <div class="bg-white shadow-sm p-4 sticky top-0 z-20">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-secondary">Trenerlar</h1>
                <p class="text-gray-500 text-sm">Barcha trenerlar ro'yxati</p>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Qidiruv -->
                <div class="relative">
                    <input type="text" placeholder="Qidirish..." 
                           class="w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                    <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                </div>
                
                <!-- Yangi trener qo'shish -->
                <button class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-primary-dark transition duration-300">
                    <i class="fas fa-plus mr-2"></i>Yangi trener
                </button>
            </div>
        </div>
    </div>

    <!-- Jadval -->
    <div class="p-6">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">#</th>
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">Rasm</th>
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">Ism</th>
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">Lavozim</th>
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">Tajriba</th>
                            <th class="text-left py-4 px-6 font-semibold text-gray-600">Ijtimoiy tarmoqlar</th>
                            <th class="text-center py-4 px-6 font-semibold text-gray-600">Harakatlar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($team as $member)
                            <tr class="border-b hover:bg-gray-50 transition duration-200">
                                <!-- Tartib raqami -->
                                <td class="py-4 px-6 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>
                                
                                <!-- Rasm -->
                                <td class="py-4 px-6">
                                    <img src="{{ $member->image }}" 
                                         alt="{{ $member->name }}" 
                                         class="w-12 h-12 rounded-full object-cover border-2 border-gray-200">
                                </td>
                                
                                <!-- Ism -->
                                <td class="py-4 px-6">
                                    <p class="font-semibold text-secondary">{{ $member->name }}</p>
                                </td>
                                
                                <!-- Lavozim -->
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                        {{ $member->position }}
                                    </span>
                                </td>
                                
                                <!-- Tajriba -->
                                <td class="py-4 px-6 text-gray-500">
                                    {{ $member->experience }}
                                </td>
                                
                                <!-- Ijtimoiy tarmoqlar -->
                                <td class="py-4 px-6">
                                    <div class="flex space-x-3">
                                        <a href="#" class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center hover:bg-pink-500 hover:text-white transition duration-300">
                                            <i class="fab fa-instagram text-pink-500 text-sm"></i>
                                        </a>
                                        <a href="#" class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center hover:bg-blue-500 hover:text-white transition duration-300">
                                            <i class="fab fa-telegram-plane text-blue-500 text-sm"></i>
                                        </a>
                                    </div>
                                </td>
                                
                                <!-- Harakatlar -->
                                <td class="py-4 px-6">
                                    <div class="flex justify-center space-x-2">
                                        <!-- Ko'rish -->
                                        <button class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center hover:bg-blue-500 hover:text-white transition duration-300" title="Ko'rish">
                                            <i class="fas fa-eye text-blue-500 text-sm"></i>
                                        </button>
                                        
                                        <!-- Tahrirlash -->
                                        <button class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center hover:bg-green-500 hover:text-white transition duration-300" title="Tahrirlash">
                                            <i class="fas fa-edit text-green-500 text-sm"></i>
                                        </button>
                                        
                                        <!-- O'chirish -->
                                        <button class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition duration-300" title="O'chirish">
                                            <i class="fas fa-trash text-red-500 text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Agar trenerlar bo'lmasa -->
            @if(count($team) == 0)
                <div class="text-center py-12">
                    <i class="fas fa-chalkboard-teacher text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500 text-lg">Hozircha trenerlar mavjud emas</p>
                </div>
            @endif
        </div>
        
        <!-- Footer qismi -->
        <div class="mt-4 flex justify-between items-center text-gray-500 text-sm">
            <p>Jami: {{ count($team) }} ta trener</p>
            <p>Sahifa 1 / 1</p>
        </div>
    </div>
</div>
@endsection