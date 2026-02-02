<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Tambah Lahan Baru</h2>

            <form action="{{ route('fields.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <x-input-label for="name" :value="__('Nama Lahan / Blok')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="location" :value="__('Lokasi (Opsional)')" />
                    <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" />
                </div>

                <div class="mb-4">
                    <x-input-label for="size_hectares" :value="__('Luas Area (Hektar)')" />
                    <x-text-input id="size_hectares" class="block mt-1 w-full" type="number" step="0.01" name="size_hectares" required />
                </div>

                <div class="mb-4">
                    <x-input-label for="status" :value="__('Status Awal')" />
                    <select name="status" id="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                        <option value="active">Active (Sedang Tanam)</option>
                        <option value="resting">Resting (Istirahat)</option>
                        <option value="harvest_ready">Harvest Ready (Siap Panen)</option>
                    </select>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('fields.index') }}" class="text-gray-600 underline text-sm mr-4">Batal</a>
                    <x-primary-button>
                        {{ __('Simpan Data') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>