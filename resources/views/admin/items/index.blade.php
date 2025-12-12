<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Data Barang</h2>
    </x-slot>

    <div class="p-6">

            <a href="{{ route('items.pdf') }}" 
                class="px-4 py-2 bg-red-600 text-white rounded">
                    Cetak PDF
            </a>

        <table class="w-full mt-4 bg-white shadow rounded">
            <thead>
                <tr class="border-b">
                    <th class="p-3">Nama</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="border-b">
                        <td class="p-3">{{ $item->nama }}</td>
                        <td class="p-3">{{ $item->stok }}</td>
                        <td class="p-3">{{ $item->harga }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.items.edit', $item->id) }}"
                               class="text-blue-600">Edit</a>

                            <form action="{{ route('admin.items.destroy', $item->id) }}"
                                  method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 ml-2"
                                        onclick="return confirm('Hapus barang?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
