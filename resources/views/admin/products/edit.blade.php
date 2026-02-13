<x-app-layout>
    <div class="py-6 px-6">
        <h2 class="text-2xl font-bold mb-4">Edit Produk</h2>

        <form action="{{ route('products.update', $product->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Nama Produk</label>
                <input type="text" name="name"
                       value="{{ $product->name }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Deskripsi</label>
                <textarea name="description"
                          class="w-full border p-2 rounded">{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label>Harga</label>
                <input type="number" name="price"
                       value="{{ $product->price }}"
                       class="w-full border p-2 rounded">
            </div>

            <!-- Button Area -->
            <div class="flex items-center gap-4">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                    Update
                </button>

                <a href="{{ route('products.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</x-app-layout>