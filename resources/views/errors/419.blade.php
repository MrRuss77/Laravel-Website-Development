<x-layout title="Page expired">
    <x-card class="mx-auto max-w-md text-center sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900">Page expired</h1>
        <p class="mt-3 text-gray-600">This page was open for too long. Please go back to the login page and try again.</p>
        <a href="{{ route('login') }}" class="mt-6 inline-block rounded-lg bg-red-700 px-5 py-2.5 font-medium text-white hover:bg-red-800">Go to login</a>
    </x-card>
</x-layout>
