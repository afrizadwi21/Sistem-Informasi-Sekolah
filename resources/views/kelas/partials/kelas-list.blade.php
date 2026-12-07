@forelse ($kelas as $k)
<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition cursor-pointer"
     onclick="toggleDetail({{ $k->id_kelas }})">
    <div class="p-6">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="font-semibold text-gray-800 text-lg">{{ $k->kelas }}</h4>
                <p class="text-sm text-gray-600">{{ $k->jurusan }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                ID: {{ $k->id_kelas }}
            </span>
        </div>
    </div>

    <!-- Detail Siswa (tersembunyi secara default) -->
    <div id="detail-{{ $k->id_kelas }}" class="card-detail border-t border-gray-200 bg-gray-50 p-6">
        <div class="flex justify-between items-center mb-4">
            <h5 class="font-medium text-gray-800">Daftar Siswa</h5>
            @if(Auth::user()->role === 'Admin')
            <div class="flex space-x-2">
                <a href="{{ route('kelas.edit', $k->id_kelas) }}"
                   class="flex items-center justify-center px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                
                <button onclick="event.stopPropagation(); confirmDelete('{{ $k->id_kelas }}', '{{ $k->kelas }}')"
                        class="flex items-center justify-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
                <form id="delete-form-{{ $k->id_kelas }}" action="{{ route('kelas.hapus', $k->id_kelas) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            @endif
        </div>

        @php
            $siswaDiKelas = \App\Models\Siswa::where('id_kelas', $k->id_kelas)->get();
        @endphp

        @if($siswaDiKelas->count() > 0)
            <ul class="space-y-1.5">
                @foreach($siswaDiKelas as $s)
                    <li class="text-sm text-gray-700 flex items-start">
                        <svg class="w-3.5 h-3.5 mt-0.5 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $s->nama }}
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-gray-500 italic">Belum ada siswa di kelas ini.</p>
        @endif
    </div>
</div>
@empty
<div class="col-span-full text-center py-12">
    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
    </svg>
    <p class="text-gray-500 text-lg">Tidak ada data kelas</p>
</div>
@endforelse
