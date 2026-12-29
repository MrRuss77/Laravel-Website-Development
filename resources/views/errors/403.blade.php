<x-layout title="Access denied">
    <x-card class="mx-auto max-w-md text-center sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900">Access denied</h1>
        <p class="mt-3 text-gray-600">Your account does not have permission to open this page.</p>
        <a href="{{ route('dashboard') }}" class="mt-6 inline-block rounded-lg bg-red-700 px-5 py-2.5 font-medium text-white hover:bg-red-800">Go to your dashboard</a>
    </x-card>
</x-layout>
