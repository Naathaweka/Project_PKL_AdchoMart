<x-app-layout>

    <div class="py-8 px-8">

        <!-- Title -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">
                Manajemen Produk
            </h2>

            <a href="{{ route('products.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow transition">
                + Tambah Produk
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border">Nama</th>
                        <th class="p-3 border">Kategori</th>
                        <th class="p-3 border">Harga</th>
                        <th class="p-3 border text-center">Gambar</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border font-medium">
                                {{ $product->name }}
                            </td>

                            <td class="p-3 border">
                                {{ ucfirst($product->category) }}
                            </td>

                            <td class="p-3 border text-blue-600 font-semibold">
                                Rp {{ number_format($product->price) }}
                            </td>

                            <td class="p-3 border text-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}"
                                         class="h-14 w-auto mx-auto rounded shadow">
                                @else
                                    <span class="text-gray-400 text-sm">
                                        Tidak ada gambar
                                    </span>
                                @endif
                            </td>

                            <td class="p-3 border text-center">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="text-blue-600 hover:underline mr-3">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Yakin mau hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-app-layout>