<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row gap-6">

            <div class="w-full md:w-1/3">

                @if(Auth::user()->role === 'staff')
                <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6 border-l-4 border-green-500">
                    <h3 class="text-lg font-bold mb-4 text-green-800">Lapor Panen Masuk</h3>
                    <form action="{{ route('rice.harvest') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <x-input-label value="Pilih Varietas Beras" />
                            <select name="rice_inventory_id" class="w-full border-gray-300 rounded-md shadow-sm mt-1" required>
                                @foreach($stocks as $stock)
                                <option value="{{ $stock->id }}">{{ $stock->variety_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <x-input-label value="Berat Bersih (Kg)" />
                            <x-text-input type="number" name="amount_kg" class="w-full mt-1" placeholder="Contoh: 1000" required />
                        </div>
                        <div class="mb-4">
                            <x-input-label value="Tanggal Masuk Gudang" />
                            <x-text-input type="date" name="harvest_date" class="w-full mt-1" :value="date('Y-m-d')" required />
                        </div>
                        <x-primary-button class="w-full justify-center">Simpan Stok</x-primary-button>
                    </form>
                </div>
                @endif

                @if(Auth::user()->role === 'owner')
                <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6 border-l-4 border-blue-500">
                    <h3 class="text-lg font-bold mb-4 text-blue-800">Varietas Baru</h3>
                    <form action="{{ route('rice.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <x-input-label value="Nama Varietas" />
                            <x-text-input name="variety_name" class="w-full mt-1" placeholder="Contoh: Rojolele Super" required />
                        </div>
                        <div class="mb-4">
                            <x-input-label value="Harga Awal (Per Kg)" />
                            <x-text-input type="number" name="price_per_kg" class="w-full mt-1" placeholder="Rp" required />
                        </div>
                        <x-primary-button class="w-full justify-center">Tambah Katalog</x-primary-button>
                    </form>
                </div>

                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <h4 class="text-sm font-bold text-gray-500 uppercase mb-3">Audit Log Harga</h4>
                    <ul class="space-y-3 text-sm">
                        @forelse($histories as $history)
                        <li class="border-b pb-2">
                            <span class="font-bold text-gray-700">{{ $history->inventory->variety_name }}</span><br>
                            <span class="text-red-500 line-through text-xs">Rp {{ number_format($history->old_price) }}</span>
                            <span class="text-gray-400">-></span>
                            <span class="text-green-600 font-bold">Rp {{ number_format($history->new_price) }}</span>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $history->changed_at }} by {{ $history->user->name }}
                            </div>
                        </li>
                        @empty
                        <li class="text-gray-400 text-xs">Belum ada perubahan harga.</li>
                        @endforelse
                    </ul>
                </div>
                @endif

            </div>

            <div class="w-full md:w-2/3">

                @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
                @endif

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Gudang Beras (Siap Jual)</h3>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Live Stock</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="bg-gray-50 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3">Varietas</th>
                                    <th class="px-6 py-3 text-right">Stok (Kg)</th>
                                    <th class="px-6 py-3 text-right">Harga / Kg</th>
                                    <th class="px-6 py-3 text-right">Panen Terakhir</th>

                                    @if(Auth::user()->role === 'owner')
                                    <th class="px-6 py-3 text-center" width="20%">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stocks as $rice)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $rice->variety_name }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-lg font-bold {{ $rice->stock_kg > 0 ? 'text-green-600' : 'text-red-500' }}">
                                            {{ number_format($rice->stock_kg, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-700">
                                        Rp {{ number_format($rice->price_per_kg, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs">
                                        {{ $rice->last_harvest_date ? \Carbon\Carbon::parse($rice->last_harvest_date)->format('d M Y') : '-' }}
                                    </td>

                                    @if(Auth::user()->role === 'owner')
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center gap-2">

                                            <a href="{{ route('rice.edit', $rice) }}" class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium hover:bg-blue-100 transition">
                                                Edit
                                            </a>

                                            
                                            <form action="{{ route('rice.destroy', $rice) }}" method="POST" onsubmit="return confirm('Hapus varietas ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium hover:bg-red-100 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                            

                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-400">Gudang kosong. Owner perlu tambah varietas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
</x-app-layout>