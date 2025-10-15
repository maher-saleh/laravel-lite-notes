<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ request()->routeIs('notes.index')? 'Notes' : 'Trash'}}</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <x-alert-success></x-alert-success>
            @if (request()->routeIs('notes.index'))
            <x-link-button href="{{ route('notes.create') }}">+ Create note</x-link-button>
            @endif
            @forelse ( $notes as $note )
                <div class="p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <h2 class="text-2xl font-bold text-indigo-600">
                        <a class="hover:underline" 
                            @if(request()->routeIs('notes.index'))
                                href={{ route('notes.show', $note) }}
                            @else
                                href={{ route('trash.show', $note) }}
                            @endif
                        >{{ $note->title }}</a>
                    </h2>
                    <p class="mt-2">{{ Str::limit($note->text, 200, '...') }}</p>
                    <span class="block mt-4 text-sm opacity-70">{{ $note->updated_at->diffForHumans() }}</span>
                </div>
            @empty
            <p>You have no notes yet.</p>
            @endforelse
            {{ $notes->links() }}
        </div>
    </div>
</x-app-layout>
