<x-app-layout>
    <div class="py-6 px-6">
        <h2 class="text-2xl font-bold mb-6">Daftar Produk</h2>

        <div class="grid grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="border rounded shadow p-4">

                    {{-- Gambar Produk --}}
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="w-full h-40 object-cover rounded mb-3">

                    <h3 class="font-bold text-lg">
                        {{ $product->name }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-2">
                        {{ $product->description }}
                    </p>

                    <p class="text-red-600 font-bold text-lg">
                        Rp {{ number_format($product->price) }}
                    </p>

                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>