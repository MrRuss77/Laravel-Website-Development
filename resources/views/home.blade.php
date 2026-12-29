<x-layout title="Home">
    <section class="mx-auto max-w-2xl py-8 text-center sm:py-16">
        <h1 class="text-3xl font-semibold text-gray-900 sm:text-5xl">Connecting blood donors with people in need</h1>
        <p class="mt-5 text-lg text-gray-600">
            Join Rakta Setu as a donor to give blood, or as a seeker to find it in an emergency.
        </p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-red-700 px-6 py-3 font-medium text-white hover:bg-red-800">Go to your dashboard</a>
            @else
                <a href="{{ route('register') }}" class="rounded-lg bg-red-700 px-6 py-3 font-medium text-white hover:bg-red-800">Create an account</a>
                <a href="{{ route('login') }}" class="rounded-lg border border-red-700 bg-white px-6 py-3 font-medium text-red-700 hover:bg-red-50">Log in</a>
            @endauth
        </div>
    </section>
</x-layout>
