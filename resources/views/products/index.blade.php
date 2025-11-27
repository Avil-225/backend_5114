<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    <a href="{{ route('products.create') }}" 
                       style="background: blue; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px;">
                        Tambah Produk
                    </a>

                    <table border="1" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f3f4f6;">
                                <th style="border: 1px solid #ddd; padding: 10px;">ID</th>
                                <th style="border: 1px solid #ddd; padding: 10px;">Nama</th>
                                <th style="border: 1px solid #ddd; padding: 10px;">Harga</th>
                                <th style="border: 1px solid #ddd; padding: 10px;">Stok</th>
                                <th style="border: 1px solid #ddd; padding: 10px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">{{ $product->id }}</td>
                                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $product->name }}</td>
                                    <td style="border: 1px solid #ddd; padding: 10px;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">{{ $product->stock }}</td>
                                    <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">
                                        <a href="{{ route('products.edit', $product->id) }}" 
                                           style="background: orange; color: white; padding: 5px 15px; text-decoration: none; border-radius: 3px; display: inline-block; margin-right: 5px;">
                                            Edit
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}" 
                                              method="POST" 
                                              style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="background: red; color: white; padding: 5px 15px; border: none; border-radius: 3px; cursor: pointer;"
                                                    onclick="return confirm('Yakin hapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>