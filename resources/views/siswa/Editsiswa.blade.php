<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Edit Siswa - Sistem Akademik</title>
</head>
<body class="bg-slate-50 text-slate-900">

@include('partials.sidebar')

<main class="ml-64 min-h-screen p-12">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Perbarui Data Siswa</h2>
            <p class="text-slate-500 mt-2">Ubah informasi biodata siswa: <strong>{{ $siswa->nama }}</strong></p>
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
                <form method="POST" action="{{ route('siswa.update') }}" id="formEditSiswa">
                    @csrf
                    <input type="hidden" name="id_siswa" value="{{ $siswa->id_siswa }}">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- NIS -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" value="{{ $siswa->nis }}" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                        </div>

                        <!-- ID (Disabled) -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">ID Siswa (Terkunci)</label>
                            <input type="text" value="{{ $siswa->id_siswa }}" readonly
                                   class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl cursor-not-allowed">
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Nama Lengkap Siswa</label>
                            <input type="text" name="nama" id="inputNama" value="{{ $siswa->nama }}" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Jenis Kelamin</label>
                            <div class="relative group">
                                <select name="jenis_kelamin" required
                                        class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="space-y-2 md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700">Alamat Tempat Tinggal</label>
                            <textarea name="alamat" rows="3" placeholder="Jl. Raya No. 123, Kota..."
                                      class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all resize-none">{{ $siswa->alamat }}</textarea>
                        </div>

                         <!-- URL Foto & Preview (Modified to fit grid) -->
                         <div class="space-y-2 md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700">Foto Siswa (URL)</label>
                            <div class="flex items-start gap-6">
                                <div class="w-24 h-24 rounded-full bg-slate-100 border-2 border-white shadow-md overflow-hidden flex-shrink-0">
                                    <img id="photoPreview" src="{{ $siswa->foto ?: 'https://ui-avatars.com/api/?name='.urlencode($siswa->nama).'&background=eff6ff&color=3b82f6&size=128' }}" 
                                         alt="Preview" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <input type="url" name="foto" id="inputFoto" value="{{ $siswa->foto }}" placeholder="https://example.com/photo.jpg"
                                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                                    <p class="text-xs text-slate-400 mt-2">Biarkan kosong jika belum ada foto.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-slate-100">
                        <button type="submit" 
                                class="flex-1 px-8 py-3.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:scale-95 transition-all duration-200 font-bold shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="confirmCancel()"
                                class="flex-1 px-8 py-3.5 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 active:scale-95 transition-all duration-200 font-bold flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    // Real-time Photo Preview
    const inputFoto = document.getElementById('inputFoto');
    const inputNama = document.getElementById('inputNama');
    const photoPreview = document.getElementById('photoPreview');

    function updatePreview() {
        const url = inputFoto.value.trim();
        const nama = inputNama.value.trim() || 'Siswa Baru';
        
        if (url) {
            photoPreview.src = url;
            photoPreview.onerror = () => {
                photoPreview.src = `https://ui-avatars.com/api/?name=${encodeURI(nama)}&background=f1f5f9&color=6366f1&size=128`;
            };
        } else {
            photoPreview.src = `https://ui-avatars.com/api/?name=${encodeURI(nama)}&background=f1f5f9&color=6366f1&size=128`;
        }
    }

    inputFoto.addEventListener('input', updatePreview);
    inputNama.addEventListener('input', updatePreview);

    function confirmCancel() {
        Swal.fire({
            title: 'Batalkan Perubahan?',
            text: "Data yang telah diubah tidak akan tersimpan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Kembali',
            customClass: {
                popup: 'rounded-xl',
                confirmButton: 'rounded-xl px-5 py-2.5',
                cancelButton: 'rounded-xl px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('siswa.siswa') }}";
            }
        });
    }

    document.getElementById('formEditSiswa').onsubmit = function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
        btn.disabled = true;
    };
</script>

</body>
</html>