<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-white to-beige-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="text-2xl font-bold text-gray-800">
                Aqarat<span class="text-blue-500">Platform</span>
            </div>
            <ul class="flex space-x-6">
                <li><a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium">Dashboard</a></li>
                <li><a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium">Contact</a></li>
                <li><a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium">About</a></li>
                <li><a href="{{ route('p.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Show Properties</a></li>
            </ul>
        </div>
    </nav>

    <!-- Content -->
    <div class="py-12">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Add New Property</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('p.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-blue-400">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700">Category</label>
                    <select name="category_id"
                            class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-blue-400">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700">Price</label>
                    <input type="number" name="price" value="{{ old('price') }}"
                           class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-blue-400">
                </div>

               <div>
    <label class="block font-semibold text-gray-700">Status</label>
    <select name="status" class="w-full mt-1 p-2 rounded border border-gray-300 bg-gray-50">
        <option value="rent">Rent</option>
        <option value="for_sale">For Sale</option>
        <option value="sold">Sold</option>
    </select>
</div>


                <div>
                    <label class="block font-semibold text-gray-700">Location</label>
                    <input type="text" name="location" value="{{ old('location') }}"
                           class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-blue-400">
                </div>

               <div>
    <label class="block font-semibold text-gray-700 dark:text-gray-200">Image</label>
    <input type="file" name="image" class="w-full mt-1">
</div>


                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg shadow">
                    Add Property
                </button>
            </form>
        </div>
    </div>

</body>
</html>
