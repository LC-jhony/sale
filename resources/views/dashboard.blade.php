<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xs sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <x-alert title="Any Message!" />

                    <x-alert title="Any Message!" secondary />

                    <x-alert title="Success Message!" positive />

                    <x-alert title="Error Message!" negative />

                    <x-alert title="Alert Message!" warning />

                    <x-alert title="Information Message!" info />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
