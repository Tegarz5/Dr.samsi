<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\UploadNilai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NilaiController extends Controller
{
    /**
     * READ: Daftar & rekap pengelolaan nilai siswa dari tabel nilai_siswa.
     */
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa', 'guru'])
            ->whereHas('siswa', function ($q) {
                $q->whereIn('role', ['siswa', 'murid']);
            })
            ->orderBy('id_nilai', 'desc');

        if ($request->filled('kelas')) {
            $kelas = $request->kelas;
            $query->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('kelas_jabatan', $kelas);
            });
        }

        if ($request->filled('mapel')) {
            $query->where('mata_pelajaran', $request->mapel);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('mata_pelajaran', 'like', '%' . $keyword . '%')
                  ->orWhere('catatan', 'like', '%' . $keyword . '%')
                  ->orWhereHas('siswa', function ($qs) use ($keyword) {
                      $qs->where('nama', 'like', '%' . $keyword . '%')
                         ->orWhere('username', 'like', '%' . $keyword . '%')
                         ->orWhere('nisn', 'like', '%' . $keyword . '%');
                  })
                  ->orWhereHas('guru', function ($qg) use ($keyword) {
                      $qg->where('nama', 'like', '%' . $keyword . '%');
                  });
            });
        }

        // Statistik ringkas sesuai filter aktif
        $statQuery = clone $query;
        $statRows  = $statQuery->get();
        $totalDataNilai = $statRows->count();
        $rataRataNilai  = $totalDataNilai > 0 ? round($statRows->avg('nilai'), 1) : 0;
        $nilaiTertinggi = $totalDataNilai > 0 ? round($statRows->max('nilai'), 1) : 0;

        $dataNilai = $query->paginate(15)->appends($request->query());

        try {
            $uploadPending = UploadNilai::where('status', 'menunggu')->count();
        } catch (\Throwable $e) {
            $uploadPending = 0;
        }

        // Data master dinamis dari database
        $daftarSiswa = User::murid()
            ->where('is_active', true)
            ->orderBy('kelas_jabatan')
            ->orderBy('nama')
            ->get();

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        $daftarKelas = User::murid()
            ->where('is_active', true)
            ->whereNotNull('kelas_jabatan')
            ->where('kelas_jabatan', '!=', '')
            ->distinct()
            ->orderBy('kelas_jabatan')
            ->pluck('kelas_jabatan');

        $mapelAktif = MataPelajaran::where('is_active', true)
            ->orderBy('nama_mapel')
            ->pluck('nama_mapel');

        $mapelDariNilai = Nilai::distinct()->pluck('mata_pelajaran');
        $daftarMapel = $mapelAktif->merge($mapelDariNilai)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $mapelKkmMap = MataPelajaran::pluck('kkm', 'nama_mapel')->toArray();
        $jumlahTuntas = $statRows->filter(function ($row) use ($mapelKkmMap) {
            $kkm = $mapelKkmMap[$row->mata_pelajaran] ?? 75;
            return (float) $row->nilai >= (float) $kkm;
        })->count();

        $tahunDariNilai = Nilai::distinct()->pluck('tahun_ajaran');
        $daftarTahunAjaran = $tahunDariNilai->merge(['2026/2027', '2025/2026'])
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.nilai.index', compact(
            'dataNilai',
            'uploadPending',
            'daftarSiswa',
            'daftarGuru',
            'daftarKelas',
            'daftarMapel',
            'daftarTahunAjaran',
            'mapelKkmMap',
            'totalDataNilai',
            'rataRataNilai',
            'nilaiTertinggi',
            'jumlahTuntas'
        ));
    }

    /**
     * CREATE: Simpan atau perbarui nilai baru siswa ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_siswa'       => 'required|integer|exists:users,id_user',
            'id_guru'        => 'required|integer|exists:users,id_user',
            'mata_pelajaran' => 'required|string|max:100',
            'semester'       => 'required|in:Ganjil,Genap',
            'tahun_ajaran'   => 'required|string|max:20',
            'nilai'          => 'required|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:255',
        ], [
            'id_siswa.required'       => 'Siswa wajib dipilih.',
            'id_siswa.exists'         => 'Siswa tidak ditemukan di database.',
            'id_guru.required'        => 'Guru pengampu wajib dipilih.',
            'id_guru.exists'          => 'Guru pengampu tidak ditemukan di database.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required'       => 'Semester wajib dipilih.',
            'semester.in'             => 'Semester harus Ganjil atau Genap.',
            'tahun_ajaran.required'   => 'Tahun ajaran wajib diisi.',
            'nilai.required'          => 'Nilai wajib diisi.',
            'nilai.numeric'           => 'Nilai harus berupa angka.',
            'nilai.min'               => 'Nilai minimal 0.',
            'nilai.max'               => 'Nilai maksimal 100.',
            'catatan.max'             => 'Catatan maksimal 255 karakter.',
        ]);

        $siswa = User::murid()->where('id_user', $validated['id_siswa'])->first();
        if (!$siswa) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'User yang dipilih bukan merupakan akun siswa.');
        }

        $record = Nilai::updateOrCreate(
            [
                'id_siswa'       => $siswa->id_user,
                'mata_pelajaran' => trim($validated['mata_pelajaran']),
                'semester'       => $validated['semester'],
                'tahun_ajaran'   => trim($validated['tahun_ajaran']),
            ],
            [
                'id_guru' => (int) $validated['id_guru'],
                'nilai'   => round((float) $validated['nilai'], 2),
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        $aksi = $record->wasRecentlyCreated ? 'ditambahkan' : 'diperbarui';

        return redirect()->route('admin.nilai')
            ->with('success', 'Nilai "' . $record->mata_pelajaran . '" untuk siswa "' . $siswa->nama . '" berhasil ' . $aksi . '.');
    }

    /**
     * UPDATE VIEW: Halaman edit nilai.
     */
    public function edit($id)
    {
        $nilai = Nilai::with(['siswa', 'guru'])->findOrFail($id);

        $daftarSiswa = User::murid()
            ->where('is_active', true)
            ->orderBy('kelas_jabatan')
            ->orderBy('nama')
            ->get();

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        $daftarMapel = MataPelajaran::where('is_active', true)
            ->orderBy('nama_mapel')
            ->pluck('nama_mapel')
            ->merge([$nilai->mata_pelajaran])
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.nilai.edit', compact('nilai', 'daftarSiswa', 'daftarGuru', 'daftarMapel'));
    }

    /**
     * UPDATE: Perbarui data nilai di database.
     */
    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $validated = $request->validate([
            'id_siswa'       => 'required|integer|exists:users,id_user',
            'id_guru'        => 'required|integer|exists:users,id_user',
            'mata_pelajaran' => 'required|string|max:100',
            'semester'       => 'required|in:Ganjil,Genap',
            'tahun_ajaran'   => 'required|string|max:20',
            'nilai'          => 'required|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:255',
        ], [
            'id_siswa.required'       => 'Siswa wajib dipilih.',
            'id_guru.required'        => 'Guru pengampu wajib dipilih.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required'       => 'Semester wajib dipilih.',
            'tahun_ajaran.required'   => 'Tahun ajaran wajib diisi.',
            'nilai.required'          => 'Nilai wajib diisi.',
            'nilai.min'               => 'Nilai minimal 0.',
            'nilai.max'               => 'Nilai maksimal 100.',
        ]);

        $duplikat = Nilai::where('id_siswa', (int) $validated['id_siswa'])
            ->where('mata_pelajaran', trim($validated['mata_pelajaran']))
            ->where('semester', $validated['semester'])
            ->where('tahun_ajaran', trim($validated['tahun_ajaran']))
            ->where('id_nilai', '!=', $nilai->id_nilai)
            ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data nilai untuk siswa, mata pelajaran, semester, dan tahun ajaran tersebut sudah ada.');
        }

        $nilai->update([
            'id_siswa'       => (int) $validated['id_siswa'],
            'id_guru'        => (int) $validated['id_guru'],
            'mata_pelajaran' => trim($validated['mata_pelajaran']),
            'semester'       => $validated['semester'],
            'tahun_ajaran'   => trim($validated['tahun_ajaran']),
            'nilai'          => round((float) $validated['nilai'], 2),
            'catatan'        => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('admin.nilai')
            ->with('success', 'Data nilai siswa berhasil diperbarui.');
    }

    /**
     * DELETE: Hapus data nilai dari database.
     */
    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();

        return redirect()->route('admin.nilai')
            ->with('success', 'Data nilai siswa berhasil dihapus.');
    }

    // ── Upload Nilai dari Guru (Review & CRUD) ────────────────
    public function daftarUpload(Request $request)
    {
        try {
            $query = UploadNilai::with('guru')->orderBy('created_at', 'desc');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $daftarUpload  = $query->paginate(15);
            $totalMenunggu = UploadNilai::where('status', 'menunggu')->count();
            $totalDiterima = UploadNilai::whereIn('status', ['diterima', 'disetujui'])->count();
            $totalDitolak  = UploadNilai::where('status', 'ditolak')->count();
        } catch (\Throwable $e) {
            $daftarUpload  = collect();
            $totalMenunggu = 0;
            $totalDiterima = 0;
            $totalDitolak  = 0;
        }

        return view('admin.nilai.upload', compact(
            'daftarUpload', 'totalMenunggu', 'totalDiterima', 'totalDitolak'
        ));
    }

    public function prosesUpload(Request $request, $id)
    {
        $request->validate([
            'status'        => 'required|in:diterima,disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $statusSimpan = $request->status === 'diterima' ? 'disetujui' : $request->status;

        $upload = UploadNilai::findOrFail($id);
        $upload->update([
            'status'        => $statusSimpan,
            'catatan_admin' => $request->catatan_admin,
        ]);

        $pesan = $statusSimpan === 'disetujui'
            ? 'Permintaan upload nilai berhasil DITERIMA.'
            : 'Permintaan upload nilai DITOLAK dan dikembalikan ke guru.';

        return redirect()->route('admin.nilai.upload')->with('success', $pesan);
    }

    public function downloadUpload($id)
    {
        try {
            $upload = UploadNilai::findOrFail($id);
            return Storage::disk('public')->download($upload->path_file, $upload->nama_file);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'File tidak ditemukan di penyimpanan server.');
        }
    }

    public function destroyUpload($id)
    {
        $upload = UploadNilai::findOrFail($id);
        if ($upload->path_file) {
            Storage::disk('public')->delete($upload->path_file);
        }
        $upload->delete();

        return redirect()->route('admin.nilai.upload')->with('success', 'Riwayat upload nilai berhasil dihapus.');
    }
}
