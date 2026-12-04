<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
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
            ->orderBy('id', 'desc');

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('mapel')) {
            $query->where('mata_pelajaran', $request->mapel);
        }

        if ($request->filled('semester')) {
            $query->where('semester', 'like', '%' . $request->semester . '%');
        }

        if ($request->filled('tahun_ajaran')) {
            $query->where('semester', 'like', '%' . $request->tahun_ajaran . '%');
        }

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('mata_pelajaran', 'like', '%' . $keyword . '%')
                  ->orWhere('catatan', 'like', '%' . $keyword . '%')
                  ->orWhereHas('siswa', function ($qs) use ($keyword) {
                      $qs->where('nama', 'like', '%' . $keyword . '%')
                         ->orWhere('nisn', 'like', '%' . $keyword . '%');
                  })
                  ->orWhereHas('guru', function ($qg) use ($keyword) {
                      $qg->where('name', 'like', '%' . $keyword . '%');
                  });
            });
        }

        // Statistik ringkas sesuai filter aktif
        $statQuery = clone $query;
        $statRows  = $statQuery->get();
        $totalDataNilai = $statRows->count();
        $rataRataNilai  = $totalDataNilai > 0 ? round($statRows->avg('nilai_akhir'), 1) : 0;
        $nilaiTertinggi = $totalDataNilai > 0 ? round($statRows->max('nilai_akhir'), 1) : 0;

        $dataNilai = $query->paginate(15)->appends($request->query());

        try {
            $uploadPending = UploadNilai::where('status', 'menunggu')->count();
        } catch (\Throwable $e) {
            $uploadPending = 0;
        }

        // Data master dinamis dari database
        $daftarSiswa = Siswa::where('is_active', true)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $daftarKelas = Siswa::where('is_active', true)
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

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
            return (float) $row->nilai_akhir >= (float) $kkm;
        })->count();

        $daftarTahunAjaran = collect(['2026/2027', '2025/2026']);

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
        $siswaId = $request->input('siswa_id') ?: $request->input('id_siswa');
        $guruId  = $request->input('guru_id') ?: $request->input('id_guru');
        $request->merge([
            'siswa_id' => $siswaId,
            'guru_id'  => $guruId,
        ]);

        $validated = $request->validate([
            'siswa_id'       => 'required|integer|exists:siswa,id',
            'guru_id'        => 'required|integer|exists:users,id',
            'mata_pelajaran' => 'required|string|max:100',
            'semester'       => 'required|string|max:50',
            'tahun_ajaran'   => 'nullable|string|max:20',
            'nilai'          => 'nullable|numeric|min:0|max:100',
            'nilai_tugas'    => 'nullable|numeric|min:0|max:100',
            'nilai_uts'      => 'nullable|numeric|min:0|max:100',
            'nilai_uas'      => 'nullable|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:255',
        ], [
            'siswa_id.required'       => 'Siswa wajib dipilih.',
            'siswa_id.exists'         => 'Siswa tidak ditemukan di database.',
            'guru_id.required'        => 'Guru pengampu wajib dipilih.',
            'guru_id.exists'          => 'Guru pengampu tidak ditemukan di database.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required'       => 'Semester wajib dipilih.',
        ]);

        $siswa = Siswa::findOrFail($validated['siswa_id']);
        $semesterStr = trim($validated['semester']);
        if (!empty($validated['tahun_ajaran']) && !str_contains($semesterStr, $validated['tahun_ajaran'])) {
            $semesterStr .= ' ' . trim($validated['tahun_ajaran']);
        }

        $singleNilai = $validated['nilai'] ?? null;
        $tugas = $validated['nilai_tugas'] ?? $singleNilai ?? 0;
        $uts   = $validated['nilai_uts'] ?? $singleNilai ?? 0;
        $uas   = $validated['nilai_uas'] ?? $singleNilai ?? 0;

        $record = Nilai::updateOrCreate(
            [
                'siswa_id'       => $siswa->id,
                'mata_pelajaran' => trim($validated['mata_pelajaran']),
                'semester'       => $semesterStr,
            ],
            [
                'guru_id'     => (int) $validated['guru_id'],
                'kelas'       => $siswa->kelas,
                'nilai_tugas' => round((float) $tugas, 2),
                'nilai_uts'   => round((float) $uts, 2),
                'nilai_uas'   => round((float) $uas, 2),
                'catatan'     => $validated['catatan'] ?? null,
                'status'      => 'terverifikasi',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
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

        $daftarSiswa = Siswa::where('is_active', true)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('name')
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

        $siswaId = $request->input('siswa_id') ?: $request->input('id_siswa');
        $guruId  = $request->input('guru_id') ?: $request->input('id_guru');
        $request->merge([
            'siswa_id' => $siswaId,
            'guru_id'  => $guruId,
        ]);

        $validated = $request->validate([
            'siswa_id'       => 'required|integer|exists:siswa,id',
            'guru_id'        => 'required|integer|exists:users,id',
            'mata_pelajaran' => 'required|string|max:100',
            'semester'       => 'required|string|max:50',
            'tahun_ajaran'   => 'nullable|string|max:20',
            'nilai'          => 'nullable|numeric|min:0|max:100',
            'nilai_tugas'    => 'nullable|numeric|min:0|max:100',
            'nilai_uts'      => 'nullable|numeric|min:0|max:100',
            'nilai_uas'      => 'nullable|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:255',
        ], [
            'siswa_id.required'       => 'Siswa wajib dipilih.',
            'guru_id.required'        => 'Guru pengampu wajib dipilih.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required'       => 'Semester wajib dipilih.',
        ]);

        $siswa = Siswa::findOrFail($validated['siswa_id']);
        $semesterStr = trim($validated['semester']);
        if (!empty($validated['tahun_ajaran']) && !str_contains($semesterStr, $validated['tahun_ajaran'])) {
            $semesterStr .= ' ' . trim($validated['tahun_ajaran']);
        }

        $duplikat = Nilai::where('siswa_id', $siswa->id)
            ->where('mata_pelajaran', trim($validated['mata_pelajaran']))
            ->where('semester', $semesterStr)
            ->where('id', '!=', $nilai->id)
            ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data nilai untuk siswa, mata pelajaran, dan semester tersebut sudah ada.');
        }

        $singleNilai = $validated['nilai'] ?? null;
        $tugas = $validated['nilai_tugas'] ?? $singleNilai ?? $nilai->nilai_tugas;
        $uts   = $validated['nilai_uts'] ?? $singleNilai ?? $nilai->nilai_uts;
        $uas   = $validated['nilai_uas'] ?? $singleNilai ?? $nilai->nilai_uas;

        $nilai->update([
            'siswa_id'       => $siswa->id,
            'guru_id'        => (int) $validated['guru_id'],
            'kelas'          => $siswa->kelas,
            'mata_pelajaran' => trim($validated['mata_pelajaran']),
            'semester'       => $semesterStr,
            'nilai_tugas'    => round((float) $tugas, 2),
            'nilai_uts'      => round((float) $uts, 2),
            'nilai_uas'      => round((float) $uas, 2),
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

        $statusSimpan = $request->status === 'disetujui' ? 'diterima' : $request->status;

        $upload = UploadNilai::findOrFail($id);
        $upload->update([
            'status'        => $statusSimpan,
            'catatan_admin' => $request->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_at'   => now(),
        ]);

        $pesan = $statusSimpan === 'diterima'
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
