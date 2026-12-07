<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Dashboard - SMKN 4 Padalarang</title>
</head>
<body>
    @if(session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), showConfirmButton: false, timer: 3000, timerProgressBar: true });
        </script>
    @endif

    @include('partials.sidebar')

    @php
        $role = Auth::user()->role;
        \Carbon\Carbon::setLocale('id');
        $quick = [
            ['mapel.Mapel', 'Mata Pelajaran', 'Kurikulum dan daftar mapel.'],
            ['absensi.Absensi', 'Absensi', $role === 'Siswa' ? 'Lihat rekap kehadiranmu.' : 'Catat dan rekap kehadiran.'],
            ['nilai.Nilai', 'Nilai', $role === 'Siswa' ? 'Lihat nilai dan perkembanganmu.' : 'Input dan pantau nilai.'],
            ['berita.Berita', 'Berita', 'Pengumuman dan kabar sekolah.'],
        ];
        if ($role !== 'Siswa') $quick[] = ['siswa.siswa', 'Siswa', 'Data siswa per kelas.'];
        if ($role === 'Admin') $quick[] = ['pengguna.index', 'Pengguna', 'Kelola akun dan peran.'];
    @endphp

    <main class="ml-64 min-h-screen p-4 md:p-8">
        <div class="dash">
            <p class="dash-date">{{ now()->translatedFormat('l, j F Y') }}</p>
            <h1 class="dash-title">Halo, {{ Auth::user()->name }}.<em>panel {{ $role }} · SMKN 4 Padalarang</em></h1>

            <div class="stats" style="margin-top:1.8rem">
                <div class="stat"><div class="k">Siswa</div><div class="v">{{ $stats['siswa'] }}</div></div>
                <div class="stat"><div class="k">Guru</div><div class="v">{{ $stats['guru'] }}</div></div>
                <div class="stat"><div class="k">Mata pelajaran</div><div class="v">{{ $stats['mapel'] }}</div></div>
                <div class="stat"><div class="k">Kelas</div><div class="v">{{ $stats['kelas'] }}</div></div>
            </div>

            <p class="sec-label">Buka cepat</p>
            <div class="quick">
                @foreach($quick as [$r, $t, $d])
                    <a class="q" href="{{ route($r) }}"><i>→</i><b>{{ $t }}</b><span>{{ $d }}</span></a>
                @endforeach
            </div>

            <p class="sec-label">Akses Anda</p>
            <div class="note">
                <b>{{ $role }}</b> —
                @if($role === 'Admin')
                    akses penuh untuk mengelola seluruh data sistem.
                @elseif($role === 'Guru')
                    kelola absensi, nilai, dan lihat data siswa.
                @else
                    lihat absensi dan nilai Anda sendiri. Data siswa dibatasi.
                @endif
            </div>

            <footer class="mt-12 pb-4">&copy; {{ date('Y') }} Muhammad Afriza Dwi. All rights reserved.</footer>
        </div>
    </main>
</body>
</html>
