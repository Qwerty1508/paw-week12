<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Data Monitor</h2>
                
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" 
                               value="{{ old('nama_produk', $product->nama_produk) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama_produk') border-red-500 @enderror">
                        @error('nama_produk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" 
                               value="{{ old('harga_satuan', $product->harga_satuan) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('harga_satuan') border-red-500 @enderror">
                        @error('harga_satuan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Deskripsi Produk</label>
                        <textarea name="deskripsi_produk" rows="4" 
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('deskripsi_produk') border-red-500 @enderror">{{ old('deskripsi_produk', $product->deskripsi_produk) }}</textarea>
                        @error('deskripsi_produk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Foto Saat Ini</label>
                        <div class="mb-3">
                            @if($product->foto_produk)
                                <img src="{{ asset('images/' . $product->foto_produk) }}" class="h-32 rounded shadow-md border">
                            @else
                                <p class="text-gray-500 italic">Belum ada foto</p>
                            @endif
                        </div>
                        <label class="block text-gray-700 font-bold mb-2">Ganti Foto Baru (Kosongkan jika tidak ingin ganti)</label>
                        <input type="file" name="foto_produk" 
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('foto_produk') border-red-500 @enderror">
                        @error('foto_produk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:underline">Batal</a>
                        <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-md hover:bg-yellow-600 shadow-lg font-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>