<x-layout title="Register">
    <x-card class="mx-auto max-w-md sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900">Create an account</h1>
        <p class="mt-1 text-gray-600">Join Rakta Setu as a donor or a seeker.</p>

        {{-- novalidate: the server checks the form and shows the messages. --}}
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <x-input name="name" label="Full name" autocomplete="name" required autofocus />
            <x-input name="email" label="Email" type="email" autocomplete="username" required />
            <x-input name="password" label="Password" type="password" autocomplete="new-password" required
                hint="At least 8 characters, with letters and numbers." />
            <x-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />

            <fieldset>
                <legend class="mb-1 text-sm font-medium text-gray-700">I am a</legend>

                <div class="grid grid-cols-2 gap-3">
                    @foreach ($roles as $role)
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 px-3 py-2.5 has-checked:border-red-700 has-checked:bg-red-50">
                            <input type="radio" name="role" value="{{ $role->value }}" class="accent-red-700" required @checked(old('role') === $role->value)>
                            {{ $role->label() }}
                        </label>
                    @endforeach
                </div>

                <p class="mt-1 text-sm text-gray-600">Donors give blood. Seekers are looking for blood.</p>
                <x-error name="role" />
            </fieldset>

            <x-button>Register</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-red-700 hover:underline">Log in</a>
        </p>
    </x-card>
</x-layout>
