<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full cursor-pointer rounded-lg bg-red-700 px-4 py-2.5 font-medium text-white hover:bg-red-800']) }}>
    {{ $slot }}
</button>
