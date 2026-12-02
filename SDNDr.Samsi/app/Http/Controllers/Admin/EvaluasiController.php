<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluasi;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    /**
     * READ: Daftar form evaluasi dari database.
     */
    public function index(Request $request)
    {
        $query = Evaluasi::with(['guru', 'prosesor'])->orderBy('id', 'desc');

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_evaluasi', $request->jenis);
        }

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('mata_pelajaran', 'like', '%' . $keyword . '%')
                  ->orWhere('kelas', 'like', '%' . $keyword . '%')
                  ->orWhere('jenis_evaluasi', 'like', '%' . $keyword . '%')
                  ->orWhere('deskripsi', 'like', '%' . $keyword . '%')
                  ->orWhereHas('guru', function ($qg) use ($keyword) {
                      $qg->where('nama', 'like', '%' . $keyword . '%');
                  });
            });
        }

        $daftarEvaluasi = $query->paginate(15)->appends($request->query());

        $totalSemua     = Evaluasi::count();
        $totalMenunggu  = Evaluasi::where('status', 'menunggu')->count();
        $totalDisetujui = Evaluasi::where('status', 'disetujui')->count();

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        $kelasSiswa = User::murid()
            ->where('is_active', true)
            ->whereNotNull('kelas_jabatan')
            ->where('kelas_jabatan', '!=', '')
            ->distinct()
            ->pluck('kelas_jabatan');

        $kelasEvaluasi = Evaluasi::distinct()->pluck('kelas');

        $daftarKelasFilter = $kelasSiswa->merge($kelasEvaluasi)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $daftarKelasForm = $kelasSiswa->merge($kelasEvaluasi)->merge([
            'Kelas 1A', 'Kelas 1B',
            'Kelas 2A', 'Kelas 2B',
            'Kelas 3A', 'Kelas 3B',
            'Kelas 4A', 'Kelas 4B',
            'Kelas 5A', 'Kelas 5B',
            'Kelas 6A', 'Kelas 6B',
        ])->filter()->unique()->sort()->values();

        $daftarMapel = MataPelajaran::where('is_active', true)
            ->orderBy('nama_mapel')
            ->pluck('nama_mapel')
            ->merge(Evaluasi::distinct()->pluck('mata_pelajaran'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $daftarJenis = collect([
            'Evaluasi Harian',
            'Evaluasi UTS',
            'Evaluasi UAS',
            'Evaluasi Projek P5',
        ])->merge(Evaluasi::distinct()->pluck('jenis_evaluasi'))
            ->filter()
            ->unique()
            ->values();

        return view('admin.evaluasi.index', compact(
            'daftarEvaluasi',
            'totalSemua',
            'totalMenunggu',
            'totalDisetujui',
            'daftarGuru',
            'daftarKelasFilter',
            'daftarKelasForm',
            'daftarMapel',
            'daftarJenis'
        ));
    }

    /**
     * CREATE: Simpan form evaluasi baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guru_id'        => 'required|integer|exists:users,id_user',
            'kelas'          => 'required|string|max:50',
            'mata_pelajaran' => 'required|string|max:100',
            'jenis_evaluasi' => 'required|string|max:100',
            'semester'       => 'required|string|max:50',
            'jumlah_siswa'   => 'required|integer|min:1|max:200',
            'deskripsi'      => 'nullable|string|max:1000',
        ], [
            'guru_id.required'        => 'Guru pengampu wajib dipilih.',
            'guru_id.exists'          => 'Guru pengampu tidak ditemukan di database.',
            'kelas.required'          => 'Kelas wajib diisi.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'jenis_evaluasi.required' => 'Jenis evaluasi wajib dipilih.',
            'semester.required'       => 'Semester wajib diisi.',
            'jumlah_siswa.required'   => 'Jumlah siswa wajib diisi.',
            'jumlah_siswa.min'        => 'Jumlah siswa minimal 1.',
        ]);

        $guru = User::guru()->where('id_user', $validated['guru_id'])->first();
        if (!$guru) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'User yang dipilih bukan merupakan akun guru.');
        }

        Evaluasi::create([
            'guru_id'        => $guru->id_user,
            'kelas'          => trim($validated['kelas']),
            'mata_pelajaran' => trim($validated['mata_pelajaran']),
            'jenis_evaluasi' => trim($validated['jenis_evaluasi']),
            'semester'       => trim($validated['semester']),
            'jumlah_siswa'   => (int) $validated['jumlah_siswa'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'status'         => 'menunggu',
        ]);

        return redirect()->route('admin.evaluasi')
            ->with('success', 'Form evaluasi baru berhasil ditambahkan ke database.');
    }

    /**
     * UPDATE: Perbarui form evaluasi di database.
     */
    public function update(Request $request, $id)
    {
        $evaluasi = Evaluasi::findOrFail($id);

        $validated = $request->validate([
            'guru_id'        => 'required|integer|exists:users,id_user',
            'kelas'          => 'required|string|max:50',
            'mata_pelajaran' => 'required|string|max:100',
            'jenis_evaluasi' => 'required|string|max:100',
            'semester'       => 'required|string|max:50',
            'jumlah_siswa'   => 'required|integer|min:1|max:200',
            'deskripsi'      => 'nullable|string|max:1000',
            'status'         => 'required|in:menunggu,disetujui',
            'catatan_admin'  => 'nullable|string|max:500',
        ], [
            'guru_id.required'        => 'Guru pengampu wajib dipilih.',
            'kelas.required'          => 'Kelas wajib diisi.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'jenis_evaluasi.required' => 'Jenis evaluasi wajib dipilih.',
            'semester.required'       => 'Semester wajib diisi.',
            'jumlah_siswa.required'   => 'Jumlah siswa wajib diisi.',
            'status.in'               => 'Status hanya boleh Menunggu atau Disetujui.',
        ]);

        $adminId = auth()->user()->id_user ?? auth()->id();

        $dataUpdate = [
            'guru_id'        => (int) $validated['guru_id'],
            'kelas'          => trim($validated['kelas']),
            'mata_pelajaran' => trim($validated['mata_pelajaran']),
            'jenis_evaluasi' => trim($validated['jenis_evaluasi']),
            'semester'       => trim($validated['semester']),
            'jumlah_siswa'   => (int) $validated['jumlah_siswa'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'status'         => $validated['status'],
            'catatan_admin'  => $validated['catatan_admin'] ?? null,
        ];

        if ($validated['status'] === 'disetujui') {
            $dataUpdate['diproses_oleh'] = $evaluasi->diproses_oleh ?? $adminId;
            $dataUpdate['diproses_at']   = $evaluasi->diproses_at ?? now();
        } else {
            $dataUpdate['diproses_oleh'] = null;
            $dataUpdate['diproses_at']   = null;
        }

        $evaluasi->update($dataUpdate);

        return redirect()->route('admin.evaluasi')
            ->with('success', 'Data form evaluasi berhasil diperbarui.');
    }

    /**
     * DELETE: Hapus form evaluasi dari database.
     */
    public function destroy($id)
    {
        $evaluasi = Evaluasi::findOrFail($id);
        $evaluasi->delete();

        return redirect()->route('admin.evaluasi')
            ->with('success', 'Form evaluasi berhasil dihapus dari database.');
    }

    /**
     * Aksi Cepat: Hanya bisa menyetujui form evaluasi (tanpa fitur tolak).
     */
    public function ubahStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status'        => 'required|in:disetujui',
            'catatan_admin' => 'nullable|string|max:500',
        ], [
            'status.in' => 'Aksi status hanya mendukung persetujuan (disetujui).',
        ]);

        $evaluasi = Evaluasi::findOrFail($id);
        $adminId  = auth()->user()->id_user ?? auth()->id();

        $evaluasi->update([
            'status'        => 'disetujui',
            'catatan_admin' => $validated['catatan_admin'] ?? $evaluasi->catatan_admin,
            'diproses_oleh' => $adminId,
            'diproses_at'   => now(),
        ]);

        return redirect()->route('admin.evaluasi')
            ->with('success', 'Form evaluasi berhasil disetujui.');
    }
}
