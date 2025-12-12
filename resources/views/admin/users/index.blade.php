@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Kelola User</h1>

    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah User</a>

    <table class="w-full mt-4 border">
        <tr class="bg-gray-200">
            <th class="p-2">Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $user)
        <tr class="border">
            <td class="p-2">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
