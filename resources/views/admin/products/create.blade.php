<x-app-layout>
    <div class="py-6 px-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Produk</h2>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label>Nama Produk</label>
                <input type="text" name="name"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Deskripsi</label>
                <textarea name="description"
                          class="w-full border p-2 rounded"></textarea>
            </div>

            <div class="mb-4">
                <label>Harga</label>
                <input type="number" name="price"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Gambar Produk</label>
                <input type="file" name="image"
                class="w-full border p-2 rounded">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>