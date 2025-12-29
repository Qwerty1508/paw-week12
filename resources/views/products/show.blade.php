<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <div class="flex justify-between items-center mb-8 border-b pb-4">
                    <h2 class="text-3xl font-extrabold text-gray-800">Detail Monitor</h2>
                    <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                        ← Kembali ke Daftar
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="flex justify-center">
                        @if($product->foto_produk)
                            <img src="{{ asset('images/' . $product->foto_produk) }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 class="rounded-xl shadow-2xl w-full max-w-sm object-cover border border-gray-100">
                        @else
                            <div class="bg-gray-100 w-full max-w-sm h-80 flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300">
                                <span class="text-gray-400 italic">Foto Tidak Tersedia</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col">
                        <div class="mb-6">
                            <span class="text-xs font-bold uppercase tracking-widest text-blue-500">Nama Produk</span>
                            <h1 class="text-4xl font-bold text-gray-900 mt-1">{{ $product->nama_produk }}</h1>
                        </div>

                        <div class="mb-6">
                            <span class="text-xs font-bold uppercase tracking-widest text-gray-500">Harga Satuan</span>
                            <p class="text-3xl font-extrabold text-blue-600 mt-1">
                                Rp {{ number_format($product->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-xl mb-8 border border-gray-100">
                            <span class="text-xs font-bold uppercase tracking-widest text-gray-500 block mb-2">Deskripsi Lengkap</span>
                            <p class="text-gray-700 leading-relaxed text-lg">
                                {{ $product->deskripsi_produk }}
                            </p>
                        </div>

                        @if(Auth::user()->role == 'admin')
                        <div class="mt-auto flex gap-4">
                            <a href="{{ route('products.edit', $product->id) }}" 
                               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200">
                                Edit Data
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" 
                                  method="POST" 
                                  class="flex-1"
                                  onsubmit="return confirm('Kamu yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200">
                                    Hapus Produk
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>