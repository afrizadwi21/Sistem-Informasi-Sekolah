<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
    @forelse($siswa as $s)
    <div class="relative mt-16 mb-4 group">
        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-28 h-28 rounded-full border-4 border-white shadow-xl overflow-hidden z-20 group-hover:scale-105 transition-transform duration-300">
            @if($s->foto)
                <img src="{{ $s->foto }}" alt="{{ $s->nama }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            @endif
>
            <div class="absolute bottom-0 right-0 w-8 h-8 rounded-full flex items-center justify-center border-2 border-white {{ $s->jenis_kelamin == 'Laki-laki' ? 'bg-blue-500 text-white' : 'bg-pink-500 text-white' }} shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>/

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-lg group-hover:shadow-2xl transition-all duration-300 pt-20 pb-8 px-6 text-center h-full flex flex-col justify-between hover:-translate-y-1">
            <div>
                <h3 class="font-black text-slate-900 text-lg tracking-tight group-hover:text-blue-600 transition-colors uppercase">{{ $s->nama }}</h3>
                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">NIS: {{ $s->nis }}</p>
                
                <div class="mt-4 flex items-center justify-center text-slate-500 text-xs">
                    <svg class="w-4 h-4 mr-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="truncate">{{ $s->alamat ? Str::limit($s->alamat, 20) : 'Alamat Kosong' }}</span>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-2">
                <button onclick="showBiodata({{ json_encode($s) }})" 
                        class="flex-1 py-2 px-4 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-all font-semibold text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Biodata
                </button>
                @if(Auth::user()->role === 'Admin')
                <div class="flex flex-1 gap-2">
                    <a href="{{ route('siswa.edit', $s->id_siswa) }}" 
                       class="flex-1 py-2 px-4 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-all font-semibold text-xs flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Edit
                    </a>
                    <button onclick="confirmDelete('{{ $s->id_siswa }}')" 
                            class="flex-1 py-2 px-4 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all font-semibold text-xs flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus
                    </button>
                </div>
                @endif
                <form id="delete-form-{{ $s->id_siswa }}" action="{{ route('siswa.hapus', $s->id_siswa) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-24 text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-[2.5rem] bg-slate-50 text-slate-200 mb-8 border border-slate-100 shadow-inner">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Siswa tidak ditemukan</h3>
        <p class="text-slate-500 mt-2 max-w-sm mx-auto">Kami tidak dapat menemukan data siswa yang Anda cari.</p>
    </div>
    @endforelse
</div>
