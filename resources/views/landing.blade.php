<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.lp-head')
    <title>SMKN 4 Padalarang — PPLG, Kelas Industri Gamelab & Oracle Academy</title>
    <meta name="description" content="SMK Negeri 4 Padalarang, Kabupaten Bandung Barat. Program keahlian PPLG dengan kelas industri Gamelab dan Oracle Academy. Kreatif, Inovatif, dan Kompetitif.">
</head>
<body class="lp">
@include('partials.lp-chalk')

<header class="site-head" id="head">
    <div class="wrap">
        <a href="#top" class="mark">
            <img class="logo-img" src="{{ asset('images/logo-pplg.png') }}" alt="Logo PPLG" width="42" height="42">
            <span>SMKN 4 PADALARANG<small>PPLG · GAMELAB · ORACLE ACADEMY</small></span>
        </a>
        <nav class="nav">
            <a class="l" href="#jurusan">Program</a>
            <a class="l" href="#sekolah">Sekolah</a>
            <a class="l" href="#belajar">Cara belajar</a>
            <a class="l" href="#gabung">Gabung</a>
        </nav>
        <div class="head-actions">
            @include('partials.lp-theme-btn')
            @auth
                <a class="btn" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            @endauth
            <button class="menu-btn" id="menuBtn" aria-label="Menu">
                <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>
<div class="drawer" id="drawer">
    <a href="#jurusan">Program</a>
    <a href="#sekolah">Sekolah</a>
    <a href="#belajar">Cara belajar</a>
    <a href="#gabung">Gabung</a>
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('register') }}">Daftar</a>
</div>

<main id="top">
    <!-- HERO -->
    <section class="hero">
        <div class="wrap grid12">
            <div class="copy">
                <p class="eyebrow">SMK Negeri 4 Padalarang · Kab. Bandung Barat</p>
                <h1>Dari baris kode pertama, ke gim buatanmu sendiri.<em>Mulai dari sini.</em></h1>
                <p class="sign">— dari ruang lab, tempat semuanya dimulai</p>
                <p class="lede">Program keahlian <b>PPLG</b> (Pengembangan Perangkat Lunak dan Gim) dengan kelas industri <b>Gamelab</b> dan <b>Oracle Academy</b>: belajar membuat perangkat lunak, aplikasi, dan gim.</p>
                <div class="cta">
                    <a class="btn solid" href="{{ route('register') }}">Daftar akun sekarang</a>
                    <a class="link-hand" href="#jurusan">Lihat program keahlian ↓</a>
                </div>
            </div>
            <div class="pin-wrap">
                <figure class="pin" style="--r:2.2deg">
                    <div class="photo">
                        <div class="art">
                            <svg viewBox="0 0 400 420" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <g stroke="#e7c65a" stroke-width="7" class="chalk">
                                    <path d="M120 150 L60 210 L120 270"/>
                                    <path d="M280 150 L340 210 L280 270"/>
                                    <path d="M225 120 L175 300"/>
                                </g>
                                <g stroke="#ecebe4" stroke-width="4" opacity=".85" class="chalk">
                                    <rect x="95" y="318" width="210" height="72" rx="36"/>
                                    <path d="M135 340 v28 M121 354 h28"/>
                                    <circle cx="245" cy="346" r="7"/><circle cx="270" cy="362" r="7"/>
                                </g>
                                <g fill="#e59a8a" opacity=".9"><circle cx="70" cy="70" r="4"/><circle cx="330" cy="90" r="3"/><circle cx="350" cy="320" r="3"/><circle cx="50" cy="350" r="3"/></g>
                            </svg>
                        </div>
                        <figcaption>PPLG · kelas industri Gamelab &amp; Oracle Academy</figcaption>
                    </div>
                </figure>
            </div>
        </div>
    </section>

    <!-- PROGRAM KEAHLIAN -->
    <section id="jurusan">
        <div class="wrap">
            <h2 class="carved">Program Keahlian</h2>
            <p class="lede">PPLG dengan kelas industri bersama Gamelab dan Oracle Academy. Klik salah satunya.</p>
            <div class="board-frame" style="margin-top:1.6rem">
                <div class="tabs" role="tablist">
                    <button class="tab" role="tab" aria-selected="true" data-p="pplg">PPLG (dulu RPL)
                        <svg viewBox="0 0 100 40" preserveAspectRatio="none"><ellipse cx="50" cy="20" rx="49" ry="18" class="chalk"/></svg></button>
                    <button class="tab" role="tab" aria-selected="false" data-p="game">Kelas Industri
                        <svg viewBox="0 0 100 40" preserveAspectRatio="none"><ellipse cx="50" cy="20" rx="49" ry="18" class="chalk"/></svg></button>
                </div>

                <div class="panel on" id="p-pplg">
                    <div class="board-grid">
                        <div>
                            <p class="k">Nama lengkap</p>
                            <div class="big">PPLG</div>
                            <p>Pengembangan Perangkat Lunak dan Gim — dahulu dikenal sebagai Rekayasa Perangkat Lunak (RPL).</p>
                        </div>
                        <div>
                            <p class="k">Fokus</p>
                            <div class="big">Kode</div>
                            <p>Memprogram dan membangun perangkat lunak, aplikasi web dan mobile, hingga pengembangan gim.</p>
                        </div>
                        <div>
                            <p class="k">Cakupan belajar</p>
                            <ul class="dash">
                                <li>Pemrograman dan logika algoritma</li>
                                <li>Aplikasi web dan mobile</li>
                                <li>Pengembangan gim</li>
                                <li>Studi kasus dan proyek nyata</li>
                            </ul>
                        </div>
                    </div>
                    <div class="board-foot">
                        <span class="hand-note">Kreatif, Inovatif, dan Kompetitif.</span>
                        <a class="btn" href="{{ route('register') }}">Daftar akun</a>
                    </div>
                </div>

                <div class="panel" id="p-game">
                    <div class="board-grid">
                        <div>
                            <p class="k">Mitra industri</p>
                            <div class="big">Gamelab</div>
                            <p>Kelas industri bersama Gamelab Indonesia, termasuk pelatihan guru (Training of Trainers) agar pengajaran selaras dengan kebutuhan industri.</p>
                        </div>
                        <div>
                            <p class="k">Kolaborasi</p>
                            <div class="big">Oracle</div>
                            <p>Kerja sama dengan Oracle Academy untuk memperluas wawasan dan program bersertifikasi internasional.</p>
                        </div>
                        <div>
                            <p class="k">Manfaatnya</p>
                            <ul class="dash">
                                <li>Kurikulum mengacu kebutuhan dunia kerja</li>
                                <li>Studi kasus dan proyek nyata</li>
                                <li>Peluang PKL / magang lewat ekosistem industri</li>
                            </ul>
                        </div>
                    </div>
                    <div class="board-foot">
                        <span class="hand-note">Dari kelas, langsung ke industri.</span>
                        <a class="btn" href="{{ route('register') }}">Daftar akun</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEKOLAH -->
    <section id="sekolah">
        <div class="wrap grid12 house">
            <div class="portal">
                <p class="inscr">SMKN · 4 · PADALARANG</p>
                <div class="door">
                    <svg viewBox="0 0 300 380" width="100%" height="100%" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <g class="chalk" stroke="#ecebe4" stroke-width="3.5" opacity=".9">
                            <rect x="70" y="110" width="160" height="105" rx="6"/>
                            <path d="M110 245 h80 M150 215 v30"/>
                            <path d="M105 150 l-18 18 18 18 M195 150 l18 18 -18 18 M165 140 l-30 55" stroke="#e7c65a"/>
                        </g>
                        <circle cx="150" cy="60" r="22" stroke="#e7c65a" stroke-width="3" class="chalk"/>
                    </svg>
                </div>
            </div>
            <div class="text">
                <h2 class="carved">Tentang sekolah</h2>
                <p class="lede">SMK Negeri 4 Padalarang adalah sekolah menengah kejuruan negeri di Kabupaten Bandung Barat, Jawa Barat.</p>
                <p class="hand-note" style="margin-top:1.4rem">Moto sekolah:</p>
                <p class="lede" style="margin-top:.2rem"><b>Kreatif, Inovatif, dan Kompetitif</b></p>
                <hr class="rule">
                <p style="color:var(--ink-soft)">Jl. Raya Padalarang No. 451, Kertajaya,<br>Kec. Padalarang, Kab. Bandung Barat, Jawa Barat 40553</p>
                <p style="margin-top:.6rem"><a href="http://smkn4padalarang.sch.id/" target="_blank" rel="noopener" style="color:var(--accent)">smkn4padalarang.sch.id ↗</a></p>
            </div>
        </div>
    </section>

    <!-- CARA BELAJAR -->
    <section id="belajar">
        <div class="wrap">
            <h2 class="carved">Cara belajar</h2>
            <div class="cards">
                <div class="card"><div class="no chalk">01</div><h3>Praktik di lab</h3><p>Konsep langsung dicoba di komputer.</p></div>
                <div class="card"><div class="no chalk">02</div><h3>Belajar lewat proyek</h3><p>Studi kasus dan proyek nyata, dari aplikasi sampai gim.</p></div>
                <div class="card"><div class="no chalk">03</div><h3>Siap dunia kerja</h3><p>Kelas industri dan Praktik Kerja Lapangan (PKL).</p></div>
            </div>

        </div>
    </section>

    <!-- GABUNG -->
    <section id="gabung" class="cta-band">
        <div class="wrap">
            <div class="inner">
                <h2 class="carved">Masuk ke sistem sekolah</h2>
                <p class="lede" style="margin-inline:auto">Siswa dan guru dapat membuat akun untuk melihat mata pelajaran, absensi, nilai, dan berita sekolah.</p>
                <div class="row">
                    <a class="btn solid" href="{{ route('register') }}">Daftar</a>
                    <a class="btn" href="{{ route('login') }}">Masuk</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="foot">
    <div class="wrap">
        <div class="cols">
            <div>
                <a href="#top" class="mark">SMKN 4 PADALARANG</a>
                <p style="margin-top:.8rem">Sistem informasi sekolah. Kreatif, Inovatif, dan Kompetitif.</p>
            </div>
            <div>
                <h4>Jelajah</h4>
                <p><a href="#jurusan">Program</a></p>
                <p><a href="#sekolah">Sekolah</a></p>
                <p><a href="#belajar">Cara belajar</a></p>
            </div>
            <div>
                <h4>Akun</h4>
                <p><a href="{{ route('login') }}">Masuk</a></p>
                <p><a href="{{ route('register') }}">Daftar</a></p>
                <p>Jl. Raya Padalarang No. 451, Kertajaya, Padalarang, Kab. Bandung Barat 40553</p>
            </div>
        </div>
        <p class="fine">© {{ date('Y') }} SMKN 4 Padalarang · dibuat oleh Muhammad Afriza Dwi</p>
    </div>
</footer>

<script>
    const head = document.getElementById('head');
    const onScroll = () => head.classList.toggle('scrolled', window.scrollY > 10);
    onScroll(); addEventListener('scroll', onScroll, { passive: true });

    const drawer = document.getElementById('drawer');
    document.getElementById('menuBtn').onclick = () => drawer.classList.toggle('open');
    drawer.querySelectorAll('a').forEach(a => a.onclick = () => drawer.classList.remove('open'));

    document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', () => {
        document.querySelectorAll('.tab').forEach(x => x.setAttribute('aria-selected', x === t));
        document.querySelectorAll('.panel').forEach(p => p.classList.toggle('on', p.id === 'p-' + t.dataset.p));
    }));
</script>
</body>
</html>
