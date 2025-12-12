<x-layouts.admin>

    <x-slot name="title">Tambah Barang</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Tambah Barang</h1>

        <a href="{{ route('admin.items.index') }}"
           class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded-lg shadow-md space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Nama *</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Kode Barang *</label>
            <input type="text" name="item_code" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div>
            <label class="block font-semibold">Stok *</label>
            <input type="number" name="stock" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Harga *</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Kategori *</label>
            <select name="category_id" class="w-full border rounded px-3 py-2" required>
                <option disabled selected>Pilih kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Foto Produk</label>
            <input type="file" name="photo">
        </div>

        <button class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded">
            Simpan Barang
        </button>

    </form>

</x-layouts.admin>
