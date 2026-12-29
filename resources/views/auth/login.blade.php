<x-layout title="Log in">
    <x-card class="mx-auto max-w-md sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900">Log in</h1>
        <p class="mt-1 text-gray-600">Welcome back to Rakta Setu.</p>

        {{-- novalidate: the server checks the form and shows the messages. --}}
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <x-input name="email" label="Email" type="email" autocomplete="username" required autofocus />
            <x-input name="password" label="Password" type="password" autocomplete="current-password" required />

            <x-button>Log in</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            New to Rakta Setu?
            <a href="{{ route('register') }}" class="font-medium text-red-700 hover:underline">Create an account</a>
        </p>
    </x-card>
</x-layout>
