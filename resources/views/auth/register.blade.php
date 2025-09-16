<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center mb-8 text-indigo-700 dark:text-indigo-400">{{ __('Register') }}</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-6">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input
                    id="name"
                    class="block mt-2 w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mb-6">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    class="block mt-2 w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-6">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input
                    id="password"
                    class="block mt-2 w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>


            <!-- WhatsApp -->
            <div class="mb-6">
                <x-input-label for="whatsapp" :value="__('WhatsApp')" />
                <x-text-input
                    id="whatsapp"
                    class="block mt-2 w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                    type="text"
                    name="whatsapp"
                    :value="old('whatsapp')"
                    required
                    autocomplete="tel"
                    placeholder="+1234567890"
                />
                <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input
                    id="password_confirmation"
                    class="block mt-2 w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between mt-8">
                <a
                    class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-700 dark:hover:text-indigo-400 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    href="{{ route('login') }}"
                >
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="ms-4">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
