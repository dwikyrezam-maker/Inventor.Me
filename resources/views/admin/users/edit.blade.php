@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Edit User</h1>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block">Nama</label>
            <input type="text" name="name" class="border p-2 w-full" value="{{ $user->name }}">
        </div>

        <div class="mb-4">
            <label class="block">Email</label>
            <input type="email" name="email" class="border p-2 w-full" value="{{ $user->email }}">
        </div>

        <div class="mb-4">
            <label class="block">Role</label>
            <select name="role" class="border p-2 w-full">
                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                <option value="kasir" {{ $user->role=='kasir'?'selected':'' }}>Kasir</option>
                <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
            </select>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
