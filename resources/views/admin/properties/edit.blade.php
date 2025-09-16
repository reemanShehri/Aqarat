<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg">

        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-6 text-center">
            Edit Property
        </h2>

        <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Title</label>
                <input type="text" name="title" value="{{ old('title', $property->title) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Category</label>
                <select name="category_id" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($property->category_id == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Description</label>
                <textarea name="description" rows="5" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>{{ old('description', $property->description) }}</textarea>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Price</label>
                <input type="number" name="price" value="{{ old('price', $property->price) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Status</label>
                <select name="status" class="w-full p-2 border rounded">
    <option value="for_sale" @selected(old('status') == 'for_sale')>For Sale</option>
    <option value="rent" @selected(old('status') == 'rent')>Rent</option>
    <option value="sold" @selected(old('status') == 'sold')>Sold</option>
</select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Location</label>
                <input type="text" name="location" value="{{ old('location', $property->location) }}"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Current Image</label>
                                    <img src="{{ asset($property->image) }}" class="w-40 h-40 object-cover rounded mb-2">

                @if($property->image)
                    <img src="{{ asset('storage/'.$property->image) }}" class="w-40 h-40 object-cover rounded mb-2">
                @endif
                <input type="file" name="image" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-yellow-700 transition">
                Update Property
            </button>
        </form>
    </div>
</x-app-layout>
