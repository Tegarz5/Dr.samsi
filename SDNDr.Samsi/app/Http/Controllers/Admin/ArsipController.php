<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    /**
     * READ: Daftar arsip dokumen dari database.
     */
    public function index(Request $request)
    {
        $query = Arsip::with('pengarsip')->orderBy('id', 'desc');

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_ajaran', $request->tahun);
        }

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', '%' . $keyword . '%')
                  ->orWhere('nama_file', 'like', '%' . $keyword . '%')
                  ->orWhere('kelas', 'like', '%' . $keyword . '%')
                  ->orWhere('keterangan', 'like', '%' . $keyword . '%');
            });
        }

        $daftarArsip = $query->paginate(15)->appends($request->query());

        $statJenis = [];
        foreach (['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya'] as $jenis) {
            $statJenis[$jenis] = Arsip::where('jenis', $jenis)->count();
        }

        $daftarTahun = Arsip::whereNotNull('tahun_ajaran')
            ->where('tahun_ajaran', '!=', '')
            ->distinct()
            ->pluck('tahun_ajaran')
            ->merge(['2026/2027', '2025/2026'])
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $kelasSiswa = User::murid()
            ->where('is_active', true)
            ->whereNotNull('kelas_jabatan')
            ->where('kelas_jabatan', '!=', '')
            ->distinct()
            ->pluck('kelas_jabatan');

        $daftarKelas = collect(['Semua Kelas'])
            ->merge($kelasSiswa)
            ->merge(['Kelas I', 'Kelas II', 'Kelas III', 'Kelas IV', 'Kelas V', 'Kelas VI'])
            ->filter()
            ->unique()
            ->values();

        return view('admin.arsip.index', compact(
            'daftarArsip',
            'statJenis',
            'daftarTahun',
            'daftarKelas'
        ));
    }

    /**
     * CREATE: Simpan arsip dokumen baru ke database & storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'jenis'        => 'required|in:Rapor,PPDB,Surat,Nilai,Absensi,Lainnya',
            'kelas'        => 'nullable|string|max:50',
            'semester'     => 'nullable|string|max:50',
            'tahun_ajaran' => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string|max:500',
            'file'         => 'required|file|max:20480|mimes:pdf,xlsx,xls,doc,docx,zip',
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'jenis.required' => 'Jenis arsip wajib dipilih.',
            'jenis.in'       => 'Jenis arsip tidak valid.',
            'file.required'  => 'File dokumen wajib diunggah.',
            'file.max'       => 'Ukuran file maksimal 20 MB.',
            'file.mimes'     => 'Format file harus PDF, XLSX, XLS, DOC, DOCX, atau ZIP.',
        ]);

        $file     = $request->file('file');
        $namaFile = $file->getClientOriginalName();
        $path     = $file->store('arsip', 'public');
        $ukuran   = $this->formatUkuran($file->getSize());
        $format   = strtoupper($file->getClientOriginalExtension());
        $adminId  = auth()->user()->id_user ?? auth()->id();

        $arsip = Arsip::create([
            'judul'        => trim($validated['judul']),
            'jenis'        => $validated['jenis'],
            'kelas'        => $validated['kelas'] ?? null,
            'semester'     => $validated['semester'] ?? null,
            'tahun_ajaran' => $validated['tahun_ajaran'] ?? null,
            'nama_file'    => $namaFile,
            'path_file'    => $path,
            'ukuran_file'  => $ukuran,
            'format_file'  => $format,
            'keterangan'   => $validated['keterangan'] ?? null,
            'diarsip_oleh' => $adminId,
        ]);

        return redirect()->route('admin.arsip')
            ->with('success', 'Dokumen "' . $arsip->judul . '" berhasil ditambahkan ke arsip.');
    }

    /**
     * UPDATE: Perbarui metadata arsip (dan ganti file jika diunggah).
     */
    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'jenis'        => 'required|in:Rapor,PPDB,Surat,Nilai,Absensi,Lainnya',
            'kelas'        => 'nullable|string|max:50',
            'semester'     => 'nullable|string|max:50',
            'tahun_ajaran' => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string|max:500',
            'file'         => 'nullable|file|max:20480|mimes:pdf,xlsx,xls,doc,docx,zip',
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'jenis.required' => 'Jenis arsip wajib dipilih.',
            'file.max'       => 'Ukuran file maksimal 20 MB.',
            'file.mimes'     => 'Format file harus PDF, XLSX, XLS, DOC, DOCX, atau ZIP.',
        ]);

        $dataUpdate = [
            'judul'        => trim($validated['judul']),
            'jenis'        => $validated['jenis'],
            'kelas'        => $validated['kelas'] ?? null,
            'semester'     => $validated['semester'] ?? null,
            'tahun_ajaran' => $validated['tahun_ajaran'] ?? null,
            'keterangan'   => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('file')) {
            if ($arsip->path_file && Storage::disk('public')->exists($arsip->path_file)) {
                Storage::disk('public')->delete($arsip->path_file);
            }
            $file = $request->file('file');
            $dataUpdate['nama_file']   = $file->getClientOriginalName();
            $dataUpdate['path_file']   = $file->store('arsip', 'public');
            $dataUpdate['ukuran_file'] = $this->formatUkuran($file->getSize());
            $dataUpdate['format_file'] = strtoupper($file->getClientOriginalExtension());
        }

        $arsip->update($dataUpdate);

        return redirect()->route('admin.arsip')
            ->with('success', 'Informasi dokumen "' . $arsip->judul . '" berhasil diperbarui.');
    }

    /**
     * DOWNLOAD: Unduh berkas arsip dari storage.
     */
    public function download($id)
    {
        $arsip = Arsip::findOrFail($id);

        if (!$arsip->path_file || !Storage::disk('public')->exists($arsip->path_file)) {
            return redirect()->back()
                ->with('error', 'File arsip tidak ditemukan di penyimpanan server.');
        }

        return Storage::disk('public')->download($arsip->path_file, $arsip->nama_file);
    }

    /**
     * DELETE: Hapus arsip dan file terkait dari database & storage.
     */
    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);
        $judul = $arsip->judul;

        if ($arsip->path_file && Storage::disk('public')->exists($arsip->path_file)) {
            Storage::disk('public')->delete($arsip->path_file);
        }

        $arsip->delete();

        return redirect()->route('admin.arsip')
            ->with('success', 'Dokumen arsip "' . $judul . '" berhasil dihapus.');
    }

    private function formatUkuran($bytes)
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 0) . ' KB';
        return $bytes . ' B';
    }
}
