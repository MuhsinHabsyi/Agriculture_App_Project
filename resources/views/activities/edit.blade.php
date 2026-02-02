<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Edit Laporan Aktivitas</h2>

            <form action="{{ route('activities.update', $activity) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <x-input-label for="field_id" :value="__('Lokasi Lahan')" />
                    <select name="field_id" id="field_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        @foreach($fields as $field)
                            <option value="{{ $field->id }}" {{ $activity->field_id == $field->id ? 'selected' : '' }}>
                                {{ $field->name }} ({{ ucfirst($field->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <x-input-label for="activity_type" :value="__('Jenis Kegiatan')" />
                    <select name="activity_type" id="activity_type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        @foreach(['Penyiraman', 'Pemupukan', 'Pembersihan Gulma', 'Penyemprotan Hama', 'Pengecekan Rutin', 'Panen', 'Lainnya'] as $type)
                            <option value="{{ $type }}" {{ $activity->activity_type == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <x-input-label for="activity_date" :value="__('Tanggal Kegiatan')" />
                    <x-text-input id="activity_date" class="block mt-1 w-full" type="date" name="activity_date" :value="$activity->activity_date" required />
                </div>

                <div class="mb-4">
                    <x-input-label for="description" :value="__('Catatan Detail (Opsional)')" />
                    <textarea name="description" id="description" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ $activity->description }}</textarea>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('activities.index') }}" class="text-gray-600 underline text-sm mr-4">Batal</a>
                    <x-primary-button>
                        {{ __('Update Laporan') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>