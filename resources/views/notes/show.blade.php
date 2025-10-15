<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ !$note->trashed() ? 'Notes' : 'Trash' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">

            <x-alert-success></x-alert-success>

            <span class="px-2 py-1 text-sm font-semibold bg-indigo-100 border border-indigo-400 rounded">{{ $note->notebook->name }}</span>

            @if(!$note->trashed())
            <div class="flex gap-6">
                <p class="block mt-4 text-sm opacity-70"><strong>Created: </strong>{{ $note->created_at->diffForHumans() }}</p>
                <p class="block mt-4 text-sm opacity-70"><strong>Updated: </strong>{{ $note->updated_at->diffForHumans() }}</p>
                <x-link-button href="{{ route('notes.edit', $note) }}" class="ml-auto">Edit note</x-link-button>
                <form action="{{ route('notes.destroy', $note) }}" method="post">
                    @method('delete')
                    @csrf
                    <x-primary-button onclick="return confirm('Move to trash?')" class="bg-red-600 hover:bg-red-500 focus:bg-red-500">Move to trash</x-primary-button>
                </form>
            </div>
            @else
            <div class="flex gap-6">
                <p class="block mt-4 text-sm opacity-70"><strong>Deleted: </strong>{{ $note->deleted_at->diffForHumans() }}</p>
                <form class="ml-auto" action="{{ route('trash.update', $note) }}" method="post">
                    @method('put')
                    @csrf
                    <x-primary-button onclick="">Restore note</x-primary-button>
                </form>
                <form action="{{ route('trash.destroy', $note) }}" method="post">
                    @method('delete')
                    @csrf
                    <x-primary-button onclick="return confirm('Are you sure you want to delete this note forever? This action cannot be undone.')" class="bg-red-600 hover:bg-red-500 focus:bg-red-500">Delete permanently</x-primary-button>
                </form>
            </div>
            @endif

            <div class="p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <h2 class="text-2xl font-bold text-indigo-600">{{ $note->title }}</h2>
                <p class="mt-4 whitespace-pre-wrap">{{ $note->text }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
