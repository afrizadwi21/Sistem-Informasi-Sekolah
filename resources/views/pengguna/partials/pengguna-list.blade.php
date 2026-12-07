<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($pengguna as $p)
    <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                <h3 class="font-bold text-lg text-gray-900">{{ $p->username }}</h3>
                <p class="text-sm text-gray-500 mt-1">ID: #{{ $p->id_user }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                @if($p->role === 'Admin') bg-blue-100 text-blue-700
                @elseif($p->role === 'Guru') bg-purple-100 text-purple-700
                @else bg-green-100 text-green-700
                @endif">
                {{ $p->role }}
            </span>
        </div>

        <div class="space-y-2 mb-4">
            @if($p->role === 'Guru' && $p->guru)
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-medium">{{ $p->guru->nama }}</span>
                </div>
            @elseif($p->role === 'Siswa' && $p->siswa)
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-medium">{{ $p->siswa->nama }}</span>
                </div>
            @endif
        </div>

        <div class="flex gap-2 pt-4 border-t border-gray-200">
            <a href="{{ route('pengguna.edit', $p->id_user) }}" 
               class="flex-1 flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <button onclick="confirmDelete('{{ $p->id_user }}')" 
                    class="flex-1 flex items-center justify-center px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus
            </button>
            <form id="delete-form-{{ $p->id_user }}" action="{{ route('pengguna.hapus', $p->id_user) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full py-24 text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-50 text-slate-200 mb-8 border border-slate-100">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </div>
        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Pengguna tidak ditemukan</h3>
        <p class="text-slate-500 mt-2 max-w-sm mx-auto">Tidak ada data pengguna yang sesuai dengan pencarian Anda.</p>
    </div>
    @endforelse
</div>
