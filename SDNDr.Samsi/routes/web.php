<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KepsekController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Murid\AbsensiMuridController;

/*
|--------------------------------------------------------------------------
| Web Routes - SDN Dr. Samsi (View & Routing Only)
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Halaman Beranda
Route::get('/', function () {
    return view('frontend.welcome');
})->name('beranda');

// Tentang Kami
Route::get('profile-sekolah', function () {
    return view('frontend.content.profileSekolah');
})->name('profile.sekolah');

Route::get('visi-dan-misi', function () {
    return view('frontend.content.visimisi');
})->name('visimisi.sekolah');

Route::middleware('role:kepala_sekolah')->group(function () {
    Route::get('/kepala-sekolah/dashboard', [KepsekController::class, 'index'])->name('kepsek.dashboard');
    Route::post('/kepala-sekolah/supervisi', [KepsekController::class, 'storeSupervisi'])->name('kepsek.supervisi.store');
    Route::delete('/kepala-sekolah/supervisi/{id}', [KepsekController::class, 'destroySupervisi'])->name('kepsek.supervisi.destroy');
    Route::put('/kepala-sekolah/profil', [KepsekController::class, 'updateProfile'])->name('kepsek.profil.update');
    Route::put('/kepala-sekolah/password', [KepsekController::class, 'updatePassword'])->name('kepsek.password.update');
});

// Login & Redirect Berdasarkan Role di Database
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');

// =============================================
// GURU ROUTES (Khusus role: guru)
// =============================================
Route::middleware('role:guru')->group(function () {
    Route::get('dashboard/guru', [GuruController::class, 'dashboard'])->name('dashboard.guru');
    Route::get('dashboard/guru/absensi', [GuruController::class, 'absensi'])->name('guru.absensi');
    Route::post('dashboard/guru/absensi/simpan', [GuruController::class, 'absensiSimpan'])->name('guru.absensi.simpan');
    Route::get('dashboard/guru/ulasan', [GuruController::class, 'ulasanCreate'])->name('guru.ulasan.create');
    Route::post('dashboard/guru/ulasan', [GuruController::class, 'ulasanStore'])->name('guru.ulasan.store');
    Route::get('dashboard/guru/supervisi', [GuruController::class, 'supervisi'])->name('guru.supervisi');
}); // End Guru Routes

// =============================================
// MURID ROUTES (Khusus role: siswa / murid)
// =============================================
Route::middleware('role:siswa,murid')->group(function () {
    Route::get('dashboard/murid', [MuridController::class, 'dashboard'])->name('dashboard.murid');
    Route::get('murid/nilai', [MuridController::class, 'nilai'])->name('murid.nilai.index');
    Route::get('murid/absensi', [AbsensiMuridController::class, 'index'])->name('murid.absensi.index');
    Route::get('murid/ulasan', [MuridController::class, 'ulasanCreate'])->name('murid.ulasan.create');
    Route::post('murid/ulasan', [MuridController::class, 'ulasanStore'])->name('murid.ulasan.store');
});

Route::get('home', function () {
    return redirect()->route('admin.dashboard');
})->name('home');

Route::match(['get', 'post'], 'logout', [AuthController::class, 'logout'])->name('logout');

// =============================================
// ADMIN ROUTES (FULL CRUD - Khusus role: admin)
// =============================================
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pengarsipan (CRUD)
    Route::get('arsip', [ArsipController::class, 'index'])->name('arsip');
    Route::post('arsip', [ArsipController::class, 'store'])->name('arsip.store');
    Route::put('arsip/{id}', [ArsipController::class, 'update'])->name('arsip.update');
    Route::get('arsip/{id}/download', [ArsipController::class, 'download'])->name('arsip.download');
    Route::delete('arsip/{id}', [ArsipController::class, 'destroy'])->name('arsip.destroy');

    // Mata Pelajaran (CRUD)
    Route::get('mata-pelajaran', [MataPelajaranController::class, 'index'])->name('mapel');
    Route::get('mapel', [MataPelajaranController::class, 'index'])->name('mapel.alias');
    Route::post('mata-pelajaran', [MataPelajaranController::class, 'store'])->name('mapel.store');
    Route::put('mata-pelajaran/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
    Route::post('mata-pelajaran/{id}/toggle-status', [MataPelajaranController::class, 'toggleStatus'])->name('mapel.toggle-status');
    Route::delete('mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

    // Data Guru (CRUD)
    Route::get('guru', [AdminGuruController::class, 'index'])->name('guru');
    Route::post('guru', [AdminGuruController::class, 'store'])->name('guru.store');
    Route::put('guru/{id}', [AdminGuruController::class, 'update'])->name('guru.update');
    Route::post('guru/{id}/toggle-status', [AdminGuruController::class, 'toggleStatus'])->name('guru.toggle-status');
    Route::put('guru/{id}/password', [AdminGuruController::class, 'updatePassword'])->name('guru.password');
    Route::delete('guru/{id}', [AdminGuruController::class, 'destroy'])->name('guru.destroy');

    // Kelas & Wali Kelas (CRUD)
    Route::get('kelas', [KelasController::class, 'index'])->name('kelas');
    Route::post('kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::put('kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Data Murid & Kenaikan Kelas (CRUD)
    Route::get('murid', [SiswaController::class, 'index'])->name('murid');
    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::post('murid', [SiswaController::class, 'store'])->name('murid.store');
    Route::put('murid/{id}', [SiswaController::class, 'update'])->name('murid.update');
    Route::put('murid/{id}/password', [SiswaController::class, 'updatePassword'])->name('murid.password');
    Route::post('murid/naik-kelas', [SiswaController::class, 'naikKelas'])->name('murid.naik-kelas');
    Route::delete('murid/{id}', [SiswaController::class, 'destroy'])->name('murid.destroy');

    // Pengelolaan Nilai (CRUD)
    Route::get('nilai', [AdminNilaiController::class, 'index'])->name('nilai');
    Route::post('nilai/simpan', [AdminNilaiController::class, 'simpan'])->name('nilai.simpan');

    // Pengumuman Sekolah (CRUD)
    Route::get('pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::post('pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::put('pengumuman/{id}', [PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});