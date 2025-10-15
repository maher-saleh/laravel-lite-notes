<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit note</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <div class="max-w-2xl p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form action="{{ route('notes.update', $note) }}" method="post" class="max-content">
                    
                    @method('put')
                    @csrf
                    
                    <x-text-input name="title" class="w-full" placeholder="Note title" value="{{ @old('title', $note->title) }}"></x-text-input>
                    @error('title')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    
                    <x-text-area name="text" rows="8" class="w-full mt-6" placeholder="Type your note" value="{{ @old('text', $note->text) }}"></x-text-area>
                    @error('text')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                    <select name="notebook_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Select notebook --</option>
                        @foreach ($notebooks as $notebook)
                            <option
                                value="{{ $notebook->id }}"
                                @if ($notebook->id === $note->notebook_id)
                                    selected
                                @endif
                            >
                                {{ $notebook->name }}
                            </option>
                        @endforeach
                    </select>

                    <x-primary-button class="mt-6">Save note</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
