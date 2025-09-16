<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg">

        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-6 text-center">
            Add New User
        </h2>

        <!-- Success / Error Messages -->
        @if(session('success'))
            <div id="alert-success" class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div id="alert-error" class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Name</label>
                <input type="text" name="name" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Email</label>
                <input type="email" name="email" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">WhatsApp</label>
                <input type="text" name="whatsapp" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Password</label>
                <input type="password" name="password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
    <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Confirm Password</label>
    <input type="password" name="password_confirmation" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
</div>


            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Role</label>
                <select name="role" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                Create User
            </button>
        </form>
    </div>

    <script>
        // إزالة الرسائل تلقائيًا بعد 3 ثواني
        setTimeout(() => {
            document.getElementById('alert-success')?.remove();
            document.getElementById('alert-error')?.remove();
        }, 3000);
    </script>
</x-app-layout>
