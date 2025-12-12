@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Tambah User</h1>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block">Nama</label>
            <input type="text" name="name" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block">Email</label>
            <input type="email" name="email" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block">Password</label>
            <input type="password" name="password" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block">Role</label>
            <select name="role" class="border p-2 w-full">
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="user">User</option>
            </select>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
