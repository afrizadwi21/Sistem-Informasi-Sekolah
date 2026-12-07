<!DOCTYPE html>
<html lang="id">
<head>
    @include("partials.lp-head")
    <title>Registrasi - SMKN 4 Padalarang</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="lp">
@include("partials.lp-chalk")
@if(session("success"))
<script>Swal.fire({icon:"success",title:"Berhasil!",text:@json(session("success")),showConfirmButton:false,timer:3000,timerProgressBar:true,background:getComputedStyle(document.body).backgroundColor,color:getComputedStyle(document.body).color});</script>
@endif
@if($errors->any())
<script>Swal.fire({icon:"error",title:"Oops...",text:@json($errors->first()),confirmButtonColor:"#e7c65a",background:getComputedStyle(document.body).backgroundColor,color:getComputedStyle(document.body).color});</script>
@endif
<div class="auth">
<aside class="auth-side">
        <a href="{{ url("/") }}" class="mark"><img class="logo-img" src="{{ asset('images/logo-pplg.png') }}" alt="Logo PPLG" width="42" height="42"><span>SMKN 4 PADALARANG<small>PPLG · GAMELAB · ORACLE ACADEMY</small></span></a>
        <div>
            <h1>Bergabung dengan kami.<em>Mulai dari satu akun.</em></h1>
            <p class="lede">Daftar sebagai guru atau siswa PPLG SMKN 4 Padalarang.</p>
        </div>
        <p class="hand" style="color:var(--ink-dim);font-size:1.2rem">© {{ date("Y") }} Muhammad Afriza Dwi</p>
    </aside>
    <main class="auth-main">
        <div class="auth-top"><a class="back" href="{{ url("/") }}">← Beranda</a>@include("partials.lp-theme-btn")</div>
        <div class="auth-box">
            <h2>Daftar</h2>
            <p class="sub">Buat akun baru untuk masuk ke sistem.</p>
            <form action="{{ route('register.submit') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="pilih username" value="{{ old('username') }}" required autofocus>
                    @error('username')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="role">Daftar sebagai</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih role</option>
                        <option value="Guru" {{ old('role') == 'Guru' ? 'selected' : '' }}>Guru</option>
                        <option value="Siswa" {{ old('role') == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                    @error('role')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="pw">
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        <button type="button" class="toggle-pw" data-t="password" aria-label="Lihat password"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                    </div>
                    @error('password')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <div class="pw">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="ulangi password" required>
                        <button type="button" class="toggle-pw" data-t="password_confirmation" aria-label="Lihat password"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                    </div>
                </div>
                <button type="submit" class="btn solid block">Buat akun</button>
                <div class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
            </form>
        </div>
    </main>
</div>
<script>
document.querySelectorAll(".toggle-pw").forEach(b=>b.onclick=()=>{const i=document.getElementById(b.dataset.t);i.type=i.type==="password"?"text":"password";});
</script>
</body>
</html>
