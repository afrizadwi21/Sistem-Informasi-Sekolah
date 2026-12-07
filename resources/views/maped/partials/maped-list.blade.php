@forelse ($mapelDiampu as $m)
<div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition flex flex-col justify-between">
    <div>
        <div class="flex items-start justify-between mb-4">
            <div>
                <h4 class="font-semibold text-gray-800">{{ $m->nama_guru }}</h4>
                <p class="text-xs text-gray-500 font-mono">ID Ampu: {{ $m->id_ampu }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                Pengampu
            </span>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex items-center text-sm text-gray-600">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span>Kelas: <strong>{{ $m->nama_kelas }}</strong></span>
            </div>
            <div class="flex items-center text-sm text-gray-600">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>Mata Pelajaran: <strong>{{ $m->nama_mapel }}</strong></span>
            </div>
        </div>
    </div>

    @if(Auth::user()->role === 'Admin')
    <div class="flex space-x-2 pt-4 border-t border-gray-200">
        <a href="{{ route('maped.edit', $m->id_ampu) }}" 
           class="flex-1 flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
        <button onclick="confirmDelete('{{ $m->id_ampu }}')" class="flex-1 flex items-center justify-center px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus
        </button>
        <form id="delete-form-{{ $m->id_ampu }}" action="{{ route('maped.hapus', $m->id_ampu) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
    @endif
</div>
@empty
<div class="col-span-full text-center py-20">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </div>
    <h3 class="text-lg font-semibold text-slate-900">Tidak ada data pengampu</h3>
    <p class="text-slate-500">Coba gunakan kata kunci pencarian yang berbeda atau tambahkan data baru.</p>
</div>
@endforelse
