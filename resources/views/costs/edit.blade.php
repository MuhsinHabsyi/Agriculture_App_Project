<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg" 
             x-data="{ isMaterial: '{{ $cost->category }}' === 'purchase' }">
            
            <h3 class="text-lg font-bold mb-4 border-b pb-2">Edit Data Biaya</h3>
            
            <form action="{{ route('costs.update', $cost) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <x-input-label value="Deskripsi" />
                        <x-text-input name="description" class="w-full mt-1" :value="$cost->description" required />
                    </div>
                    <div>
                        <x-input-label value="Total Biaya (Rp)" />
                        <x-text-input type="number" name="amount" class="w-full mt-1" :value="$cost->amount" required />
                    </div>
                    <div>
                        <x-input-label value="Tanggal" />
                        <x-text-input type="date" name="expense_date" class="w-full mt-1" :value="$cost->expense_date" required />
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <x-input-label value="Kategori" />
                        <select name="category" class="w-full border-gray-300 rounded-md shadow-sm mt-1" 
                                @change="isMaterial = ($event.target.value === 'purchase')">
                            <option value="general" {{ $cost->category == 'general' ? 'selected' : '' }}>Operasional Umum</option>
                            <option value="labor" {{ $cost->category == 'labor' ? 'selected' : '' }}>Upah Tenaga Kerja</option>
                            <option value="purchase" {{ $cost->category == 'purchase' ? 'selected' : '' }}>Pembelian Bahan Baku</option>
                            <option value="maintenance" {{ $cost->category == 'maintenance' ? 'selected' : '' }}>Perawatan Alat</option>
                        </select>
                    </div>

                    <div x-show="isMaterial" class="bg-green-50 p-4 rounded-md border border-green-200">
                        <p class="text-xs text-green-700 font-bold mb-2">Koreksi Stok Barang</p>
                        <div class="mb-3">
                            <x-input-label value="Pilih Barang" />
                            <select name="material_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">-- Pilih Material --</option>
                                @foreach($materials as $m)
                                    <option value="{{ $m->id }}" {{ $cost->material_id == $m->id ? 'selected' : '' }}>
                                        {{ $m->name }} ({{ $m->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label value="Jumlah (Qty)" />
                            <x-text-input type="number" name="quantity" class="w-full mt-1" :value="$cost->quantity" />
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end gap-2">
                    <a href="{{ route('costs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">Batal</a>
                    <x-primary-button>Update Biaya</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>