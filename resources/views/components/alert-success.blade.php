@if(session('success'))
    <p class="px-4 py-2 mb-4 text-green-700 bg-green-100 border border-green-200 rounded-md">{{ session('success') }}</p>
@endif