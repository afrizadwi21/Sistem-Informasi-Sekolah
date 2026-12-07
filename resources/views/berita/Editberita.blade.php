<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Edit Berita</title>
</head>
<body class="bg-slate-50 text-slate-900">

@include('partials.sidebar')

<main class="ml-72 min-h-screen p-12">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Berita</h2>
            <p class="text-slate-500 mt-2">Perbarui informasi berita.</p>
        </div>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#4f46e5',
                    customClass: { popup: 'rounded-xl' }
                });
            </script>
        @endif

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-10">
                <form action="{{ route('berita.update') }}" method="POST" id="formEditBerita">
                    @csrf
                    <input type="hidden" name="id_edit" value="{{ $berita->id_berita }}">
                    
                    <div class="grid grid-cols-1 gap-8 mb-8">
                        <!-- Judul -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Judul Berita</label>
                            <input type="text" name="judul" value="{{ $berita->judul }}" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                        </div>

                        <!-- Penulis (Guru) -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Penulis (Guru)</label>
                            <div class="relative group">
                                <select name="id_guru" required 
                                        class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    <option value="">-- Pilih Penulis --</option>
                                    @foreach($ar_guru as $g)
                                        <option value="{{ $g->id_guru }}" {{ $g->id_guru == $berita->id_guru ? 'selected' : '' }}>
                                            {{ $g->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal Post -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Tanggal Posting</label>
                            <input type="date" name="tanggal_post" value="{{ $berita->tanggal_post }}" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                        </div>

                        <!-- Isi Berita -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Isi Berita</label>
                            <textarea name="isi" rows="6" required
                                      class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">{{ $berita->isi }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-slate-100">
                        <button type="submit" 
                                class="flex-1 px-8 py-3.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:scale-95 transition-all duration-200 font-bold shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('berita.Berita') }}"
                           class="flex-1 px-8 py-3.5 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 active:scale-95 transition-all duration-200 font-bold text-center flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    document.getElementById('formEditBerita').onsubmit = function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
        btn.disabled = true;
    };
</script>

</body>
</html>