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
            @php
                $imagePath = $property->image ?? 'https://watermark.lovepik.com/photo/20211202/large/lovepik-property-picture_501387372.jpg';
            @endphp

            <img src="{{ filter_var($imagePath, FILTER_VALIDATE_URL) ? $imagePath : asset($imagePath) }}"
                 class="w-full h-48 object-cover rounded mb-4"
                 alt="Property Image">

                    <h2 class="text-2xl font-bold mb-2">{{ $property->title }}</h2>
            <p class="text-gray-700 dark:text-gray-300"><strong>Category:</strong> {{ $property->category->name }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Description:</strong> {{ $property->description }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Price:</strong> ${{ $property->price }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Status:</strong> {{ ucfirst($property->status) }}</p>
            <p class="text-gray-700 dark:text-gray-300"><strong>Location:</strong> {{ $property->location }}</p>


          <hr class="my-4 border-gray-300 dark:border-gray-600">

<div class="space-y-2">
    <p class="text-gray-700 dark:text-gray-300 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM8 12l-2-2 1-1 1 1 3-3 1 1-3 3z"/></svg>
        <strong>Created By:</strong> {{ $property->user->name ?? 'Unknown' }}
    </p>

    <p class="text-gray-700 dark:text-gray-300 flex items-center gap-2">
        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884l8-4a1 1 0 01.994 0l8 4A1 1 0 0119 6.764v6.472a1 1 0 01-.503.868l-8 4a1 1 0 01-.994 0l-8-4A1 1 0 011 13.236V6.764a1 1 0 01.503-.88z"/></svg>
        <strong>Email:</strong> {{ $property->user->email ?? '-' }}
    </p>

    <p class="text-gray-700 dark:text-gray-300 flex items-center gap-2">
        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm-1 4.618l-7 4.2-7-4.2V6l7 4.2 7-4.2v2.618z"/></svg>
        <strong>WhatsApp:</strong>
        @if($property->user->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $property->user->whatsapp) }}" target="_blank" class="text-green-500 hover:underline">
                {{ $property->user->whatsapp }}
            </a>
        @else
            -
        @endif
    </p>
</div>


        </div>


           {{-- نموذج تقديم طلب --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">Submit an Inquiry</h3>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

      <div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-xl font-semibold mb-4">Submit an Inquiry</h3>

    <!-- زر عرض/إخفاء الفورم -->
    <button id="toggleForm" class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600 transition mb-4">
        Write an Inquiry
    </button>

    <!-- الفورم مخفي افتراضياً -->
    <form id="inquiryForm" action="{{ route('properties.inquire', $property) }}" method="POST" class="space-y-4 hidden">
        @csrf
        <textarea name="message" rows="4" class="w-full p-3 border rounded-lg" placeholder="Write your inquiry here...">{{ old('message') }}</textarea>
        @error('message')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror



        <button type="submit" class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600 transition">
            Submit Inquiry
        </button>
    </form>
</div>

<script>
    const toggleButton = document.getElementById('toggleForm');
    const form = document.getElementById('inquiryForm');

    toggleButton.addEventListener('click', () => {
        form.classList.toggle('hidden'); // يضيف أو يزيل الكلاس hidden
    });
</script>

    </div>






        @if(auth()->check() && auth()->id() === $property->user_id)
            <div class="flex space-x-2">
                <a href="{{ route('properties.edit', $property) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow">Edit</a>
                <form action="{{ route('properties.destroy', $property) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg shadow hover:bg-red-600 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                <a href="{{ route('p.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow">Back to List</a>
            </div>

            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4">Inquiries</h3>
                @if($property->inquiries->count())
                    <div class="space-y-4">
                        @foreach($property->inquiries as $inquiry)
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 shadow">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-gray-800 dark:text-gray-200">{{ $inquiry->user->name ?? 'Guest' }}</span>
                                    <span class="text-sm text-gray-500">{{ $inquiry->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300">{{ $inquiry->message }}</p>
                                <p class="text-gray-500 text-sm mt-2">WhatsApp: {{ $inquiry->user->whatsapp ?? 'N/A' }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No inquiries yet.</p>
                @endif
            </div>
        @endif

    </div>
</x-app-layout>
