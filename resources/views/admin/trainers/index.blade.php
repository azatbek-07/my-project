@extends('admin.layouts.app')

@section('title', 'Trenerlar')

@section('content')
    <div class="flex-1 overflow-auto">
        <!-- Top bar -->
        <div class="bg-white shadow-sm p-4 sticky top-0 z-20">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-secondary">Trenerlar</h1>
                    <p class="text-gray-500 text-sm">Barcha trenerlar ro'yxati</p>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Qidiruv -->
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Qidirish..."
                            class="w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Yangi trener qo'shish -->
                    <a href="{{ route('admin.trainers.create') }}"
                        class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-primary-dark transition duration-300">
                        <i class="fas fa-plus mr-2"></i>Yangi trener
                    </a>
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
                                <th class="text-center py-4 px-6 font-semibold text-gray-600">Harakatlar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($team as $member)
                                <tr class="border-b hover:bg-gray-50 transition duration-200">
                                    <!-- Tartib raqami -->
                                    <td class="py-4 px-6 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <!-- Rasm -->
                                    <td class="py-4 px-6">
                                        <img src="{{ filter_var($member->image, FILTER_VALIDATE_URL) ? $member->image : asset('storage/' . $member->image) }}"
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

                                    <!-- Harakatlar -->
                                    <td class="py-4 px-6">
                                        <div class="flex justify-center space-x-2">
                                            <!-- Ko'rish -->
                                            <a href="{{ route('admin.trainers.show', $member->id) }}"
                                                class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center hover:bg-blue-500 hover:text-white transition duration-300"
                                                title="Ko'rish">
                                                <i class="fas fa-eye text-blue-500 text-sm"></i>
                                            </a>

                                            <!-- Tahrirlash -->
                                            <a href="{{ route('admin.trainers.edit', $member->id) }}"
                                                class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center hover:bg-green-500 hover:text-white transition duration-300"
                                                title="Tahrirlash">
                                                <i class="fas fa-edit text-green-500 text-sm"></i>
                                            </a>

                                            <!-- O'chirish -->
                                            <form action="{{ route('admin.trainers.destroy', $member->id) }}" method="POST"
                                                class="inline" onsubmit="return confirm('Haqiqatan ham o\'chirmoqchimisiz?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition duration-300"
                                                    title="O'chirish">
                                                    <i class="fas fa-trash text-red-500 text-sm"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <i class="fas fa-chalkboard-teacher text-gray-300 text-5xl mb-4 block"></i>
                                        <p class="text-gray-500 text-lg">Hozircha trenerlar mavjud emas</p>
                                        <a href="{{ route('admin.trainers.create') }}"
                                            class="text-primary hover:text-primary-dark font-semibold mt-2 inline-block">
                                            <i class="fas fa-plus mr-1"></i> Birinchi trenerni qo'shish
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer qismi -->
            <div class="mt-4 flex justify-between items-center text-gray-500 text-sm">
                <p>Jami: {{ count($team) }} ta trener</p>
                @if($team instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $team->links() }}
                @endif
            </div>
        </div>
    </div>
@endsection