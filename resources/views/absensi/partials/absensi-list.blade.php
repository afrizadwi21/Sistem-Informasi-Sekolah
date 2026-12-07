@forelse ($absensi as $a)
<div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center space-x-3">
            <div>
                <h4 class="font-semibold text-gray-800">{{ $a->siswa ? $a->siswa->nama : '–' }}</h4>
                <p class="text-xs text-gray-500">NIS: {{ $a->siswa ? $a->siswa->nis : '–' }}</p>
                <p class="text-sm text-gray-600 font-medium">
                    {{ $a->kelas ? $a->kelas->kelas : '–' }}
                </p>
            </div>
        </div>

             @php
            $statusColors = [
                'Hadir' => 'bg-green-100 text-green-800',
                'Sakit' => 'bg-yellow-100 text-yellow-800',
                'Izin' => 'bg-blue-100 text-blue-800',
                'Alpha' => 'bg-red-100 text-red-800',
            ];
            $colorClass = $statusColors[$a->status] ?? 'bg-gray-100 text-gray-800';
        @endphp
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colorClass }}">
            {{ $a->status }}
        </span>
    </div>

    <div class="mb-4">
        <p class="text-sm text-gray-600">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}
        </p>
    </div>

    @if(Auth::user()->role !== 'Siswa')
    <div class="flex space-x-2 pt-4 border-t border-gray-200">
        <a href="{{ route('absensi.edit', $a->id_absensi) }}" 
           class="flex-1 flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
        <button onclick="confirmDelete('{{ $a->id_absensi }}')" class="flex-1 flex items-center justify-center px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus
        </button>
        <form id="delete-form-{{ $a->id_absensi }}" action="{{ route('absensi.hapus', $a->id_absensi) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
    @endif
</div>
@empty
<div class="col-span-full text-center py-12">
    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
    </svg>
    <p class="text-gray-500 text-lg">Tidak ada data absensi</p>
</div>
@endforelse