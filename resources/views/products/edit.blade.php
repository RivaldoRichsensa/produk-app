<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Pesan error umum --}}
                    @if (session('error'))
                        <div class="mb-4 text-sm text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $product->name) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-2 py-1">
                            @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga</label>
                            <input type="number" name="price"
                                   value="{{ old('price', $product->price) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-2 py-1">
                            @error('price')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stock"
                                   value="{{ old('stock', $product->stock) }}"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-2 py-1">
                            @error('stock')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BAGIAN TOMBOL --}}
                        <div class="flex justify-end gap-2 pt-4">
                            <button type="submit"
                                style="background:#16a34a;color:white;padding:0.5rem 1.25rem;border-radius:0.375rem;">
                                Update
                            </button>

                            <a href="{{ route('products.index') }}"
                               style="background:#e5e7eb;color:#111827;padding:0.5rem 1.25rem;border-radius:0.375rem;display:inline-block;text-decoration:none;">
                                Kembali
                            </a>
                        </div>
                        {{-- END BAGIAN TOMBOL --}}
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
