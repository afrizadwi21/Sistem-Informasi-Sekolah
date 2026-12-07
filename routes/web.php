<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\MapelDiampuController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerSubmit'])->name('register.submit');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes restricted to Admin only
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/pengguna', [\App\Http\Controllers\PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/TambahPengguna', [\App\Http\Controllers\PenggunaController::class, 'tambah'])->name('pengguna.tambah');
        Route::post('/pengguna/store', [\App\Http\Controllers\PenggunaController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/edit/{id}', [\App\Http\Controllers\PenggunaController::class, 'edit'])->name('pengguna.edit');
        Route::post('/pengguna/update', [\App\Http\Controllers\PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/hapus/{id}', [\App\Http\Controllers\PenggunaController::class, 'hapus'])->name('pengguna.hapus');
        Route::get('/pengguna/cari', [\App\Http\Controllers\PenggunaController::class, 'cariAjax'])->name('pengguna.cariAjax');
    });

    // Routes restricted to non-Siswa roles (Admin & Guru)
    Route::middleware(['role:Admin,Guru'])->group(function () {
        Route::get('/siswa', [SiswaController::class, 'siswa'])->name('siswa.siswa');
        Route::get('/siswa/cari', [SiswaController::class, 'cariAjax'])->name('siswa.cariAjax');

        // CRUD for Absensi and Nilai (Both Admin and Guru)
        Route::get('/absensi/tambah', [AbsensiController::class, 'tambah'])->name('absensi.tambah');
        Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::delete('/absensi/hapus/{id_absensi}', [AbsensiController::class, 'hapus'])->name('absensi.hapus');
        Route::get('/absensi/Editabsensi/{id_absensi}', [AbsensiController::class, 'edit'])->name('absensi.edit');
        Route::post('/absensi/update', [AbsensiController::class, 'update'])->name('absensi.update');

        Route::get('/nilai/Tambahnilai', [NilaiController::class, 'tambah'])->name('nilai.Tambahnilai');
        Route::post('/nilai/store', [NilaiController::class, 'store'])->name('nilai.store');
        Route::delete('/nilai/hapus/{id_nilai}', [NilaiController::class, 'hapus'])->name('nilai.hapus');
        Route::get('/nilai/Editnilai/{id_nilai}', [NilaiController::class, 'edit'])->name('nilai.edit');
        Route::post('/nilai/update', [NilaiController::class, 'update'])->name('nilai.update');

        // CRUD for Berita (Both Admin and Guru)
        Route::get('/berita/TambahBerita', [BeritaController::class, 'tambah'])->name('berita.tambah');
        Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
        Route::delete('/berita/hapus/{id_berita}', [BeritaController::class, 'hapus'])->name('berita.hapus');
        Route::get('/berita/edit/{id_berita}', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::post('/berita/update', [BeritaController::class, 'update'])->name('berita.update');
    });

    // CRUD operations restricted to Admin ONLY
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/mapel/Tambahmapel', [MapelController::class, 'tambah'])->name('mapel.Tambahmapel');
        Route::post('/mapel/store', [MapelController::class, 'store'])->name('mapel.store');
        Route::delete('/mapel/hapus/{id_mapel}', [MapelController::class, 'hapus'])->name('mapel.hapus');
        Route::get('/mapel/Editmapel/{id_mapel}', [MapelController::class, 'edit'])->name('mapel.edit');
        Route::post('/mapel/update', [MapelController::class, 'update'])->name('mapel.update');


        Route::get('/maped/Tambahmaped', [MapelDiampuController::class, 'tambah'])->name('maped.Tambahmaped');
        Route::post('/maped/store', [MapelDiampuController::class, 'store'])->name('maped.store');
        Route::delete('/maped/hapus/{id_ampu}', [MapelDiampuController::class, 'hapus'])->name('maped.hapus');
        Route::get('/maped/edit/{id_ampu}', [MapelDiampuController::class, 'edit'])->name('maped.edit');
        Route::post('/maped/update', [MapelDiampuController::class, 'update'])->name('maped.update');

        Route::get('/kelas/TambahKelas', [KelasController::class, 'tambah'])->name('kelas.TambahKelas');
        Route::post('/kelas/store', [KelasController::class, 'store'])->name('kelas.store');
        Route::delete('/kelas/hapus/{id_kelas}', [KelasController::class, 'hapus'])->name('kelas.hapus');
        Route::get('/kelas/edit/{id_kelas}', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::post('/kelas/update', [KelasController::class, 'update'])->name('kelas.update');

        Route::get('/siswa/TambahSiswa', [SiswaController::class, 'tambah'])->name('siswa.tambah'); 
        Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
        Route::delete('/siswa/hapus/{id_siswa}', [SiswaController::class, 'hapus'])->name('siswa.hapus');
        Route::get('/siswa/edit/{id_siswa}', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::post('/siswa/update', [SiswaController::class, 'update'])->name('siswa.update');
    });

    // Read routes accessible to all roles (including Siswa)
    Route::get('/mapel', [MapelController::class, 'Mapel'])->name('mapel.Mapel');
    Route::get('/mapel/print', [MapelController::class, 'print'])->name('mapel.print');
    Route::get('/mapel/cari', [MapelController::class, 'cariAjax'])->name('mapel.cariAjax');

    Route::get('/absensi', [AbsensiController::class, 'Absensi'])->name('absensi.Absensi');
    Route::get('/absensi/cari', [AbsensiController::class, 'cariAjax'])->name('absensi.cariAjax');
    Route::get('/absensi/print', [AbsensiController::class, 'print'])->name('absensi.print');

    Route::get('/berita', [BeritaController::class, 'Berita'])->name('berita.Berita');

    Route::get('/nilai', [NilaiController::class, 'Nilai'])->name('nilai.Nilai');
    Route::get('/nilai/cari', [NilaiController::class, 'cariAjax'])->name('nilai.cariAjax');

    Route::get('/maped', [MapelDiampuController::class, 'Maped'])->name('maped.Maped');
    Route::get('/maped/cari', [MapelDiampuController::class, 'cariAjax'])->name('maped.cariAjax');

    Route::get('/kelas', [KelasController::class, 'Kelas'])->name('kelas.Kelas');

    // EXPORT ROUTES
    Route::get('/export/{module}/{format}', [ExportController::class, 'export'])->name('export');
});