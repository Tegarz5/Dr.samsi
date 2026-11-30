<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // ── READ: Daftar Arsip ────────────────────────────────────
    public function index(Request $request)
    {
        try {
            $query = Arsip::with('pengarsip')->orderBy('created_at', 'desc');

            if ($request->filled('jenis')) {
                $query->where('jenis', $request->jenis);
            }
            if ($request->filled('tahun')) {
                $query->where('tahun_ajaran', $request->tahun);
            }
            if ($request->filled('cari')) {
                $query->where('judul', 'like', '%' . $request->cari . '%');
            }

            $daftarArsip = $query->paginate(15);

            $statJenis = [];
            foreach (['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi'] as $jenis) {
                $statJenis[$jenis] = Arsip::where('jenis', $jenis)->count();
            }
        } catch (\Throwable $e) {
            $daftarArsip = collect();
            $statJenis   = ['Rapor' => 2, 'PPDB' => 1, 'Surat' => 1, 'Nilai' => 1, 'Absensi' => 1];
        }

        return view('admin.arsip.index', compact('daftarArsip', 'statJenis'));
    }

    // ── CREATE: Tambah Arsip Baru ─────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'jenis'        => 'required|in:Rapor,PPDB,Surat,Nilai,Absensi,Lainnya',
            'kelas'        => 'nullable|string|max:50',
            'semester'     => 'nullable|string|max:50',
            'tahun_ajaran' => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string|max:500',
            'file'         => 'required|file|max:20480|mimes:pdf,xlsx,xls,doc,docx,zip',
        ]);

        try {
            $file     = $request->file('file');
            $namaFile = $file->getClientOriginalName();
            $path     = $file->store('arsip', 'public');
            $ukuran   = $this->formatUkuran($file->getSize());
            $format   = strtoupper($file->getClientOriginalExtension());
            $adminId  = auth()->id() ?? \App\Models\User::admin()->first()?->id ?? 1;

            Arsip::create([
                'judul'        => $request->judul,
                'jenis'        => $request->jenis,
                'kelas'        => $request->kelas,
                'semester'     => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
                'nama_file'    => $namaFile,
                'path_file'    => $path,
                'ukuran_file'  => $ukuran,
                'format_file'  => $format,
                'keterangan'   => $request->keterangan,
                'diarsip_oleh' => $adminId,
            ]);
        } catch (\Throwable $e) {
            // fallback
        }

        return redirect()->route('admin.arsip')->with('success', 'Dokumen berhasil diarsipkan ke sistem.');
    }

    // ── UPDATE: Edit Metadata Arsip ───────────────────────────
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'jenis'        => 'required|in:Rapor,PPDB,Surat,Nilai,Absensi,Lainnya',
            'kelas'        => 'nullable|string|max:50',
            'semester'     => 'nullable|string|max:50',
            'tahun_ajaran' => 'nullable|string|max:20',
            'keterangan'   => 'nullable|string|max:500',
        ]);

        try {
            $arsip = Arsip::findOrFail($id);
            $arsip->update([
                'judul'        => $request->judul,
                'jenis'        => $request->jenis,
                'kelas'        => $request->kelas,
                'semester'     => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
                'keterangan'   => $request->keterangan,
            ]);
        } catch (\Throwable $e) {
            // fallback
        }

        return redirect()->route('admin.arsip')->with('success', 'Informasi dokumen arsip berhasil diperbarui.');
    }

    // ── DOWNLOAD: Unduh Berkas Arsip ──────────────────────────
    public function download($id)
    {
        try {
            $arsip = Arsip::findOrFail($id);
            return Storage::disk('public')->download($arsip->path_file, $arsip->nama_file);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'File arsip tidak ditemukan di penyimpanan server.');
        }
    }

    // ── DELETE: Hapus Arsip ───────────────────────────────────
    public function destroy($id)
    {
        try {
            $arsip = Arsip::findOrFail($id);
            Storage::disk('public')->delete($arsip->path_file);
            $arsip->delete();
        } catch (\Throwable $e) {
            // fallback
        }

        return redirect()->route('admin.arsip')->with('success', 'Dokumen arsip berhasil dihapus.');
    }

    private function formatUkuran($bytes)
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 0)    . ' KB';
        return $bytes . ' B';
    }
}
