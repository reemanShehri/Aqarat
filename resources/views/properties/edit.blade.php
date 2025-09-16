<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Property
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Title</label>
                <input type="text" name="title" value="{{ old('title', $property->title) }}" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Description</label>
                <textarea name="description" rows="4" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">{{ old('description', $property->description) }}</textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Category</label>
                <select name="category_id" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $property->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Price</label>
                <input type="number" name="price" value="{{ old('price', $property->price) }}" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Status</label>
              <select name="status" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
    <option value="rent" {{ $property->status == 'rent' ? 'selected' : '' }}>Rent</option>
    <option value="for_sale" {{ $property->status == 'for_sale' ? 'selected' : '' }}>For Sale</option>
    <option value="sold" {{ $property->status == 'sold' ? 'selected' : '' }}>Sold</option>
</select>

            </div>

            <div>
                <label class="block font-semibold text-gray-700 dark:text-gray-200">Location</label>
                <input type="text" name="location" value="{{ old('location', $property->location) }}" class="w-full mt-1 p-2 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            </div>

            <div>

  <label class="block font-semibold text-gray-700 dark:text-gray-200">Image</label>
<input type="file" name="image" id="imageInput" class="w-full mt-1">

@php
    $imagePath = $property->image ?? 'https://watermark.lovepik.com/photo/20211202/large/lovepik-property-picture_501387372.jpg';
@endphp

<img id="imagePreview" src="{{ asset($imagePath) }}"
     class="w-full h-48 object-cover rounded mb-4"
     alt="Property Image">

<button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded shadow">
    Update Property
</button>

<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result; // تحديث الصورة فور اختيارها
            }
            reader.readAsDataURL(file);
        }
    });
</script>

        </form>

    </div>
</x-app-layout>
