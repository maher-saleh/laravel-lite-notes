<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Notebook</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <div class="max-w-2xl p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form action="{{ route('notebooks.store') }}" method="post" class="max-content">
                    @csrf
                    <x-text-input name="name" class="w-full" placeholder="Notebook name" value="{{ @old('name') }}"></x-text-input>
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <x-primary-button class="mt-6">Save</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
