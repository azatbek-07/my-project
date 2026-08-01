@extends('admin.layouts.app')

@section('title', 'Trenerni tahrirlash')

@section('content')
<div class="flex-1 overflow-auto">
    <!-- Top bar -->
    <div class="bg-white shadow-sm p-4 sticky top-0 z-20">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.trainers') }}" class="text-gray-500 hover:text-primary transition">
                <i class="fas fa-arrow-left mr-2"></i>Orqaga
            </a>
            <div>
                <h1 class="text-2xl font-bold text-secondary">Trenerni tahrirlash</h1>
                <p class="text-gray-500 text-sm">{{ $trainer->name }} ma'lumotlarini yangilash</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-8">
                <form action="{{ route('admin.trainers.update', $trainer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user text-primary mr-2"></i>To'liq ism *
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name', $trainer->name) }}" 
                            placeholder="Trener ismini kiriting"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('name') border-red-500 @enderror"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Position -->
                    <div class="mb-6">
                        <label for="position" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-briefcase text-primary mr-2"></i>Lavozim *
                        </label>
                        <input 
                            type="text" 
                            name="position" 
                            id="position" 
                            value="{{ old('position', $trainer->position) }}" 
                            placeholder="Masalan: Fitness trener"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('position') border-red-500 @enderror"
                            required
                        >
                        @error('position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Experience -->
                    <div class="mb-6">
                        <label for="experience" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-star text-primary mr-2"></i>Tajriba *
                        </label>
                        <input 
                            type="text" 
                            name="experience" 
                            id="experience" 
                            value="{{ old('experience', $trainer->experience) }}" 
                            placeholder="Masalan: 5+ yillik tajriba"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('experience') border-red-500 @enderror"
                            required
                        >
                        @error('experience')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="mb-8">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-image text-primary mr-2"></i>Rasm
                        </label>
                        
                        <!-- Joriy rasm -->
                        @if($trainer->image)
                            <div class="mb-3">
                                <img src="{{ filter_var($trainer->image, FILTER_VALIDATE_URL) ? $trainer->image : asset('storage/' . $trainer->image) }}"
                                            alt="{{ $trainer->name }}"
                                            class="w-12 h-12 rounded-full object-cover border-2 border-gray-200">
                            </div>
                        @endif
                        
                        <input 
                            type="file" 
                            name="image" 
                            id="image" 
                            accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('image') border-red-500 @enderror"
                        >
                        <p class="text-gray-400 text-xs mt-1">PNG, JPG yoki JPEG (max. 2MB). Bo'sh qoldirilsa, joriy rasm saqlanadi.</p>
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tugmalar -->
                    <div class="flex items-center space-x-4">
                        <button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-dark transition duration-300 shadow-md hover:shadow-lg">
                            <i class="fas fa-save mr-2"></i>Yangilash
                        </button>
                        <a href="{{ route('admin.trainers') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-600 transition duration-300">
                            <i class="fas fa-times mr-2"></i>Bekor qilish
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection