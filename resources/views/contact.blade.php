@extends('layouts.app')

@section('title', 'Aloqa')

@section('content')
    <!-- Contact Hero -->
    <section class="pt-24 pb-16 bg-gradient-to-br from-primary to-primary-dark text-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-extrabold mb-4">Biz bilan <span class="text-yellow-300">Bog'laning</span></h1>
            <p class="text-xl">Savollaringiz bormi? Biz bilan bog'laning, tez orada javob beramiz</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div>
                    <h2 class="text-4xl font-bold text-secondary mb-6">Aloqa <span class="text-primary">Ma'lumotlari</span></h2>
                    <p class="text-gray-600 mb-8">Siz bilan bog'lanishimiz uchun quyidagi ma'lumotlardan foydalanishingiz mumkin:</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary text-lg">Manzil</h4>
                                <p class="text-gray-600">Toshkent shahri, Chilonzor tumani,<br>Bunyodkor ko'chasi, 45-uy</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary text-lg">Telefon</h4>
                                <p class="text-gray-600">+998 90 123 45 67<br>+998 71 200 01 02</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary text-lg">Email</h4>
                                <p class="text-gray-600">info@fitlife.uz<br>support@fitlife.uz</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary text-lg">Ish vaqti</h4>
                                <p class="text-gray-600">Dushanba - Juma: 06:00 - 23:00<br>Shanba - Yakshanba: 07:00 - 22:00</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h4 class="font-bold text-secondary text-lg mb-4">Ijtimoiy tarmoqlarda:</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white hover:bg-primary-dark transition duration-300">
                                <i class="fab fa-facebook-f text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white hover:bg-primary-dark transition duration-300">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white hover:bg-primary-dark transition duration-300">
                                <i class="fab fa-telegram-plane text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white hover:bg-primary-dark transition duration-300">
                                <i class="fab fa-youtube text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <h2 class="text-3xl font-bold text-secondary mb-6">Xabar <span class="text-primary">Yuborish</span></h2>
                    <form id="contactForm" class="space-y-6">
                        <div>
                            <label for="name" class="block text-gray-700 font-semibold mb-2">Ismingiz</label>
                            <input type="text" id="name" placeholder="Ismingizni kiriting" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300">
                        </div>
                        <div>
                            <label for="email" class="block text-gray-700 font-semibold mb-2">Email manzilingiz</label>
                            <input type="email" id="email" placeholder="Email manzilingizni kiriting" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300">
                        </div>
                        <div>
                            <label for="phone" class="block text-gray-700 font-semibold mb-2">Telefon raqamingiz</label>
                            <input type="tel" id="phone" placeholder="+998 XX XXX XX XX"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300">
                        </div>
                        <div>
                            <label for="subject" class="block text-gray-700 font-semibold mb-2">Mavzu</label>
                            <select id="subject"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300">
                                <option value="">Mavzuni tanlang</option>
                                <option value="membership">A'zolik haqida</option>
                                <option value="training">Trenirovka haqida</option>
                                <option value="price">Narxlar haqida</option>
                                <option value="other">Boshqa</option>
                            </select>
                        </div>
                        <div>
                            <label for="message" class="block text-gray-700 font-semibold mb-2">Xabaringiz</label>
                            <textarea id="message" rows="5" placeholder="Xabaringizni yozing..." required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 resize-none"></textarea>
                        </div>
                        <button type="submit" 
                                class="w-full bg-primary text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-primary-dark transition duration-300 transform hover:-translate-y-1 shadow-lg">
                            <i class="fas fa-paper-plane mr-2"></i> Yuborish
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="pb-20">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-secondary text-center mb-8">Bizning <span class="text-primary">Joylashuv</span></h2>
            <div class="rounded-2xl overflow-hidden shadow-xl">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2995.991615392566!2d69.24007331542495!3d41.3112229792719!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38ae8b0cc1b1e0e7%3A0x6b8c1e1f1e1f1e1f!2sTashkent%2C%20Uzbekistan!5e0!3m2!1sen!2s!4v1620000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

@endsection