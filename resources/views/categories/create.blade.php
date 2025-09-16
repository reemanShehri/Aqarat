<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - Aqarat</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-white to-beige-100 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-600">Aqarat Platform</h1>
        <nav class="space-x-6">
            <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-600">Contact</a>
            <a href="{{ route('about') }}" class="hover:text-blue-600">About</a>
            <a href="{{ route('categories.index') }}" class="hover:text-blue-600">Categories</a>
        </nav>
    </header>

    <!-- Content -->
    <main class="max-w-3xl mx-auto p-8">
        <h2 class="text-2xl font-bold mb-6">Add New Category</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" class="space-y-4 bg-white shadow p-6 rounded">
            @csrf
            <div>
                <label class="block font-semibold text-gray-700">Category Name</label>
                <input type="text" name="name" class="w-full p-2 border rounded" required>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                Save
            </button>
        </form>
    </main>
</body>
</html>
