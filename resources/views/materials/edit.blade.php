<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h3 class="text-lg font-bold mb-4">Edit Master Data Bahan</h3>
            
            <form action="{{ route('materials.update', $material) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <x-input-label value="Nama Barang" />
                    <x-text-input name="name" class="w-full mt-1" :value="$material->name" required />
                </div>
                
                <div class="mb-4">
                    <x-input-label value="Tipe" />
                    <select name="type" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="fertilizer" {{ $material->type == 'fertilizer' ? 'selected' : '' }}>Pupuk</option>
                        <option value="seed" {{ $material->type == 'seed' ? 'selected' : '' }}>Bibit</option>
                        <option value="tool" {{ $material->type == 'tool' ? 'selected' : '' }}>Alat Pertanian</option>
                        <option value="other" {{ $material->type == 'other' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="mb-4">
                    <x-input-label value="Stok Saat Ini (Stock Opname)" />
                    <x-text-input type="number" name="stock" class="w-full mt-1 bg-gray-100" :value="$material->stock" />
                    <p class="text-xs text-gray-500 mt-1">*Ubah hanya jika terjadi selisih fisik.</p>
                </div>

                <div class="mb-4">
                    <x-input-label value="Satuan Unit" />
                    <x-text-input name="unit" class="w-full mt-1" :value="$material->unit" required />
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('materials.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">Batal</a>
                    <x-primary-button>Update</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>