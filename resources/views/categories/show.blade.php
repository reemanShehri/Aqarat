<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $property->title }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if($property->images)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach(json_decode($property->images) as $img)
                    <img src="{{ asset('storage/'.$img) }}" class="w-full h-64 object-cover rounded">
                @endforeach
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-2">
            <p class="text-gray-700 dark:text-gray-300"><strong>Category:</strong> {{ $property->category->name }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Description:</strong> {{ $property->description }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Price:</strong> ${{ $property->price }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Status:</strong> {{ ucfirst($property->status) }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Location:</strong> {{ $property->location }}</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('properties.edit', $property) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow">Edit</a>
            <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded shadow">Delete</button>
            </form>
            <a href="{{ route('properties.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow">Back to List</a>
        </div>

    </div>
</x-app-layout>
