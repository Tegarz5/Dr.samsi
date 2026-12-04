<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Tampilkan daftar mata pelajaran dan statistik ringkas.
     */
    public function index(Request $request)
    {
        $query = MataPelajaran::with('guruPengampu')->orderBy('kode_mapel');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tingkat_kelas')) {
            $query->where('tingkat_kelas', $request->tingkat_kelas);
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('is_active', (int) $request->status);
        }

        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_mapel', 'like', '%' . $keyword . '%')
                  ->orWhere('nama_mapel', 'like', '%' . $keyword . '%')
                  ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
            });
        }

        $daftarMapel = $query->paginate(15);

        $totalMapel   = MataPelajaran::count();
        $totalAktif   = MataPelajaran::where('is_active', true)->count();
        $totalWajib   = MataPelajaran::where('kategori', 'Wajib')->count();
        $totalJam     = (int) MataPelajaran::where('is_active', true)->sum('jam_per_minggu');

        $daftarGuru = User::guru()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.mapel.index', compact(
            'daftarMapel',
            'totalMapel',
            'totalAktif',
            'totalWajib',
            'totalJam',
            'daftarGuru'
        ));
    }

    /**
     * Simpan mata pelajaran baru ke database.
     */
    public function store(Request $request)
    {
        $request->merge([
            'kode_mapel' => strtoupper(trim((string) $request->input('kode_mapel'))),
            'nama_mapel' => trim((string) $request->input('nama_mapel')),
        ]);

        $validated = $request->validate([
            'kode_mapel'       => ['required', 'string', 'max:20', 'regex:/^\S+$/', 'unique:mata_pelajaran,kode_mapel'],
            'nama_mapel'       => 'required|string|max:100|unique:mata_pelajaran,nama_mapel',
            'kategori'         => 'nullable|in:Wajib,Muatan Lokal,Projek P5,Ekstrakurikuler',
            'tingkat_kelas'    => 'nullable|string|max:50',
            'kkm'              => 'required|integer|min:0|max:100',
            'jam_per_minggu'   => 'nullable|integer|min:1|max:20',
            'guru_pengampu_id' => 'nullable|exists:users,id',
            'deskripsi'        => 'nullable|string|max:500',
            'is_active'        => 'nullable|boolean',
        ], [
            'kode_mapel.required'   => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.regex'      => 'Kode mata pelajaran tidak boleh mengandung spasi.',
            'kode_mapel.unique'     => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required'   => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.unique'     => 'Nama mata pelajaran sudah terdaftar.',
            'kkm.required'          => 'Nilai KKM wajib diisi.',
            'kkm.min'               => 'KKM minimal 0.',
            'kkm.max'               => 'KKM maksimal 100.',
        ]);

        MataPelajaran::create([
            'kode_mapel'       => $validated['kode_mapel'],
            'nama_mapel'       => $validated['nama_mapel'],
            'kategori'         => $validated['kategori'] ?? 'Wajib',
            'tingkat_kelas'    => $validated['tingkat_kelas'] ?? 'Semua Kelas',
            'kkm'              => $validated['kkm'],
            'jam_per_minggu'   => $validated['jam_per_minggu'] ?? 2,
            'guru_pengampu_id' => !empty($validated['guru_pengampu_id']) ? $validated['guru_pengampu_id'] : null,
            'deskripsi'        => $validated['deskripsi'] ?? null,
            'is_active'        => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.mapel')
            ->with('success', 'Mata pelajaran "' . $validated['nama_mapel'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $request->merge([
            'kode_mapel' => strtoupper(trim((string) $request->input('kode_mapel'))),
            'nama_mapel' => trim((string) $request->input('nama_mapel')),
        ]);

        $validated = $request->validate([
            'kode_mapel'       => ['required', 'string', 'max:20', 'regex:/^\S+$/', 'unique:mata_pelajaran,kode_mapel,' . $mapel->id],
            'nama_mapel'       => 'required|string|max:100|unique:mata_pelajaran,nama_mapel,' . $mapel->id,
            'kategori'         => 'nullable|in:Wajib,Muatan Lokal,Projek P5,Ekstrakurikuler',
            'tingkat_kelas'    => 'nullable|string|max:50',
            'kkm'              => 'required|integer|min:0|max:100',
            'jam_per_minggu'   => 'nullable|integer|min:1|max:20',
            'guru_pengampu_id' => 'nullable|exists:users,id',
            'deskripsi'        => 'nullable|string|max:500',
            'is_active'        => 'nullable|boolean',
        ], [
            'kode_mapel.required'   => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.regex'      => 'Kode mata pelajaran tidak boleh mengandung spasi.',
            'kode_mapel.unique'     => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required'   => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.unique'     => 'Nama mata pelajaran sudah terdaftar.',
            'kkm.required'          => 'Nilai KKM wajib diisi.',
        ]);

        $mapel->update([
            'kode_mapel'       => $validated['kode_mapel'],
            'nama_mapel'       => $validated['nama_mapel'],
            'kategori'         => $validated['kategori'] ?? $mapel->kategori ?? 'Wajib',
            'tingkat_kelas'    => $validated['tingkat_kelas'] ?? $mapel->tingkat_kelas ?? 'Semua Kelas',
            'kkm'              => $validated['kkm'],
            'jam_per_minggu'   => $validated['jam_per_minggu'] ?? $mapel->jam_per_minggu ?? 2,
            'guru_pengampu_id' => !empty($validated['guru_pengampu_id']) ? $validated['guru_pengampu_id'] : null,
            'deskripsi'        => $validated['deskripsi'] ?? $mapel->deskripsi,
            'is_active'        => $request->has('is_active') ? $request->boolean('is_active') : $mapel->is_active,
        ]);

        return redirect()->route('admin.mapel')
            ->with('success', 'Mata pelajaran "' . $mapel->nama_mapel . '" berhasil diperbarui.');
    }

    /**
     * Aktifkan atau nonaktifkan mata pelajaran.
     */
    public function toggleStatus($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->is_active = !$mapel->is_active;
        $mapel->save();

        $statusLabel = $mapel->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.mapel')
            ->with('success', 'Mata pelajaran "' . $mapel->nama_mapel . '" berhasil ' . $statusLabel . '.');
    }

    /**
     * Hapus mata pelajaran dari database.
     */
    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $nama = $mapel->nama_mapel;
        $mapel->delete();

        return redirect()->route('admin.mapel')
            ->with('success', 'Mata pelajaran "' . $nama . '" berhasil dihapus.');
    }
}
