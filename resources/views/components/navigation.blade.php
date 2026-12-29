<header class="border-b border-red-100 bg-white">
    <nav aria-label="Main" class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4 py-4">
        <x-logo />

        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium">
            @auth
                <span class="text-gray-600">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-red-700">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-lg border border-red-700 px-4 py-2 text-red-700 hover:bg-red-50">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-red-700">Log in</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-red-700 px-4 py-2 text-white hover:bg-red-800">Register</a>
            @endauth
        </div>
    </nav>
</header>
