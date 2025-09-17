<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Properties
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <a href="{{ route('properties.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded shadow">
            Add New Property
        </a>


        {{--  --}}



        <form method="GET" action="{{ route('p.index') }}" class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow flex flex-wrap gap-4 items-end">
    <!-- كاتيجوري -->
    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
        <select name="category_id" id="category_id" class="mt-1 block w-48 border-gray-300 rounded-md shadow-sm">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- السعر -->
    <div>
        <label for="max_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Max Price</label>
        <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}"
               class="mt-1 block w-48 border-gray-300 rounded-md shadow-sm" placeholder="Enter max price">
    </div>

    <div>
        <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded shadow">
            Search
        </button>
    </div>
</form>

{{--  --}}

        @if(session('success'))
            <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
            </div>
            <script>
            setTimeout(function() {
                document.getElementById('success-alert')?.remove();
            }, 3000);
            </script>
        @endif

   <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($properties as $property)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">

         @php
    $imagePath = $property->image ?? 'https://watermark.lovepik.com/photo/20211202/large/lovepik-property-picture_501387372.jpg';
@endphp

<img src="{{ asset($imagePath) }}"
     class="w-full h-48 object-cover rounded mb-4"
     alt="Property Image">


            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200">{{ $property->title }}</h3>
            <p class="text-gray-600 dark:text-gray-300">{{ Str::limit($property->description, 80) }}</p>
            <p class="text-gray-700 dark:text-gray-100 mt-2 font-semibold">Price: ${{ $property->price }}</p>
            <p class="text-gray-500 dark:text-gray-400">Status: {{ ucfirst($property->status) }}</p>

            <div class="mt-4 flex justify-between">
                <a href="{{ route('properties.show', $property) }}" class="text-blue-500 hover:underline flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 5-4.03 9-9 9S3 17 3 12s4.03-9 9-9 9 4.03 9 9z" />
                    </svg>
                    View
                </a>
                @can('update', $property)
                    <a href="{{ route('properties.edit', $property) }}" class="text-yellow-500 hover:underline">Edit</a>
                @endcan
                @can('delete', $property)
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg shadow hover:bg-red-600 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                @endcan
            </div>
        </div>
    @endforeach
</div>


        {{ $properties->links() }}

    </div>
</x-app-layout>
