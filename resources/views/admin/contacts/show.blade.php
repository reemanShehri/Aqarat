<x-app-layout>
    <div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-800 rounded shadow">

        <br>
        <br>
        <h2 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200 text-center">Contact Details</h2>

        <div class="space-y-4">
            <div>
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Name:</h3>
                <p class="text-gray-800 dark:text-gray-100">{{ $contact->name }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Email:</h3>
                <p class="text-gray-800 dark:text-gray-100">{{ $contact->email }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Message:</h3>
                <p class="text-gray-800 dark:text-gray-100">{{ $contact->message }}</p>
            </div>


            <div>
    <h3 class="font-semibold text-gray-700 dark:text-gray-200">WhatsApp:</h3>
    {{-- @if($contact->user ) --}}
        <a href="https://wa.me/{{ $contact->whatsapp }}" target="_blank"
           class="text-green-600 hover:underline flex items-center space-x-1">
            <!-- أيقونة واتساب صغيرة -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" class="w-4 h-4">
                <path d="M13.601 2.326A7.932 7.932 0 0 0 8.002.001a7.94 7.94 0 0 0-6.835 11.879L.063 16l4.205-1.09A7.94 7.94 0 0 0 8.002 16c4.418 0 8-3.582 8-8a7.94 7.94 0 0 0-2.401-5.674zM8.002 14.5a6.48 6.48 0 0 1-3.356-.922l-.24-.144-2.494.647.666-2.43-.157-.25a6.479 6.479 0 0 1-.978-3.45c0-3.584 2.916-6.5 6.5-6.5a6.48 6.48 0 0 1 6.5 6.5c0 3.584-2.916 6.5-6.5 6.5zm3.59-4.85c-.196-.099-1.163-.573-1.344-.638-.181-.066-.313-.099-.444.099s-.509.638-.624.767c-.115.132-.23.148-.426.05-.196-.099-.827-.305-1.576-.972a5.948 5.948 0 0 1-1.103-1.366c-.115-.198-.012-.305.087-.403.089-.088.197-.23.296-.345.099-.115.131-.197.197-.329.066-.132.033-.247-.017-.345-.05-.099-.444-1.074-.61-1.473-.161-.388-.326-.336-.444-.341-.115-.005-.247-.006-.379-.006a.73.73 0 0 0-.529.247c-.181.198-.693.676-.693 1.65s.71 1.916.81 2.049c.099.132 1.399 2.137 3.396 2.994.475.204.845.326 1.133.418.476.151.908.13 1.25.079.381-.057 1.163-.475 1.327-.933.165-.459.165-.85.115-.933-.05-.082-.181-.132-.377-.23z"/>
            </svg>
            <span style="color: rgb(174, 234, 44)"> {{ $contact->user->whatsapp }}</span>

        {{-- </a>
    @else
        <span class="text-gray-400">-</span>
    @endif --}}
</div>

            <div>
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Sent At:</h3>
                <p class="text-gray-800 dark:text-gray-100">{{ $contact->created_at->format('Y-m-d H:i') }}</p>
            </div>

            <a href="{{ route('admin.contacts.index') }}" class="inline-block mt-4 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                Back to Contacts
            </a>
        </div>

    </div>
</x-app-layout>
