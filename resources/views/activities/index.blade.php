<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Catatan Aktivitas Harian</h2>
            <a href="{{ route('activities.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-medium">
                + Input Aktivitas
            </a>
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
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Lahan</th>
                            <th class="px-6 py-3">Aktivitas</th>
                            <th class="px-6 py-3">Deskripsi</th>
                            <th class="px-6 py-3">Petugas</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-500">
                                    {{ $activity->field->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-blue-600">
                                {{ $activity->activity_type }}

                                @if($activity->material)
                                <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Used: {{ $activity->material->name }} ({{ $activity->material_quantity_used }} {{ $activity->material->unit }})
                                </div>
                                @endif

                                <div class="text-xs text-gray-400 font-normal mt-1">{{ Str::limit($activity->description, 30) }}</div>
                            </td>
                            <td class="px-6 py-4">{{ Str::limit($activity->description, 50) }}</td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                {{ $activity->user->name }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if(Auth::user()->role === 'owner' || Auth::id() === $activity->user_id)
                                <a href="{{ route('activities.edit', $activity) }}" class="text-blue-600 hover:underline">Edit</a>

                                <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus laporan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">Belum ada aktivitas tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</x-app-layout>