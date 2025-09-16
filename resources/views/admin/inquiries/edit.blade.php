<x-app-layout>
    <div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-800 rounded shadow">

        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800 dark:text-gray-200">Edit Inquiry Status</h2>

        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Status</label>
                <select name="status" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="pending" @selected($inquiry->status === 'pending')>Pending</option>
                    <option value="answered" @selected($inquiry->status === 'answered')>Answered</option>
                    <option value="closed" @selected($inquiry->status === 'closed')>Closed</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-yellow-700 transition">
                Update Status
            </button>
        </form>

    </div>
</x-app-layout>
