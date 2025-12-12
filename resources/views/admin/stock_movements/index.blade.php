<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Stock Movements</h2></x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('admin.stock_movements.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Tambah Mutasi</a>

            @if(session('success')) <div class="mb-4 text-green-600">{{ session('success') }}</div> @endif

            <div class="bg-white shadow rounded p-4">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2">Waktu</th>
                            <th class="p-2">Item</th>
                            <th class="p-2">Type</th>
                            <th class="p-2">Qty</th>
                            <th class="p-2">Note</th>
                            <th class="p-2">By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movements as $m)
                        <tr class="border-b">
                            <td class="p-2">{{ $m->created_at }}</td>
                            <td class="p-2">{{ $m->item->name ?? '-' }}</td>
                            <td class="p-2">{{ $m->type }}</td>
                            <td class="p-2">{{ $m->qty }}</td>
                            <td class="p-2">{{ $m->note }}</td>
                            <td class="p-2">{{ $m->user->name ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
