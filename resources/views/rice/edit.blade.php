<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            
            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <h3 class="text-xl font-bold text-gray-800">Edit Data Beras</h3>
                <span class="text-sm text-gray-500">ID: #{{ $rice->id }}</span>
            </div>
            
            <form action="{{ route('rice.update', $rice) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <h4 class="text-sm font-bold text-gray-500 uppercase mb-3">Informasi Umum</h4>
                    <div class="mb-4">
                        <x-input-label value="Nama Varietas" />
                        <x-text-input name="variety_name" class="w-full mt-1" :value="$rice->variety_name" required />
                    </div>
                </div>

                <div class="mb-6 bg-blue-50 p-4 rounded-md border border-blue-100">
                    <h4 class="text-sm font-bold text-blue-800 uppercase mb-3">Manajemen Harga</h4>
                    <div>
                        <x-input-label value="Harga Jual Per Kg (Rp)" />
                        <x-text-input type="number" name="price_per_kg" class="w-full mt-1 font-bold text-blue-900" :value="$rice->price_per_kg" required />
                        <p class="text-xs text-blue-600 mt-1">*Perubahan harga akan otomatis tercatat di Audit Log.</p>
                    </div>
                </div>

                <div class="mb-6 bg-red-50 p-4 rounded-md border border-red-100">
                    <h4 class="text-sm font-bold text-red-800 uppercase mb-3">Koreksi Stok (Stock Opname)</h4>
                    <p class="text-xs text-gray-600 mb-3">
                        Gunakan kolom ini <b>HANYA</b> jika terjadi kesalahan pencatatan atau beras rusak/hilang. 
                        Kosongkan jika tidak ada perubahan.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label value="Stok Tercatat (Sistem)" />
                            <input type="text" value="{{ $rice->stock_kg }} Kg" disabled class="w-full mt-1 bg-gray-200 border-gray-300 rounded-md shadow-sm text-gray-500 cursor-not-allowed">
                        </div>
                        <div>
                            <x-input-label value="Stok Fisik (Realita)" />
                            <x-text-input type="number" name="stock_correction" class="w-full mt-1 border-red-300 focus:border-red-500 focus:ring-red-500" placeholder="Masukkan angka sebenarnya..." />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <a href="{{ route('rice.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">Batal</a>
                    <x-primary-button>Simpan Perubahan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>