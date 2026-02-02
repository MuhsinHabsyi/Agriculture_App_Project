<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Biaya Operasional</h2>
        </div>

        <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-8" x-data="{ isMaterial: false }">
            <h3 class="text-lg font-bold mb-4 border-b pb-2">Catat Pengeluaran Baru</h3>

            <form action="{{ route('costs.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf

                <div class="space-y-4">
                    <div>
                        <x-input-label value="Deskripsi Pengeluaran" />
                        <x-text-input name="description" class="w-full mt-1" required placeholder="Contoh: Beli Pupuk Awal Musim" />
                    </div>

                    <div>
                        <x-input-label value="Total Biaya (Rp)" />
                        <x-text-input type="number" name="amount" class="w-full mt-1" required />
                    </div>

                    <div>
                        <x-input-label value="Tanggal" />
                        <x-text-input type="date" name="expense_date" class="w-full mt-1" :value="date('Y-m-d')" required />
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <x-input-label value="Kategori" />
                        <select name="category" class="w-full border-gray-300 rounded-md shadow-sm mt-1"
                            @change="isMaterial = ($event.target.value === 'purchase')">
                            <option value="general">Operasional Umum (Bensin, Makan, dll)</option>
                            <option value="labor">Upah Tenaga Kerja</option>
                            <option value="purchase">Pembelian Bahan Baku (Stok+)</option>
                            <option value="maintenance">Perawatan Alat</option>
                        </select>
                    </div>

                    <div x-show="isMaterial" x-transition class="bg-green-50 p-4 rounded-md border border-green-200">
                        <p class="text-xs text-green-700 font-bold mb-2">Update Stok Barang</p>

                        <div class="mb-3">
                            <x-input-label value="Pilih Barang" />
                            <select name="material_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">-- Pilih Material --</option>
                                @foreach($materials as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} (Satuan: {{ $m->unit }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label value="Jumlah Dibeli (Qty)" />
                            <x-text-input type="number" name="quantity" class="w-full mt-1" placeholder="Contoh: 50" />
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <x-primary-button>Simpan Biaya</x-primary-button>
                </div>
            </form>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="bg-gray-50 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Link Barang</th>
                        <th class="px-6 py-3">Jumlah (Rp)</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($costs as $cost)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($cost->expense_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $cost->description }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $cost->category == 'purchase' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($cost->category) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($cost->material)
                            <span class="text-green-600 font-bold">+{{ $cost->quantity }} {{ $cost->material->unit }}</span>
                            <span class="text-xs text-gray-500 block">{{ $cost->material->name }}</span>
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($cost->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('costs.edit', $cost) }}" class="text-blue-600 hover:underline">Edit</a>

                            <form action="{{ route('costs.destroy', $cost) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus biaya ini? Jika ini pembelian bahan, stok akan dikurangi kembali.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">
                {{ $costs->links() }}
            </div>
        </div>

    </div>
</x-app-layout>