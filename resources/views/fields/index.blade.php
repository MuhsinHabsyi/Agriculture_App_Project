<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Lahan Pertanian</h2>
            @if(Auth::user()->role === 'owner')
                <a href="{{ route('fields.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium">
                    + Tambah Lahan Baru
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3">Nama Lahan</th>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-6 py-3">Luas (Ha)</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fields as $field)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $field->name }}</td>
                            <td class="px-6 py-4">{{ $field->location ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $field->size_hectares }} Ha</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 font-semibold leading-tight rounded-full 
                                    {{ $field->status === 'active' ? 'text-green-700 bg-green-100' : '' }}
                                    {{ $field->status === 'resting' ? 'text-yellow-700 bg-yellow-100' : '' }}
                                    {{ $field->status === 'harvest_ready' ? 'text-blue-700 bg-blue-100' : '' }}
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $field->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('fields.edit', $field) }}" class="font-medium text-blue-600 hover:underline">
                                    {{ Auth::user()->role === 'owner' ? 'Edit' : 'Update Status' }}
                                </a>
                                
                                @if(Auth::user()->role === 'owner')
                                    <form action="{{ route('fields.destroy', $field) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus lahan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">Belum ada data lahan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>