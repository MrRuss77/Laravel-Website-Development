<x-card>
    <h2 class="text-lg font-semibold">Your account</h2>

    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
        <div>
            <dt class="text-sm text-gray-600">Full name</dt>
            <dd class="font-medium break-words">{{ auth()->user()->name }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-600">Email</dt>
            <dd class="font-medium break-words">{{ auth()->user()->email }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-600">Role</dt>
            <dd class="font-medium">{{ auth()->user()->role->label() }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-600">Member since</dt>
            <dd class="font-medium">{{ auth()->user()->created_at?->format('j F Y') }}</dd>
        </div>
    </dl>
</x-card>
