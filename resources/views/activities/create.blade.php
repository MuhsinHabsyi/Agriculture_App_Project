<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Lapor Aktivitas Lapangan</h2>

            <form action="{{ route('activities.store') }}" method="POST" x-data="{ activityType: '' }">
                @csrf

                <div class="mb-4">
                    <x-input-label for="field_id" :value="__('Lokasi Lahan')" />
                    <select name="field_id" id="field_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        <option value="" disabled selected>-- Pilih Lahan --</option>
                        @foreach($fields as $field)
                        <option value="{{ $field->id }}">{{ $field->name }} ({{ ucfirst($field->status) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <x-input-label for="activity_type" :value="__('Jenis Kegiatan')" />
                    <select name="activity_type" id="activity_type" x-model="activityType" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        <option value="" disabled selected>-- Pilih Jenis --</option>
                        <option value="Penanaman">Penanaman (Pakai Bibit)</option>
                        <option value="Penyiraman">Penyiraman</option>
                        <option value="Pemupukan">Pemupukan (Pakai Pupuk)</option>
                        <option value="Pembersihan Gulma">Pembersihan Gulma</option>
                        <option value="Penyemprotan Hama">Penyemprotan Hama</option>
                        <option value="Pengecekan Rutin">Pengecekan Rutin</option>
                        <option value="Panen">Panen</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-md"
                    x-show="activityType === 'Penanaman' || activityType === 'Pemupukan'"
                    style="display: none;">

                    <h3 class="text-sm font-bold text-yellow-800 mb-3">Penggunaan Bahan Baku</h3>

                    <div x-show="activityType === 'Penanaman'">
                        <x-input-label value="Pilih Bibit" />
                        <select name="material_id" class="w-full border-gray-300 rounded-md shadow-sm mt-1" :required="activityType === 'Penanaman'" :disabled="activityType !== 'Penanaman'">
                            <option value="">-- Pilih Stok Bibit --</option>
                            @foreach($seeds as $seed)
                            <option value="{{ $seed->id }}">{{ $seed->name }} (Sisa: {{ $seed->stock }} {{ $seed->unit }})</option>
                            @endforeach
                        </select>
                        @if($seeds->isEmpty())
                        <p class="text-red-500 text-xs mt-1">*Stok Bibit Kosong. Hubungi Owner.</p>
                        @endif
                    </div>

                    <div x-show="activityType === 'Pemupukan'" class="mt-2">
                        <x-input-label value="Pilih Pupuk" />
                        <select name="material_id" class="w-full border-gray-300 rounded-md shadow-sm mt-1" :required="activityType === 'Pemupukan'" :disabled="activityType !== 'Pemupukan'">
                            <option value="">-- Pilih Stok Pupuk --</option>
                            @foreach($fertilizers as $fert)
                            <option value="{{ $fert->id }}">{{ $fert->name }} (Sisa: {{ $fert->stock }} {{ $fert->unit }})</option>
                            @endforeach
                        </select>
                        @if($fertilizers->isEmpty())
                        <p class="text-red-500 text-xs mt-1">*Stok Pupuk Kosong. Hubungi Owner.</p>
                        @endif
                    </div>

                    <div class="mt-3">
                        <x-input-label value="Jumlah yang Dipakai" />
                        <x-text-input type="number" name="material_quantity_used" class="w-full mt-1" placeholder="Contoh: 10" />
                        <p class="text-xs text-gray-500 mt-1">*Pastikan satuan sesuai (kg/liter/pcs)</p>
                        <x-input-error :messages="$errors->get('material_quantity_used')" class="mt-2" />
                    </div>
                </div>

                <div class="mb-4">
                    <x-input-label for="activity_date" :value="__('Tanggal Kegiatan')" />
                    <x-text-input id="activity_date" class="block mt-1 w-full" type="date" name="activity_date" :value="date('Y-m-d')" required />
                </div>

                <div class="mb-4">
                    <x-input-label for="description" :value="__('Catatan Detail')" />
                    <textarea name="description" id="description" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" placeholder="Keterangan tambahan..."></textarea>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('activities.index') }}" class="text-gray-600 underline text-sm mr-4">Batal</a>
                    <x-primary-button>
                        {{ __('Simpan Laporan') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>