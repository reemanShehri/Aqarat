<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <h2 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Properties Management</h2>

        <a href="{{ route('admin.properties.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mb-4 inline-block">
           Add New Property
        </a>

        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded shadow">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Category</th>
                        <th class="px-4 py-2 text-left">Price</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Location</th>
                        <th class="px-4 py-2 text-left">Image</th>

                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($properties as $property)
                        <tr>
                            <td class="px-4 py-2">{{ $property->title }}</td>
                            <td class="px-4 py-2">{{ $property->category->name ?? '-' }}</td>
                            <td class="px-4 py-2">${{ $property->price }}</td>
                            <td class="px-4 py-2 capitalize">{{ $property->status }}</td>
                            <td class="px-4 py-2">{{ $property->location }}</td>

                            <td><img src="{{ asset($property->image) }}" alt="Property Image" class="w-20 h-20 object-cover rounded"></td>

                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('admin.properties.edit', $property) }}"
                                   class="text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('admin.properties.destroy', $property) }}"
                                      method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $properties->links() }}
        </div>
    </div>
</x-app-layout>
