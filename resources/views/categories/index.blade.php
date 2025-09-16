<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Aqarat</title>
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
            <a href="{{ route('categories.index') }}" class="text-blue-600 font-semibold">Categories</a>
        </nav>
    </header>

    <!-- Content -->
    <main class="max-w-5xl mx-auto p-8">
        <h2 class="text-2xl font-bold mb-6">All Categories</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('categories.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            + Add Category
        </a>

        <ul class="mt-6 grid md:grid-cols-2 gap-4">
            @foreach($categories as $category)
                <li class="p-4 border rounded bg-white shadow hover:shadow-lg transition">
                    <a href="{{ route('categories.show', $category) }}" class="text-lg font-semibold text-gray-700">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </main>
</body>
</html>
