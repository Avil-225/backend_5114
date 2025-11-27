<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    @if(session('error'))
                        <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: #374151; font-weight: bold; margin-bottom: 8px;">
                                Nama Produk
                            </label>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name', $product->name) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 5px;">
                            @error('name')
                                <p style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: #374151; font-weight: bold; margin-bottom: 8px;">
                                Harga
                            </label>
                            <input type="number" 
                                   name="price" 
                                   value="{{ old('price', $product->price) }}" 
                                   step="0.01"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 5px;">
                            @error('price')
                                <p style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: #374151; font-weight: bold; margin-bottom: 8px;">
                                Stok
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   value="{{ old('stock', $product->stock) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 5px;">
                            @error('stock')
                                <p style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <button type="submit"
                                    style="background: #3b82f6; color: white; font-weight: bold; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                                Update
                            </button>
                            <a href="{{ route('products.index') }}"
                               style="background: #6b7280; color: white; font-weight: bold; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>