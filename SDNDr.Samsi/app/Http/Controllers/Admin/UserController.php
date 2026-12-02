<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user dan statistik ringkas.
     */
    public function index(Request $request)
    {
        $query = User::query()->orderBy('id_user', 'desc');

        if ($request->filled('role')) {
            if ($request->role === 'siswa') {
                $query->whereIn('role', ['siswa', 'murid']);
            } else {
                $query->where('role', $request->role);
            }
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('is_active', (int) $request->status);
        }

        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', '%' . $keyword . '%')
                  ->orWhere('username', 'like', '%' . $keyword . '%')
                  ->orWhere('kelas_jabatan', 'like', '%' . $keyword . '%')
                  ->orWhere('nip', 'like', '%' . $keyword . '%')
                  ->orWhere('nisn', 'like', '%' . $keyword . '%');
            });
        }

        $daftarUser = $query->paginate(15);

        $totalUser       = User::count();
        $totalSiswa      = User::murid()->count();
        $totalGuru       = User::guru()->count();
        $totalAdminKepsek = User::whereIn('role', ['admin', 'kepala_sekolah'])->count();

        return view('admin.users.index', compact(
            'daftarUser',
            'totalUser',
            'totalSiswa',
            'totalGuru',
            'totalAdminKepsek'
        ));
    }

    /**
     * Simpan user baru ke database.
     */
    public function store(Request $request)
    {
        $request->merge([
            'username' => trim((string) $request->input('username')),
            'nama'     => trim((string) $request->input('nama')),
        ]);

        $validated = $request->validate([
            'nama'          => 'required|string|max:100',
            'username'      => ['required', 'string', 'max:50', 'regex:/^\S+$/', 'unique:users,username'],
            'password'      => 'required|string|min:6|confirmed',
            'role'          => 'required|in:siswa,guru,kepala_sekolah,admin',
            'kelas_jabatan' => 'nullable|string|max:50',
            'nip'           => 'nullable|string|max:255',
            'nisn'          => 'nullable|string|max:255',
            'is_active'     => 'nullable|boolean',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.regex'     => 'Username tidak boleh mengandung spasi.',
            'username.unique'    => 'Username sudah digunakan oleh user lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required'      => 'Role user wajib dipilih.',
            'role.in'            => 'Role yang dipilih tidak valid.',
        ]);

        User::create([
            'nama'          => $validated['nama'],
            'username'      => $validated['username'],
            'password'      => Hash::make($validated['password']),
            'role'          => $validated['role'],
            'kelas_jabatan' => $validated['kelas_jabatan'] ?? null,
            'nip'           => $validated['nip'] ?? null,
            'nisn'          => $validated['nisn'] ?? null,
            'is_active'     => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User "' . $validated['nama'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->merge([
            'username' => trim((string) $request->input('username')),
            'nama'     => trim((string) $request->input('nama')),
        ]);

        $validated = $request->validate([
            'nama'          => 'required|string|max:100',
            'username'      => ['required', 'string', 'max:50', 'regex:/^\S+$/', 'unique:users,username,' . $user->id_user . ',id_user'],
            'password'      => 'nullable|string|min:6|confirmed',
            'role'          => 'required|in:siswa,guru,kepala_sekolah,admin',
            'kelas_jabatan' => 'nullable|string|max:50',
            'nip'           => 'nullable|string|max:255',
            'nisn'          => 'nullable|string|max:255',
            'is_active'     => 'nullable|boolean',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.regex'     => 'Username tidak boleh mengandung spasi.',
            'username.unique'    => 'Username sudah digunakan oleh user lain.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'role.required'      => 'Role user wajib dipilih.',
            'role.in'            => 'Role yang dipilih tidak valid.',
        ]);

        $dataUpdate = [
            'nama'          => $validated['nama'],
            'username'      => $validated['username'],
            'role'          => $validated['role'],
            'kelas_jabatan' => $validated['kelas_jabatan'] ?? null,
            'nip'           => $validated['nip'] ?? null,
            'nisn'          => $validated['nisn'] ?? null,
            'is_active'     => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);

        return redirect()->route('admin.users')
            ->with('success', 'Data user "' . $user->nama . '" berhasil diperbarui.');
    }

    /**
     * Aktifkan atau nonaktifkan status user.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id_user === (int) auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users')
            ->with('success', 'Akun "' . $user->nama . '" berhasil ' . $statusLabel . '.');
    }

    /**
     * Hapus user dari database.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id_user === (int) auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User "' . $nama . '" berhasil dihapus.');
    }
}
