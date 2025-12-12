<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Profile</h2>
    </x-slot>

    <div class="p-6">
        @if(session('status'))
            <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block">Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="border p-2 w-full" required>
            </div>

            <div class="mb-4">
                <label class="block">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="border p-2 w-full" required>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
