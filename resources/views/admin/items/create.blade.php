<x-app-layout>
    <x-slot name="title">Add product</x-slot>

    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Add product</h1>

        <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- GRID 2 KOLOM -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- KOLOM KIRI -->
                <div class="space-y-4">
                    <div>
                        <label class="block mb-1 font-semibold">Name*</label>
                        <input type="text" name="name"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full border rounded-lg p-3 bg-gray-50"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">Category*</label>
                        <input type="text" name="category"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">Price*</label>
                        <input type="number" name="price"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>
                </div>

                <!-- KOLOM KANAN -->
                <div class="space-y-4">

                    <div>
                        <label class="block mb-1 font-semibold">Item code*</label>
                        <input type="text" name="code"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">Stock size*</label>
                        <input type="number" name="stock"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">Stores availability*</label>
                        <select name="store" class="w-full border rounded-lg p-3 bg-gray-50">
                            <option value="" disabled selected>Select store…</option>
                            <option>Warehouse A</option>
                            <option>Warehouse B</option>
                        </select>
                    </div>

                    <!-- AREA UPLOAD FOTO -->
                    <div class="space-y-2">
                        <label class="block font-semibold">Product photos*</label>

                        <div class="border rounded-xl p-4 bg-gray-50 flex justify-center items-center">
                            <img id="preview" src="" class="w-40 h-40 object-cover rounded-lg hidden">
                            <span id="placeholder" class="text-gray-400">No image selected</span>
                        </div>

                        <input type="file" name="photo" accept="image/*"
                               onchange="loadPreview(event)"
                               class="w-full border rounded-lg p-3 bg-gray-50">
                    </div>

                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-center pt-4">
                <button class="px-8 py-3 bg-purple-600 text-white rounded-full font-semibold">
                    Save product
                </button>
            </div>

        </form>
    </div>

    <!-- SCRIPT PREVIEW FOTO -->
    <script>
        function loadPreview(event) {
            let preview = document.getElementById('preview');
            let placeholder = document.getElementById('placeholder');

            preview.src = URL.createObjectURL(event.target.files[0]);
            preview.classList.remove('hidden');
            placeholder.style.display = 'none';
        }
    </script>

</x-app-layout>
