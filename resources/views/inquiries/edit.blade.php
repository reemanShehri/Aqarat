<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white bg-blue-600 p-4 rounded-lg shadow">
            Edit Inquiry
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-gray-700">Message</label>
                    <textarea name="message" rows="4" class="w-full p-3 border rounded-lg">{{ old('message', $inquiry->message) }}</textarea>
                </div>

            

                <div>
                    <label class="block font-semibold text-gray-700">Status</label>
                    <select name="status" class="w-full p-3 border rounded-lg">
                        <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ $inquiry->status == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ $inquiry->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <button type="submit" class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600 transition">
                    Update Inquiry
                </button>
            </form>

            <form action="{{ route('inquiries.destroy', $inquiry) }}" method="POST" class="mt-4">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white py-2 px-6 rounded-lg hover:bg-red-600 transition" onclick="return confirm('Are you sure?')">
                    Delete Inquiry
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
