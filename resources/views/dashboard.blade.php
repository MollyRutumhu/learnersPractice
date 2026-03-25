<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in! Molly is not creative sad!") }}
                </div>
            </div><x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl">
                <div class="p-10 text-center text-gray-900">
                    <p class="text-2xl font-semibold text-gray-800 mb-3">
                        {{ __("You're logged in!") }}
                    </p>

                    <p class="text-gray-600 mb-6">
                        Welcome back to your Learners system.
                    </p>

                    <img src="{{ asset('images/My-Hero-Academia-Logo.png') }}"
                         alt="Dashboard Logo"
                         class="mx-auto w-40 h-auto drop-shadow-md">
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

        </div>
    </div>
</x-app-layout>
