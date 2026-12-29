<x-layout title="Admin Dashboard">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Admin Dashboard</h1>
    <p class="mt-1 text-gray-600">An overview of the people using Rakta Setu.</p>

    <div class="mt-8 space-y-6">
        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach (['All users' => $totalUsers, 'Donors' => $totalDonors, 'Seekers' => $totalSeekers] as $label => $total)
                <x-card>
                    <dt class="text-sm text-gray-600">{{ $label }}</dt>
                    <dd class="mt-1 text-3xl font-semibold text-red-700">{{ $total }}</dd>
                </x-card>
            @endforeach
        </dl>

        <x-account-details />
    </div>
</x-layout>
