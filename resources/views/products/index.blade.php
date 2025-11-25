<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-4 flex justify-end">
                        @auth
                            <a href="{{ route('products.create') }}"
                               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Tambah Produk
                            </a>
                        @endauth
                    </div>

                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b font-medium">
                            <tr>
                                <th class="px-3 py-2">Nama</th>
                                <th class="px-3 py-2">Harga</th>
                                <th class="px-3 py-2">Stok</th>
                                @auth
                                    <th class="px-3 py-2">Aksi</th>
                                @endauth
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $product->name }}</td>
                                    <td class="px-3 py-2">Rp {{ number_format($product->price,0,',','.') }}</td>
                                    <td class="px-3 py-2">{{ $product->stock }}</td>
                                    @auth
                                        <td class="px-3 py-2 space-x-2">
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="text-blue-600 hover:underline">Edit</a>

                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Yakin hapus?')"
                                                        class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endauth
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-2">Belum ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
