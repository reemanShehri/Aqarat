<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-gray-800 dark:text-gray-200 text-center">
            Get in Touch
        </h2>
        <p class="text-center text-gray-500 dark:text-gray-400 mt-2">
            We'd love to hear from you. Fill out the form or reach us via the info below.
        </p>
    </x-slot>

    <br><br>

    

    <div class="max-w-6xl mx-auto py-10 px-6 grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Left Section: Contact Info -->
        <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg flex flex-col justify-center">
            <img src="https://cdn-icons-png.flaticon.com/512/2950/2950648.png"
                 alt="Contact illustration" class="w-40 mx-auto mb-6 animate-bounce">

            <h3 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-6 text-center">
                Contact Information
            </h3>

            <ul class="space-y-4 text-gray-600 dark:text-gray-300">
                <li class="flex items-center space-x-3">
                    <span class="text-blue-600 text-2xl">📍</span>
                    <span>123 Street, City, Country</span>
                </li>
                <li class="flex items-center space-x-3">
                    <span class="text-green-600 text-2xl">📞</span>
                    <a href="tel:+1234567890" class="hover:underline">+1 234 567 890</a>
                </li>
                <li class="flex items-center space-x-3">
                    <span class="text-red-600 text-2xl">✉️</span>
                    <a href="mailto:info@example.com" class="hover:underline">info@example.com</a>
                </li>
            </ul>

            <div class="mt-6 flex space-x-4 justify-center">
                <a href="#" class="text-blue-600 hover:scale-110 transition text-2xl">🌐</a>
                <a href="#" class="text-blue-500 hover:scale-110 transition text-2xl">📘</a>
                <a href="#" class="text-pink-500 hover:scale-110 transition text-2xl">📸</a>
                <a href="#" class="text-sky-400 hover:scale-110 transition text-2xl">🐦</a>
            </div>
        </div>

        <!-- Right Section: Contact Form -->
        <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg">
        @if(session('success'))
    <div id="success-alert" class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            document.getElementById('success-alert')?.remove();
        }, 3000); // 3 ثواني
    </script>
@endif


            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Your Name</label>
                    <input type="text" name="name" placeholder="John Doe"
                        value="{{ old('name') }}"
                        class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Your Email</label>
                    <input type="email" name="email" placeholder="example@email.com"
                        value="{{ old('email') }}"
                        class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Your Message</label>
                    <textarea name="message" rows="5" placeholder="Write your message here..."
                        class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                    @error('message') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 hover:scale-[1.02] transition">
                    Send Message 🚀
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
