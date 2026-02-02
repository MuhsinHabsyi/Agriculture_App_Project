<x-app-layout>
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">
                {{ Auth::user()->role === 'owner' ? 'Edit Data Lahan' : 'Update Status Lahan' }}
            </h2>

            <form action="{{ route('fields.update', $field) }}" method="POST">
                @csrf
                @method('PUT')

                @php
                    $isOwner = Auth::user()->role === 'owner';
                @endphp

                <div class="mb-4">
                    <x-input-label for="name" :value="__('Nama Lahan')" />
                    <x-text-input id="name" class="block mt-1 w-full {{ !$isOwner ? 'bg-gray-100' : '' }}" 
                                  type="text" name="name" :value="$field->name" 
                                  :readonly="!$isOwner" />
                </div>

                <div class="mb-4">
                    <x-input-label for="location" :value="__('Lokasi')" />
                    <x-text-input id="location" class="block mt-1 w-full {{ !$isOwner ? 'bg-gray-100' : '' }}" 
                                  type="text" name="location" :value="$field->location" 
                                  :readonly="!$isOwner" />
                </div>

                <div class="mb-4">
                    <x-input-label for="size_hectares" :value="__('Luas Area (Ha)')" />
                    <x-text-input id="size_hectares" class="block mt-1 w-full {{ !$isOwner ? 'bg-gray-100' : '' }}" 
                                  type="number" step="0.01" name="size_hectares" :value="$field->size_hectares" 
                                  :readonly="!$isOwner" />
                </div>

                <div class="mb-4">
                    <x-input-label for="status" :value="__('Status Saat Ini')" />
                    <select name="status" id="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                        <option value="active" {{ $field->status == 'active' ? 'selected' : '' }}>Active (Sedang Tanam)</option>
                        <option value="resting" {{ $field->status == 'resting' ? 'selected' : '' }}>Resting (Istirahat)</option>
                        <option value="harvest_ready" {{ $field->status == 'harvest_ready' ? 'selected' : '' }}>Harvest Ready (Siap Panen)</option>
                    </select>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('fields.index') }}" class="text-gray-600 underline text-sm mr-4">Batal</a>
                    <x-primary-button>
                        {{ __('Update') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>