<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Edit Pengguna</title>
</head>
<body class="bg-slate-50 text-slate-900">

<!-- SIDEBAR -->
@include('partials.sidebar')

<main class="ml-64 min-h-screen p-12">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Perbarui Data Pengguna</h2>
                <p class="text-slate-500 mt-2">Ubah informasi akun pengguna</p>
            </div>
            <a href="{{ route('pengguna.index') }}" class="px-4 py-2 bg-white text-slate-400 hover:text-red-500 rounded-lg border border-slate-200 transition-all font-bold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Batal
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-10">
                <form action="{{ route('pengguna.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="id_user" value="{{ $pengguna->id_user }}">
        
                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username', $pengguna->username) }}" required
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('username') border-red-500 @enderror"
                               placeholder="Masukkan username">
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
        
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password"
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('password') border-red-500 @enderror"
                               placeholder="Kosongkan jika tidak ingin mengubah password">
                        <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah password</p>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
        
                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                        <select name="role" id="roleSelect" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('role') border-red-500 @enderror">
                            <option value="">Pilih Role</option>
                            <option value="Admin" {{ old('role', $pengguna->role) === 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Guru" {{ old('role', $pengguna->role) === 'Guru' ? 'selected' : '' }}>Guru</option>
                            <option value="Siswa" {{ old('role', $pengguna->role) === 'Siswa' ? 'selected' : '' }}>Siswa</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
        
                    <!-- ID Guru (conditional) -->
                    <div id="guruField" style="display: none;">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Guru</label>
                        <select name="id_guru" id="idGuru"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="">Pilih Guru</option>
                            @foreach($guru as $g)
                                <option value="{{ $g->id_guru }}" {{ old('id_guru', $pengguna->id_guru) == $g->id_guru ? 'selected' : '' }}>
                                    {{ $g->nama }} (NIP: {{ $g->nip }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_guru')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
        
                    <!-- ID Siswa (conditional) -->
                    <div id="siswaField" style="display: none;">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Siswa</label>
                        <select name="id_siswa" id="idSiswa"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="">Pilih Siswa</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id_siswa }}" {{ old('id_siswa', $pengguna->id_siswa) == $s->id_siswa ? 'selected' : '' }}>
                                    {{ $s->nama }} (NIS: {{ $s->nis }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_siswa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
        
                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4 border-t border-slate-100 mt-6">
                        <button type="submit"
                                class="flex-1 py-3.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 active:scale-95 transition-all duration-200 font-bold shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const guruField = document.getElementById('guruField');
    const siswaField = document.getElementById('siswaField');
    const idGuru = document.getElementById('idGuru');
    const idSiswa = document.getElementById('idSiswa');

    roleSelect.addEventListener('change', function() {
        const role = this.value;
        
        if (role === 'Guru') {
            guruField.style.display = 'block';
            siswaField.style.display = 'none';
            idGuru.required = true;
            idSiswa.required = false;
            idSiswa.value = '';
        } else if (role === 'Siswa') {
            guruField.style.display = 'none';
            siswaField.style.display = 'block';
            idGuru.required = false;
            idSiswa.required = true;
            idGuru.value = '';
        } else {
            guruField.style.display = 'none';
            siswaField.style.display = 'none';
            idGuru.required = false;
            idSiswa.required = false;
            idGuru.value = '';
            idSiswa.value = '';
        }
    });

    // Trigger on page load
    roleSelect.dispatchEvent(new Event('change'));
</script>

</body>
</html>
