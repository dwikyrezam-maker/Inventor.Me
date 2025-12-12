<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Tambah Mutasi Stok</h2></x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form action="{{ route('admin.stock_movements.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Item</label>
                        <select name="item_id" required class="w-full border p-2">
                            <option value="">-- pilih item --</option>
                            @foreach($items as $it)
                                <option value="{{ $it->id }}">{{ $it->name }} (stok: {{ $it->stock }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Type</label>
                        <select name="type" required class="w-full border p-2">
                            <option value="in">Masuk</option>
                            <option value="out">Keluar</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Qty</label>
                        <input type="number" name="qty" min="1" required class="w-full border p-2" />
                    </div>

                    <div class="mb-3">
                        <label>Catatan</label>
                        <textarea name="note" class="w-full border p-2"></textarea>
                    </div>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
