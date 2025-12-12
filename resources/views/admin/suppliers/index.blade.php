<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Suplier
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold">Daftar Suplier</h3>
                    <a href="{{ route('admin.suppliers.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        + Tambah Suplier
                    </a>
                </div>

                <table class="w-full table-auto border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">Nama Suplier</th>
                            <th class="border px-4 py-2">Alamat</th>
                            <th class="border px-4 py-2">Telepon</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $index => $row)
                            <tr>
                                <td class="border px-4 py-2">{{ $index + 1 }}</td>
                                <td class="border px-4 py-2">{{ $row->nama }}</td>
                                <td class="border px-4 py-2">{{ $row->alamat }}</td>
                                <td class="border px-4 py-2">{{ $row->telepon }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('suplier.edit', $row->id) }}"
                                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('suplier.destroy', $row->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Hapus suplier?')"
                                                class="px-3 py-1 bg-red-600 text-white rounded">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-4 text-gray-500">
                                    Tidak ada data suplier
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</x-app-layout>
