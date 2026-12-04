<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Tampilkan daftar kelas & wali kelas.
     */
    public function index(Request $request)
    {
        $query = Kelas::with('waliKelas')
            ->orderByDesc('tahun_ajaran')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas');

        if ($request->filled('tahun_ajaran') && $request->tahun_ajaran !== 'semua') {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $daftarKelas = $query->get()->each(function ($k) {
            $k->siswa_count = Siswa::where('kelas', $k->nama_kelas)
                ->where('tahun_ajaran', $k->tahun_ajaran)
                ->count();
        });

        $daftarTahunAjaran = Kelas::whereNotNull('tahun_ajaran')
            ->where('tahun_ajaran', '!=', '')
            ->distinct()
            ->orderByDesc('tahun_ajaran')
            ->pluck('tahun_ajaran');

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.kelas.index', compact('daftarKelas', 'daftarTahunAjaran', 'daftarGuru'));
    }

    /**
     * Simpan kelas baru ke database.
     */
    public function store(Request $request)
    {
        $tahunAjaran = trim((string) ($request->input('tahun_ajaran') ?: '2026/2027'));

        $request->merge([
            'nama_kelas'   => strtoupper(trim((string) $request->input('nama_kelas'))),
            'tahun_ajaran' => $tahunAjaran,
        ]);

        $validated = $request->validate([
            'nama_kelas'    => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->where(function ($q) use ($tahunAjaran) {
                    return $q->where('tahun_ajaran', $tahunAjaran);
                }),
            ],
            'tingkat'       => 'required|integer|min:1|max:6',
            'tahun_ajaran'  => 'required|string|max:20',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ], [
            'nama_kelas.required'   => 'Nama kelas wajib diisi (contoh: 1A, 5B).',
            'nama_kelas.unique'     => 'Nama kelas sudah terdaftar pada tahun ajaran ini.',
            'tingkat.required'      => 'Tingkat kelas wajib diisi (1-6).',
            'tingkat.min'           => 'Tingkat minimal 1.',
            'tingkat.max'           => 'Tingkat maksimal 6.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        ]);

        Kelas::create([
            'nama_kelas'    => $validated['nama_kelas'],
            'tingkat'       => (int) $validated['tingkat'],
            'tahun_ajaran'  => $validated['tahun_ajaran'],
            'wali_kelas_id' => $validated['wali_kelas_id'] ?: null,
        ]);

        return redirect()->route('admin.kelas')
            ->with('success', 'Kelas "' . $validated['nama_kelas'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data kelas dan wali kelas.
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $oldNama = $kelas->nama_kelas;
        $oldTahun = $kelas->tahun_ajaran;

        $tahunAjaran = trim((string) ($request->input('tahun_ajaran') ?: '2026/2027'));

        $request->merge([
            'nama_kelas'   => strtoupper(trim((string) $request->input('nama_kelas'))),
            'tahun_ajaran' => $tahunAjaran,
        ]);

        $validated = $request->validate([
            'nama_kelas'    => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')
                    ->where(function ($q) use ($tahunAjaran) {
                        return $q->where('tahun_ajaran', $tahunAjaran);
                    })
                    ->ignore($kelas->id),
            ],
            'tingkat'       => 'required|integer|min:1|max:6',
            'tahun_ajaran'  => 'required|string|max:20',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas sudah digunakan pada tahun ajaran ini.',
            'tingkat.required'    => 'Tingkat wajib diisi (1-6).',
        ]);

        $kelas->update([
            'nama_kelas'    => $validated['nama_kelas'],
            'tingkat'       => (int) $validated['tingkat'],
            'tahun_ajaran'  => $validated['tahun_ajaran'],
            'wali_kelas_id' => $validated['wali_kelas_id'] ?: null,
        ]);

        if ($oldNama !== $validated['nama_kelas'] || $oldTahun !== $validated['tahun_ajaran']) {
            Siswa::where('kelas', $oldNama)
                ->where('tahun_ajaran', $oldTahun)
                ->update([
                    'kelas'        => $validated['nama_kelas'],
                    'rombel'       => 'Kelas ' . $validated['tingkat'],
                    'tahun_ajaran' => $validated['tahun_ajaran'],
                ]);
        }

        return redirect()->route('admin.kelas')
            ->with('success', 'Data kelas "' . $kelas->nama_kelas . '" berhasil diperbarui.');
    }

    /**
     * Hapus kelas dari database.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $nama = $kelas->nama_kelas;
        $kelas->delete();

        return redirect()->route('admin.kelas')
            ->with('success', 'Kelas "' . $nama . '" berhasil dihapus.');
    }
}
