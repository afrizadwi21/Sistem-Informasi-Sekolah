<div class="space-y-4 p-6">
    @forelse($nilai as $n)
    <div class="flex items-center justify-between p-4 bg-white border border-slate-100 rounded-3xl shadow-sm hover:shadow-md hover:border-indigo-100 transition-all group">
        <div class="flex items-center gap-5">

            <div class="relative">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xl group-hover:scale-105 transition-transform">
                    {{ substr($n->siswa->nama, 0, 1) }}
                </div>
                <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full border-4 border-white {{ $n->nilai_akhir >= 75 ? 'bg-green-500' : 'bg-red-500' }}"></div>
            </div>

            <div>
                <h3 class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $n->siswa->nama }}</h3>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-xs font-medium text-slate-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        {{ $n->mapel->nama_mapel }}
                    </span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    <span class="text-[10px] text-slate-400 font-mono">ID: {{ $n->id_nilai }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-6">
       
            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Nilai Akhir</p>
                <p class="text-2xl font-black {{ $n->nilai_akhir >= 75 ? 'text-green-600' : 'text-red-600' }}">
                    {{ number_format($n->nilai_akhir, 1) }}
                </p>
            </div>

            <div class="flex items-center gap-2 bg-slate-50 p-1.5 rounded-2xl group-hover:bg-white transition-colors">
                <button onclick="showDetail({{ json_encode($n->load(['siswa', 'mapel'])) }})" 
                        class="p-2.5 text-slate-500 hover:text-indigo-600 hover:bg-slate-50 rounded-xl transition-all"
                        title="Lihat Detail">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                @if(Auth::user()->role !== 'Siswa')
                <a href="{{ route('nilai.edit', $n->id_nilai) }}" 
                   class="p-2.5 text-slate-500 hover:text-indigo-600 hover:bg-slate-50 rounded-xl transition-all"
                   title="Edit Nilai">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </a>
                <button onclick="confirmDelete('{{ $n->id_nilai }}')" 
                        class="p-2.5 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all"
                        title="Hapus Nilai">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
                <form id="delete-form-{{ $n->id_nilai }}" action="{{ route('nilai.hapus', $n->id_nilai) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="py-20 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-100 text-slate-300 mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900">Data tidak ditemukan</h3>
        <p class="text-slate-500 mt-2">Gunakan kata kunci pencarian yang berbeda untuk menemukan data nilai.</p>
    </div>
    @endforelse
</div>
