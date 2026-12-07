<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Edit Nilai Siswa</title>
</head>
<body class="bg-slate-50 text-slate-900">

@include('partials.sidebar')

<main class="ml-72 min-h-screen p-12">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Nilai</h2>
            <p class="text-slate-500 mt-2">Perbarui hasil evaluasi untuk <strong>{{ $nilai->siswa->nama ?? 'Siswa' }}</strong>.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-10">
                <form method="POST" action="{{ route('nilai.update') }}" id="formEditNilai">
                    @csrf
                    <input type="hidden" name="id_edit" value="{{ $nilai->id_nilai }}">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- Siswa -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Nama Siswa</label>
                            <div class="relative group">
                                <select name="id_siswa" required 
                                        class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id_siswa }}" {{ $s->id_siswa == $nilai->id_siswa ? 'selected' : '' }}>{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Mapel -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Mata Pelajaran</label>
                            <div class="relative group">
                                <select name="id_mapel" required 
                                        class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($mapel as $m)
                                        <option value="{{ $m->id_mapel }}" {{ $m->id_mapel == $nilai->id_mapel ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Nilai UTS -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Nilai UTS (0-100)</label>
                            <input type="number" name="nilai_uts" value="{{ $nilai->nilai_uts }}" min="0" max="100" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all"
                                   id="nilai_uts" oninput="hitungNilaiAkhir()">
                        </div>

                         <!-- Nilai UAS -->
                         <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">Nilai UAS (0-100)</label>
                            <input type="number" name="nilai_uas" value="{{ $nilai->nilai_uas }}" min="0" max="100" required
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all"
                                   id="nilai_uas" oninput="hitungNilaiAkhir()">
                        </div>

                        <!-- Nilai Akhir (Otomatis) -->
                        <div class="space-y-2 md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700">Nilai Akhir (Rata-rata)</label>
                            <input type="number" name="nilai_akhir" value="{{ $nilai->nilai_akhir }}" min="0" max="100" required readonly
                                   class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl font-bold text-indigo-600 outline-none"
                                   id="nilai_akhir">
                            <p class="text-xs text-slate-400 italic">*Nilai akhir dihitung otomatis dari rata-rata UTS dan UAS</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-slate-100">
                        <button type="submit" 
                                class="flex-1 px-8 py-3.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:scale-95 transition-all duration-200 font-bold shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="confirmCancel()"
                           class="flex-1 px-8 py-3.5 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 active:scale-95 transition-all duration-200 font-bold text-center flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    function hitungNilaiAkhir() {
        let uts = parseFloat(document.getElementById('nilai_uts').value) || 0;
        let uas = parseFloat(document.getElementById('nilai_uas').value) || 0;
        let akhir = (uts + uas) / 2;
        document.getElementById('nilai_akhir').value = akhir.toFixed(2); // Dibulatkan 2 desimal
    }

    function confirmCancel() {
        Swal.fire({
            title: 'Batalkan?',
            text: "Perubahan yang belum disimpan akan hilang.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Batal',
            cancelButtonText: 'Kembali',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('nilai.Nilai') }}";
            }
        });
    }

    document.getElementById('formEditNilai').onsubmit = function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
        btn.disabled = true;
    };
</script>

</body>
</html>