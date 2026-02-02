<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex gap-6">

        @php
        $isOwner = Auth::user()->role === 'owner';
        @endphp

        @if($isOwner)
        <div class="w-1/3">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-bold mb-4">Master Data Bahan</h3>
                <form action="{{ route('materials.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input-label value="Nama Barang" />
                        <x-text-input name="name" class="w-full mt-1" placeholder="Contoh: Pupuk Urea" required />
                    </div>
                    <div class="mb-4">
                        <x-input-label value="Tipe" />
                        <select name="type" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="fertilizer">Pupuk</option>
                            <option value="seed">Bibit</option>
                            <option value="tool">Alat Pertanian</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <x-input-label value="Satuan Unit" />
                        <x-text-input name="unit" class="w-full mt-1" placeholder="kg, liter, pcs" required />
                    </div>
                    <x-primary-button class="w-full justify-center">Simpan</x-primary-button>
                </form>
            </div>
        </div>
        @endif

        <div class="{{ $isOwner ? 'w-2/3' : 'w-full' }}">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-bold mb-4">Inventory Bahan Baku</h3>

                @if(!$isOwner)
                <p class="text-sm text-gray-500 mb-4">
                    *Berikut adalah stok tersedia untuk kegiatan operasional lapangan. Hubungi Owner jika stok menipis.
                </p>
                @endif

                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="bg-gray-50 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Tipe</th>
                            <th class="px-4 py-2">Stok Saat Ini</th>
                            @if($isOwner) <th class="px-4 py-2 text-right">Aksi</th> @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materials as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3 font-medium">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-xs uppercase">{{ $item->type }}</td>
                            <td class="px-4 py-3 font-bold text-blue-600">{{ $item->stock }} {{ $item->unit }}</td>
                            @if($isOwner)
                            <td class="px-4 py-3 text-right space-x-1">
                                <a href="{{ route('materials.edit', $item) }}" class="text-blue-600 hover:underline text-xs">Edit</a>

                                <form action="{{ route('materials.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>