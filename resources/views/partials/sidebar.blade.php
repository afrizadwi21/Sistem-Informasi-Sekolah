@php
    $u = Auth::user();
    $role = $u->role ?? '';
    $is = fn(...$p) => request()->routeIs(...$p);
    $icons = [
        'home'    => '<path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>',
        'book'    => '<path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5zM4 19a2 2 0 012-2h13"/>',
        'check'   => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 12l2.5 2.5L16 9"/>',
        'chart'   => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'link'    => '<path d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3A4 4 0 0011 18.7l1-1"/>',
        'door'    => '<path d="M5 21V4a1 1 0 011-1h12a1 1 0 011 1v17M3 21h18M14 12v.01"/>',
        'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0113 0M16 4.6a3.5 3.5 0 010 6.8M18 14.2A6.5 6.5 0 0121.5 20"/>',
        'news'    => '<path d="M5 4h11a2 2 0 012 2v14H7a2 2 0 01-2-2V4zM18 9h2a1 1 0 011 1v8a2 2 0 01-2 2M8 8h6M8 12h6M8 16h4"/>',
        'shield'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
    ];
    $groups = [
        'Utama' => [
            ['dashboard', 'Dashboard', 'home', ['dashboard']],
        ],
        'Akademik' => [
            ['mapel.Mapel', 'Mata Pelajaran', 'book', ['mapel.*']],
            ['maped.Maped', 'Mapel Diampu', 'link', ['maped.*']],
            ['absensi.Absensi', 'Absensi', 'check', ['absensi.*']],
            ['nilai.Nilai', 'Nilai', 'chart', ['nilai.*']],
        ],
        'Data' => array_values(array_filter([
            ['kelas.Kelas', 'Kelas', 'door', ['kelas.*']],
            $role !== 'Siswa' ? ['siswa.siswa', 'Siswa', 'users', ['siswa.*']] : null,
            ['berita.Berita', 'Berita', 'news', ['berita.*']],
        ])),
    ];
    if ($role === 'Admin') {
        $groups['Sistem'] = [['pengguna.index', 'Pengguna', 'shield', ['pengguna.*']]];
    }
@endphp

<button type="button" id="sidebarOpen" class="sb-open" onclick="toggleSidebar()" aria-label="Buka menu">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
</button>
<div id="sidebarScrim" class="sb-scrim" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="sb -translate-x-full lg:translate-x-0">
    <a href="{{ route('dashboard') }}" class="sb-brand">
        <img class="sb-logo" src="{{ asset('images/logo-pplg.png') }}" alt="Logo PPLG" width="40" height="40">
        <span class="sb-name">SMKN 4 Padalarang<small>PPLG · Gamelab · Oracle Academy</small></span>
    </a>

    <nav class="sb-nav" aria-label="Menu utama">
        @foreach($groups as $label => $items)
            <p class="sb-label">{{ $label }}</p>
            @foreach($items as [$route, $text, $icon, $match])
                <a href="{{ route($route) }}" class="sb-link {{ $is(...$match) ? 'is-active' : '' }}" @if($is(...$match)) aria-current="page" @endif>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$icon] !!}</svg>
                    <span>{{ $text }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="sb-foot">
        <div class="sb-user">
            <span class="sb-avatar">{{ strtoupper(substr($u->name ?? '?', 0, 1)) }}</span>
            <span class="sb-who"><b>{{ $u->name }}</b><small>{{ $role }}</small></span>
        </div>
        <div class="sb-actions">
            <span id="theme-slot"></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sb-out">Keluar</button>
            </form>
        </div>
    </div>
</aside>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebarScrim').classList.toggle('on');
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.getElementById('sidebarScrim').classList.contains('on')) toggleSidebar();
    });
</script>
