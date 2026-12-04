<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    /**
     * Tampilkan halaman Pengumuman Sekolah.
     */
    public function index()
    {
        $daftarPengumuman = Pengumuman::with('pembuat')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.pengumuman.index', compact('daftarPengumuman'));
    }

    /**
     * Publikasikan pengumuman baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'tanggal' => 'required|date',
            'target'  => 'required|in:semua,guru,murid',
            'isi'     => 'required|string|max:5000',
        ], [
            'judul.required'   => 'Judul pengumuman wajib diisi.',
            'tanggal.required' => 'Tanggal pengumuman wajib diisi.',
            'target.required'  => 'Target pembaca wajib dipilih.',
            'isi.required'     => 'Isi pengumuman wajib diisi.',
        ]);

        Pengumuman::create([
            'judul'       => trim($validated['judul']),
            'tanggal'     => $validated['tanggal'],
            'target'      => $validated['target'],
            'isi'         => trim($validated['isi']),
            'dibuat_oleh' => auth()->id(),
        ]);

        return redirect()->route('admin.pengumuman')
            ->with('success', 'Pengumuman "' . trim($validated['judul']) . '" berhasil dipublikasikan.');
    }

    /**
     * Perbarui data pengumuman di database.
     */
    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'tanggal' => 'required|date',
            'target'  => 'required|in:semua,guru,murid',
            'isi'     => 'required|string|max:5000',
        ], [
            'judul.required'   => 'Judul pengumuman wajib diisi.',
            'tanggal.required' => 'Tanggal pengumuman wajib diisi.',
            'target.required'  => 'Target pembaca wajib dipilih.',
            'isi.required'     => 'Isi pengumuman wajib diisi.',
        ]);

        $pengumuman->update([
            'judul'   => trim($validated['judul']),
            'tanggal' => $validated['tanggal'],
            'target'  => $validated['target'],
            'isi'     => trim($validated['isi']),
        ]);

        return redirect()->route('admin.pengumuman')
            ->with('success', 'Pengumuman "' . $pengumuman->judul . '" berhasil diperbarui.');
    }

    /**
     * Hapus pengumuman dari database.
     */
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $judul = $pengumuman->judul;
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman')
            ->with('success', 'Pengumuman "' . $judul . '" berhasil dihapus.');
    }
}
