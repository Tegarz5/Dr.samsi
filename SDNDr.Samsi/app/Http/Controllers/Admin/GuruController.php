<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    /**
     * Tampilkan halaman Data Guru (form tambah + daftar guru).
     */
    public function index(Request $request)
    {
        $query = User::guru()->with('mapel')->orderBy('name');

        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('username', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%')
                  ->orWhere('nip', 'like', '%' . $keyword . '%');
            });
        }

        $semuaGuru          = $query->get();
        $daftarGuruAktif    = $semuaGuru->filter(function ($g) { return (bool) $g->is_active; })->values();
        $daftarGuruNonaktif = $semuaGuru->filter(function ($g) { return !(bool) $g->is_active; })->values();
        $daftarGuru         = $daftarGuruAktif;
        $daftarMapel        = MataPelajaran::aktif()->orderBy('nama_mapel')->get();
        $daftarKelas        = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('admin.guru.index', compact(
            'daftarGuru',
            'daftarGuruAktif',
            'daftarGuruNonaktif',
            'daftarMapel',
            'daftarKelas'
        ));
    }

    /**
     * Tambah akun guru baru ke database.
     */
    public function store(Request $request)
    {
        $usernameInput = trim((string) $request->input('username'));
        $emailInput    = trim((string) $request->input('email'));

        if ($emailInput === '' && str_contains($usernameInput, '@')) {
            $emailInput = $usernameInput;
        } elseif ($emailInput === '') {
            $slug = preg_replace('/[^a-zA-Z0-9._-]/', '', strtolower($usernameInput)) ?: ('guru' . time());
            $candidate = $slug . '@sdndrsamsi.sch.id';
            $counter = 1;
            while (User::where('email', $candidate)->exists()) {
                $candidate = $slug . $counter . '@sdndrsamsi.sch.id';
                $counter++;
            }
            $emailInput = $candidate;
        }

        $request->merge([
            'name'     => trim((string) $request->input('name')),
            'username' => $usernameInput,
            'email'    => $emailInput,
        ]);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'username'       => ['required', 'string', 'max:100', 'regex:/^\S+$/', 'unique:users,username'],
            'email'          => 'required|email|max:255|unique:users,email',
            'nip'            => ['nullable', 'string', 'max:50', 'regex:/^[0-9]+$/'],
            'mapel_id'       => 'nullable|exists:mata_pelajaran,id',
            'kelas_diajar'   => 'nullable|array',
            'kelas_diajar.*' => 'string|max:50',
            'password'       => 'required|string|min:6',
        ], [
            'name.required'     => 'Nama lengkap guru wajib diisi.',
            'username.required' => 'Username login wajib diisi.',
            'username.regex'    => 'Username login tidak boleh mengandung spasi.',
            'username.unique'   => 'Username login sudah digunakan.',
            'email.unique'      => 'Email sudah digunakan oleh akun lain.',
            'nip.regex'         => 'NIP hanya boleh berisi angka saja (tanpa huruf atau simbol).',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $mapelId = $validated['mapel_id'] ?? null;
        $kelasDiajar = $mapelId ? array_values($validated['kelas_diajar'] ?? []) : [];
        $jabatan = 'Guru Kelas';
        if ($mapelId) {
            $mapel = MataPelajaran::find($mapelId);
            $jabatan = $mapel ? 'Guru Mapel: ' . $mapel->nama_mapel : 'Guru Mapel';
        }

        User::create([
            'name'         => $validated['name'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'nip'          => $validated['nip'] ?? null,
            'role'         => 'guru',
            'jabatan'      => $jabatan,
            'mapel_id'     => $mapelId,
            'kelas_diajar' => $kelasDiajar,
            'password'     => Hash::make($validated['password']),
            'is_active'    => true,
        ]);

        return redirect()->route('admin.guru')
            ->with('success', 'Data guru "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data lengkap guru (nama, username, email, NIP, mapel, kelas diajar, status).
     */
    public function update(Request $request, $id)
    {
        $guru = User::guru()->findOrFail($id);

        $usernameInput = trim((string) $request->input('username'));
        $emailInput    = trim((string) ($request->input('email') ?: $guru->email));

        $request->merge([
            'name'     => trim((string) $request->input('name')),
            'username' => $usernameInput,
            'email'    => $emailInput,
        ]);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'username'       => ['required', 'string', 'max:100', 'regex:/^\S+$/', 'unique:users,username,' . $guru->id],
            'email'          => 'required|email|max:255|unique:users,email,' . $guru->id,
            'nip'            => ['nullable', 'string', 'max:50', 'regex:/^[0-9]+$/'],
            'mapel_id'       => 'nullable|exists:mata_pelajaran,id',
            'kelas_diajar'   => 'nullable|array',
            'kelas_diajar.*' => 'string|max:50',
            'is_active'      => 'nullable|boolean',
        ], [
            'name.required'     => 'Nama lengkap guru wajib diisi.',
            'username.required' => 'Username login wajib diisi.',
            'username.regex'    => 'Username login tidak boleh mengandung spasi.',
            'username.unique'   => 'Username login sudah digunakan.',
            'email.unique'      => 'Email sudah digunakan.',
            'nip.regex'         => 'NIP hanya boleh berisi angka saja (tanpa huruf atau simbol).',
        ]);

        $mapelId = $validated['mapel_id'] ?? null;
        $kelasDiajar = $mapelId ? array_values($validated['kelas_diajar'] ?? []) : [];
        $jabatan = 'Guru Kelas';
        if ($mapelId) {
            $mapel = MataPelajaran::find($mapelId);
            $jabatan = $mapel ? 'Guru Mapel: ' . $mapel->nama_mapel : 'Guru Mapel';
        }

        $guru->update([
            'name'         => $validated['name'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'nip'          => $validated['nip'] ?? null,
            'jabatan'      => $jabatan,
            'mapel_id'     => $mapelId,
            'kelas_diajar' => $kelasDiajar,
            'is_active'    => $request->has('is_active') ? $request->boolean('is_active') : $guru->is_active,
        ]);

        return redirect()->route('admin.guru')
            ->with('success', 'Data guru "' . $guru->name . '" berhasil diperbarui.');
    }

    /**
     * Ubah status aktif/nonaktif akun guru.
     */
    public function toggleStatus($id)
    {
        $guru = User::guru()->findOrFail($id);

        if ((int) $guru->id === (int) auth()->id()) {
            return redirect()->route('admin.guru')
                ->with('error', 'Tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $guru->update([
            'is_active' => !$guru->is_active,
        ]);

        $statusLabel = $guru->is_active ? 'Aktif' : 'Nonaktif';

        return redirect()->route('admin.guru')
            ->with('success', 'Status guru "' . $guru->name . '" berhasil diubah menjadi ' . $statusLabel . '.');
    }

    /**
     * Perbarui password akun guru.
     */
    public function updatePassword(Request $request, $id)
    {
        $guru = User::guru()->findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $guru->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.guru')
            ->with('success', 'Password guru "' . $guru->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus data guru dari database.
     */
    public function destroy($id)
    {
        $guru = User::guru()->findOrFail($id);

        if ((int) $guru->id === (int) auth()->id()) {
            return redirect()->route('admin.guru')
                ->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $nama = $guru->name;
        $guru->delete();

        return redirect()->route('admin.guru')
            ->with('success', 'Data guru "' . $nama . '" berhasil dihapus.');
    }
}
