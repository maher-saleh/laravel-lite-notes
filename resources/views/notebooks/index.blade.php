<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Notebooks</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <x-link-button href="{{ route('notebooks.create') }}">+ Create Notebook</x-link-button>
            @forelse ( $notebooks as $notebook )
                <div class="p-4 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <h2 class="text-lg font-bold text-indigo-600">
                        {{ $notebook->name }}
                    </h2>
                </div>
            @empty
            <p>You have no notebooks yet.</p>
            @endforelse
            {{ $notebooks->links() }}
        </div>
    </div>
</x-app-layout>
