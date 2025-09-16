<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg">

        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-6 text-center">
            Edit User
        </h2>

        @if(session('success'))
            <div id="success-alert" class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('success-alert')?.remove();
                }, 3000); // يختفي بعد 3 ثواني
            </script>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Password (leave empty to keep current)</label>
                <input type="password" name="password"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Role</label>
                <select name="role" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="user" @selected($user->role === 'user')>User</option>
                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                    class="w-full bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-yellow-700 transition">
                Update User
            </button>
        </form>
    </div>
</x-app-layout>
