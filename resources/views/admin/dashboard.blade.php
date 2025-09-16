<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-gray-800 dark:text-gray-200 text-center">
            Admin Dashboard
        </h2>
        <p class="text-center text-gray-500 dark:text-gray-400 mt-2">
            Manage your application data efficiently.
        </p>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Users Card -->
        <a href="{{ route('admin.users.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 1118.88 6.196 9 9 0 015.12 17.804z" />
            </svg>
            <span class="text-xl font-semibold text-gray-800 dark:text-gray-100">Users</span>
        </a>

        <!-- Properties Card -->
        <a href="{{ route('admin.properties.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H9v8a2 2 0 01-2 2H3a2 2 0 01-2-2V9z" />
            </svg>
            <span class="text-xl font-semibold text-gray-800 dark:text-gray-100">Properties</span>
        </a>

        <!-- Inquiries Card -->
        <a href="{{ route('admin.inquiries.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h8m-8 4h6" />
            </svg>
            <span class="text-xl font-semibold text-gray-800 dark:text-gray-100">Inquiries</span>
        </a>


        <!-- Categories Card -->
<a href="{{ route('admin.categories.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col items-center">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
    <span class="text-xl font-semibold text-gray-800 dark:text-gray-100">Categories</span>
</a>



        <!-- Contacts Card -->
        <a href="{{ route('admin.contacts.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m0 8l-4-4" />
            </svg>
            <span class="text-xl font-semibold text-gray-800 dark:text-gray-100">Contacts</span>
        </a>

        <!-- Add more cards as needed -->
    </div>
</x-app-layout>
