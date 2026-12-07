@forelse ($berita as $b)
<div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
    <div class="mb-3">
        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($b->tanggal_post)->format('d M Y') }}</span>
        <h3 class="text-lg font-semibold text-gray-800 mt-1 cursor-pointer hover:text-blue-600" onclick="showDetail('{{ addslashes($b->judul) }}', '{{ addslashes($b->isi) }}', '{{ $b->nama ?? '–' }}', '{{ \Carbon\Carbon::parse($b->tanggal_post)->format('d M Y') }}')">
            {{ $b->judul }}
        </h3>
    </div>
    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
        {{ Str::limit($b->isi, 100) }}
    </p>
    @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Guru')
    <div class="flex space-x-2 pt-3 border-t border-gray-200">
        <a href="{{ route('berita.edit', $b->id_berita) }}" 
           class="flex-1 flex items-center justify-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-sm">
            Edit
        </a>
        <button onclick="confirmDelete('{{ $b->id_berita }}', '{{ addslashes($b->judul) }}')"
                class="w-full flex items-center justify-center px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm">
            Hapus
        </button>
        <form id="delete-form-{{ $b->id_berita }}" action="{{ route('berita.hapus', $b->id_berita) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
    @endif
</div>
@empty
<div class="col-span-full text-center py-12">
    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <p class="text-gray-500 text-lg">Tidak ada berita tersedia</p>
</div>
@endforelse
