<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <p class="mb-6 text-gray-700">You're logged in!</p>

                    <h3 class="font-semibold text-lg mb-4">Daftar Produk</h3>

                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b font-medium">
                            <tr>
                                <th class="px-3 py-2">Nama</th>
                                <th class="px-3 py-2">Harga</th>
                                <th class="px-3 py-2">Stok</th>
                                <th class="px-3 py-2">Gambar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $product->name }}</td>
                                    <td class="px-3 py-2">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-2">{{ $product->stock }}</td>
                                    <td class="px-3 py-2">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/products/'.$product->image) }}"
                                                 class="w-14 h-14 object-cover rounded">
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-gray-500">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
