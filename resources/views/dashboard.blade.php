<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="font-semibold text-2xl text-white leading-tight bg-blue-600 p-4 rounded-lg shadow">
            {{-- {{ __('Dashboard') }}
        </h2> --}}

 <div class="flex flex-col items-center justify-center space-y-2">
    <!-- Welcome Message -->
    <h2 class="text-lg font-medium text-white text-center">
        Welcome, {{ auth()->user()->name }}!
    </h2>

    <!-- Admin Dashboard Link -->
 @if(trim(auth()->user()->role) === 'admin')
    <a href="{{ route('admin.dashboard') }}"
       class="text-white text-sm hover:text-gray-700 transition flex items-center gap-1 animate-pulse">
        <span>Admin Dashboard</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
    </a>
@endif


</div>








    </x-slot>



    {{--  --}}

    <div x-data="{ open: false }" class="relative">

    <!-- زر فتح/إغلاق -->
      <button @click="open = !open"
            class="p-2 bg-gray-700 text-white rounded-md fixed top-4 left-4 z-50 text-sm flex items-center gap-1">
        <span x-show="!open">☰</span>
        <span x-show="open">✖</span>
    </button>

    <!-- الـ Sidebar -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-x-full opacity-0"
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-x-0 opacity-100"
         x-transition:leave-end="-translate-x-full opacity-0"
         class="fixed top-0 left-0 w-64 h-full bg-white dark:bg-gray-800 shadow-lg p-6 z-40">

        <h2 class="text-lg font-bold mb-6 text-gray-700 dark:text-gray-200">     Navigation</h2>

        <nav class="flex flex-col gap-3">
            <a href="{{ route('contact') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                📞 Contact Us
            </a>
            <a href="{{ route('about') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ℹ️ About Us
            </a>
            <a href="{{ route('categories.create') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ➕ Add Category
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                📂 Browse Categories
            </a>
            <a href="{{ route('p.create') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ➕ Add Property
            </a>
            <a href="{{ route('p.index') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                🏘 Browse Properties
            </a>
        </nav>
    </div>

    <!-- Overlay لتعتيم الخلفية -->
    <div x-show="open"
         @click="open = false"
         class="fixed inset-0 bg-black bg-opacity-50 z-30"></div>
</div>


{{--  --}}
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 bg-gray-50 min-h-screen">

        {{-- أيقونات التنقل --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                📞 Contact Us
            </a>
            <a href="{{ route('about') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                ℹ️ About Us
            </a>
            <a href="{{ route('categories.create') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                ➕ Add Category
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                📂 Browse Categories
            </a>
            <a href="{{ route('p.create') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                ➕ Add Property
            </a>
            <a href="{{ route('p.index') }}" class="flex items-center justify-center gap-2 p-4 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                🏘 Browse Properties
            </a>
        </div>

        {{-- الاستفسارات الواردة على العقارات الخاصة بي --}}
      <!-- زر التوغل -->
<div class="flex justify-end mb-4">
    <div class="w-full flex justify-center">
        <button id="toggle-inquiries"
            class="bg-white text-blue-600 px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition flex flex-row-reverse items-center">
            View My Property Inquiries ({{ $myInquiries->count() }})
        </button>
    </div>
</div>

<!-- جدول الاستفسارات -->
<div id="inquiries-table" class="bg-white shadow rounded-lg p-6 hidden">
    <h3 class="text-xl font-semibold mb-4 border-b pb-2">Property Inquiries</h3>

    @if($myInquiries->isEmpty())
        <p class="text-gray-500">No inquiries received yet for your properties.</p>
    @else
        <div class="overflow-x-auto">
     <table class="min-w-full divide-y divide-gray-200">
    <thead>
        <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Property</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">WhatsApp</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-100">
        @foreach($myInquiries as $inquiry)
            <tr>
                <td class="px-4 py-2">
                    @if($inquiry->property)
                        <a href="{{ route('properties.show', $inquiry->property) }}" class="text-blue-600 hover:underline">
                            {{ $inquiry->property->title }}
                        </a>
                    @else
                        -
                    @endif
                </td>
                <td class="px-4 py-2">{{ $inquiry->user->name }}</td>
                <td class="px-4 py-2">
                    @if($inquiry->user->whatsapp)
                        <a href="https://wa.me/{{ $inquiry->user->whatsapp }}" target="_blank"
                           class="text-green-600 hover:underline flex items-center space-x-1">
                            <!-- أيقونة واتساب -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" class="w-4 h-4">
                                <path d="M13.601 2.326A7.932 7.932 0 0 0 8.002.001a7.94 7.94 0 0 0-6.835 11.879L.063 16l4.205-1.09A7.94 7.94 0 0 0 8.002 16c4.418 0 8-3.582 8-8a7.94 7.94 0 0 0-2.401-5.674zM8.002 14.5a6.48 6.48 0 0 1-3.356-.922l-.24-.144-2.494.647.666-2.43-.157-.25a6.479 6.479 0 0 1-.978-3.45c0-3.584 2.916-6.5 6.5-6.5a6.48 6.48 0 0 1 6.5 6.5c0 3.584-2.916 6.5-6.5 6.5zm3.59-4.85c-.196-.099-1.163-.573-1.344-.638-.181-.066-.313-.099-.444.099s-.509.638-.624.767c-.115.132-.23.148-.426.05-.196-.099-.827-.305-1.576-.972a5.948 5.948 0 0 1-1.103-1.366c-.115-.198-.012-.305.087-.403.089-.088.197-.23.296-.345.099-.115.131-.197.197-.329.066-.132.033-.247-.017-.345-.05-.099-.444-1.074-.61-1.473-.161-.388-.326-.336-.444-.341-.115-.005-.247-.006-.379-.006a.73.73 0 0 0-.529.247c-.181.198-.693.676-.693 1.65s.71 1.916.81 2.049c.099.132 1.399 2.137 3.396 2.994.475.204.845.326 1.133.418.476.151.908.13 1.25.079.381-.057 1.163-.475 1.327-.933.165-.459.165-.85.115-.933-.05-.082-.181-.132-.377-.23z"/>
                            </svg>
                            <span>{{ $inquiry->user->whatsapp }}</span>
                        </a>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-4 py-2">{{ Str::limit($inquiry->message, 50) }}</td>
                <td class="px-4 py-2">{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
                <td class="px-4 py-2">
                    <form action="{{ route('inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

        </div>
    @endif
</div>


<!-- سكربت التوغل -->
<script>
    const toggleBtn = document.getElementById('toggle-inquiries');
    const tableDiv = document.getElementById('inquiries-table');

    toggleBtn.addEventListener('click', () => {
        tableDiv.classList.toggle('hidden');
    });
</script>



<!-- استفساراتي المقدمة على عقارات الآخرين -->
<div class="bg-white shadow rounded-lg p-6 mt-6">
    <h3 class="text-xl font-semibold mb-4 border-b pb-2">My Submitted Inquiries</h3>
    @php
        $mySubmittedInquiries = $inquiries->where('user_id', auth()->id());
    @endphp
    @if($mySubmittedInquiries->isEmpty())
        <p class="text-gray-500">You have not submitted any inquiries yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Property</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                        {{-- <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">WhatsApp</th> --}}
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($mySubmittedInquiries as $inquiry)
                        <tr>
                            <td class="px-4 py-2">
                                @if($inquiry->property)
                                    <a href="{{ route('properties.show', $inquiry->property) }}" class="text-blue-600 hover:underline">
                                        {{ $inquiry->property->title }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ Str::limit($inquiry->message, 50) }}</td>
                            {{-- <td class="px-4 py-2">
                                {{ $inquiry->user->whatsapp ?? '-' }}
                            </td> --}}
                            <td class="px-4 py-2">{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('inquiries.edit', $inquiry) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 transition">
                                    ✏ Edit
                                </a>
                                <form action="{{ route('inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>


        {{-- الأصناف --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4 border-b pb-2">Categories</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($categories as $category)
                    <div class="p-4 bg-blue-50 text-blue-700 rounded-lg text-center font-medium shadow-sm hover:shadow-md transition">
                        {{ $category->name }}
                    </div>
                @endforeach
            </div>
        </div>

        {{-- العقارات --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4 border-b pb-2">My Properties</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($properties as $property)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden transform hover:-translate-y-1 duration-300">
                        @php
                            $imagePath = $property->image ?? 'https://watermark.lovepik.com/photo/20211202/large/lovepik-property-picture_501387372.jpg';
                        @endphp
                        <img src="{{ asset($imagePath) }}" class="w-full h-48 object-cover transition-transform duration-300 hover:scale-105" alt="Property Image">

                        <div class="p-4 space-y-2">
                            <h3 class="text-lg font-bold text-gray-800">{{ $property->title }}</h3>
                            <p class="text-gray-600">{{ Str::limit($property->description, 80) }}</p>
                            <p class="text-gray-700 font-semibold">Price: ${{ $property->price }}</p>
                            <p class="text-gray-500">Status: {{ ucfirst($property->status) }}</p>

                            {{-- أزرار --}}
                            <div class="flex gap-2 mt-3">
                                <a href="{{ route('properties.show', $property) }}" class="flex-1 text-center bg-blue-500 text-white py-2 rounded-lg shadow hover:bg-blue-600 transition">
                                    👁 View
                                </a>
                                <a href="{{ route('properties.edit', $property) }}" class="flex-1 text-center bg-yellow-400 text-white py-2 rounded-lg shadow hover:bg-yellow-500 transition">
                                    ✏ Edit
                                </a>
                                <form action="{{ route('properties.destroy', $property) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg shadow hover:bg-red-600 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
