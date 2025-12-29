<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b pb-4 gap-4">
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
                    
                    <form action="{{ route('products.index') }}" method="GET" class="flex w-full md:w-auto gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" 
                               placeholder="Cari nama monitor..." 
                               class="border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 w-full md:w-64">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                            Cari
                        </button>
                        @if($search)
                            <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition text-center">
                                Reset
                            </a>
                        @endif
                    </form>

                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-200">
                        + Tambah Produk
                    </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 uppercase text-xs leading-normal">
                                <th class="border p-3 text-center">Foto</th>
                                <th class="border p-3 text-left">Nama Produk</th>
                                <th class="border p-3 text-left">Harga</th>
                                <th class="border p-3 text-left">Deskripsi</th>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            @forelse ($products as $product)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-150">
                                <td class="border p-3 text-center">
                                    @if($product->foto_produk)
                                        <img src="{{ asset('images/' . $product->foto_produk) }}" alt="{{ $product->nama_produk }}" class="w-16 h-16 object-cover rounded shadow-sm mx-auto">
                                    @else
                                        <span class="text-gray-400 italic">No Photo</span>
                                    @endif
                                </td>
                                <td class="border p-3 font-semibold text-gray-800">{{ $product->nama_produk }}</td>
                                <td class="border p-3 text-blue-600 font-bold">
                                    Rp {{ number_format($product->harga_satuan, 0, ',', '.') }}
                                </td>
                                <td class="border p-3 max-w-xs truncate">{{ $product->deskripsi_produk }}</td>
                                <td class="border p-3 text-center">
                                    <div class="flex justify-center gap-4">
                                        <a href="{{ route('products.show', $product->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                        
                                        @if(Auth::user()->role == 'admin')
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Kamu yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="border p-6 text-center text-gray-500 italic">
                                    Tidak ada produk yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $products->appends(['search' => $search])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>