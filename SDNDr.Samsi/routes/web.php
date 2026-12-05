<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KepsekController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\Guru\JadwalGuruController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EvaluasiController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\UserController;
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

// Program & Kegiatan
Route::get('program/{slug?}', function ($slug = 'kurikulum-merdeka') {
    return view('frontend.program.jurusan.show', compact('slug'));
})->name('program');

Route::get('kegiatan/{slug?}', function ($slug = 'pramuka') {
    return view('frontend.program.kegiatan.show', compact('slug'));
})->name('kegiatan');

// Berita
Route::get('berita', function () {
    return view('frontend.content.beritaAll');
})->name('berita');

Route::get('berita/{slug?}', function ($slug = 'penerimaan-peserta-didik-baru') {
    return view('frontend.content.showBerita', compact('slug'));
})->name('detail.berita');

// Event
Route::get('event', function () {
    return view('frontend.content.event.eventAll');
})->name('event');

Route::get('event/{slug?}', function ($slug = 'upacara-hari-guru-nasional') {
    return view('frontend.content.event.detailEvent', compact('slug'));
})->name('detail.event');

// PPDB
Route::get('ppdb', function () {
    return view('frontend.content.ppdb');
})->name('ppdb');

Route::middleware('role:kepala_sekolah')->group(function () {
    Route::get('/kepala-sekolah/dashboard', [KepsekController::class, 'index'])->name('kepsek.dashboard');
    Route::post('/kepala-sekolah/supervisi', [KepsekController::class, 'storeSupervisi'])->name('kepsek.supervisi.store');
    Route::delete('/kepala-sekolah/supervisi/{id}', [KepsekController::class, 'destroySupervisi'])->name('kepsek.supervisi.destroy');
});

Route::get('register', function () {
    return view('frontend.content.ppdb');
})->name('register');

// Login & Redirect Berdasarkan Role di Database
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

// =============================================
// GURU ROUTES (Khusus role: guru)
// =============================================
Route::middleware('role:guru')->group(function () {

Route::get('dashboard/guru', [GuruController::class, 'dashboard'])->name('dashboard.guru');

// Permintaan Guru Minta Upload Nilai ke Admin
Route::post('guru/minta-upload-nilai', function (Request $request) {
    $request->validate([
        'kelas'          => 'required',
        'mata_pelajaran' => 'required',
        'semester'       => 'required',
        'file'           => 'required|file|max:10240|mimes:xlsx,xls,csv,pdf',
        'catatan_guru'   => 'nullable|string|max:500',
    ]);

    $file = $request->file('file');
    $namaFile = $file->getClientOriginalName();
    $path = $file->store('upload_nilai', 'public');
    $ukuran = round($file->getSize() / 1024, 0) . ' KB';

    $guruId = auth()->id() ?? \App\Models\User::guru()->first()?->id ?? 1;

    \App\Models\UploadNilai::create([
        'guru_id'        => $guruId,
        'kelas'          => $request->kelas,
        'mata_pelajaran' => $request->mata_pelajaran,
        'semester'       => $request->semester,
        'nama_file'      => $namaFile,
        'path_file'      => $path,
        'ukuran_file'    => $ukuran,
        'catatan_guru'   => $request->catatan_guru,
        'status'         => 'menunggu',
    ]);

    return redirect()->back()->with('success', 'Permintaan upload nilai berhasil dikirimkan ke Admin untuk diverifikasi!');
})->name('guru.upload.nilai');

// =============================================
// GURU SUB-ROUTES (Terhubung ke Database via GuruController)
Route::get('dashboard/guru/panel', [GuruController::class, 'dashboard'])->name('guru.panel');
Route::get('dashboard/guru/jadwal', [GuruController::class, 'jadwal'])->name('guru.jadwal');
Route::get('dashboard/guru/jadwal/semua', [JadwalGuruController::class, 'semua'])->name('guru.jadwal.semua');
Route::get('dashboard/guru/absensi', [GuruController::class, 'absensi'])->name('guru.absensi');
Route::post('dashboard/guru/absensi/simpan', [GuruController::class, 'absensiSimpan'])->name('guru.absensi.simpan');
Route::get('dashboard/guru/materi-tugas', [GuruController::class, 'materi'])->name('guru.materi');
Route::post('dashboard/guru/materi-tugas/simpan', [GuruController::class, 'materiSimpan'])->name('guru.materi.simpan');
Route::post('dashboard/guru/materi-tugas/hapus/{id}', [GuruController::class, 'materiHapus'])->name('guru.materi.hapus');
Route::get('dashboard/guru/nilai', [GuruController::class, 'nilai'])->name('guru.nilai');
Route::post('dashboard/guru/nilai/simpan', [GuruController::class, 'nilaiSimpan'])->name('guru.nilai.simpan');
Route::post('dashboard/guru/nilai/tambah', [GuruController::class, 'nilaiTambah'])->name('guru.nilai.tambah');
Route::get('dashboard/guru/ulasan', [GuruController::class, 'ulasanCreate'])->name('guru.ulasan.create');
Route::post('dashboard/guru/ulasan', [GuruController::class, 'ulasanStore'])->name('guru.ulasan.store');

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
    Route::get('dashboard/murid/khs', [MuridController::class, 'khs'])->name('murid.khs.index');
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

    // Form Evaluasi (CRUD)
    Route::get('evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi');
    Route::post('evaluasi', [EvaluasiController::class, 'store'])->name('evaluasi.store');
    Route::put('evaluasi/{id}', [EvaluasiController::class, 'update'])->name('evaluasi.update');
    Route::delete('evaluasi/{id}', [EvaluasiController::class, 'destroy'])->name('evaluasi.destroy');
    Route::post('evaluasi/{id}/status', [EvaluasiController::class, 'ubahStatus'])->name('evaluasi.status');

    // Pengelolaan Nilai (CRUD)
    Route::get('nilai', [NilaiController::class, 'index'])->name('nilai');
    Route::post('nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('nilai/{id}/edit', [NilaiController::class, 'edit'])->name('nilai.edit');
    Route::put('nilai/{id}', [NilaiController::class, 'update'])->name('nilai.update');
    Route::delete('nilai/{id}', [NilaiController::class, 'destroy'])->name('nilai.destroy');

    // Upload Nilai dari Guru (Review & CRUD)
    Route::get('nilai/upload', [NilaiController::class, 'daftarUpload'])->name('nilai.upload');
    Route::post('nilai/upload/{id}/proses', [NilaiController::class, 'prosesUpload'])->name('nilai.upload.proses');
    Route::get('nilai/upload/{id}/download', [NilaiController::class, 'downloadUpload'])->name('nilai.upload.download');
    Route::delete('nilai/upload/{id}', [NilaiController::class, 'destroyUpload'])->name('nilai.upload.destroy');

    // Absensi (CRUD)
    Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi');
    Route::post('absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

    // Pengarsipan (CRUD)
    Route::get('arsip', [ArsipController::class, 'index'])->name('arsip');
    Route::post('arsip', [ArsipController::class, 'store'])->name('arsip.store');
    Route::put('arsip/{id}', [ArsipController::class, 'update'])->name('arsip.update');
    Route::get('arsip/{id}/download', [ArsipController::class, 'download'])->name('arsip.download');
    Route::delete('arsip/{id}', [ArsipController::class, 'destroy'])->name('arsip.destroy');

    // Manajemen User (CRUD)
    Route::get('users', [UserController::class, 'index'])->name('users');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::post('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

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

    // Pengumuman Sekolah (CRUD)
    Route::get('pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::post('pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::put('pengumuman/{id}', [PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});