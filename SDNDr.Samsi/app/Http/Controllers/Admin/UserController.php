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
        $query = User::query()->orderBy('id', 'desc');

        if ($request->filled('role')) {
            if ($request->role === 'siswa' || $request->role === 'murid') {
                $query->where('role', 'murid');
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
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%')
                  ->orWhere('jabatan', 'like', '%' . $keyword . '%')
                  ->orWhere('nip', 'like', '%' . $keyword . '%')
                  ->orWhere('nisn', 'like', '%' . $keyword . '%');
            });
        }

        $daftarUser = $query->paginate(15);

        $totalUser       = User::count();
        $totalSiswa      = User::murid()->count();
        $totalGuru       = User::guru()->count();
        $totalAdminKepsek = User::where('role', 'admin')->count();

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
        $emailInput = trim((string) ($request->input('email') ?: $request->input('username')));
        $nameInput  = trim((string) ($request->input('name') ?: $request->input('nama')));
        $jabatanInput = $request->input('jabatan') ?: $request->input('kelas_jabatan');
        $roleInput  = $request->input('role') === 'siswa' ? 'murid' : $request->input('role');

        $request->merge([
            'email'   => $emailInput,
            'name'    => $nameInput,
            'jabatan' => $jabatanInput,
            'role'    => $roleInput,
        ]);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'role'      => 'required|in:murid,guru,admin',
            'jabatan'   => 'nullable|string|max:255',
            'nip'       => 'nullable|string|max:255',
            'nisn'      => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required'      => 'Role user wajib dipilih.',
            'role.in'            => 'Role yang dipilih tidak valid.',
        ]);

        User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
            'jabatan'   => $validated['jabatan'] ?? null,
            'nip'       => $validated['nip'] ?? null,
            'nisn'      => $validated['nisn'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $emailInput = trim((string) ($request->input('email') ?: $request->input('username')));
        $nameInput  = trim((string) ($request->input('name') ?: $request->input('nama')));
        $jabatanInput = $request->input('jabatan') ?: $request->input('kelas_jabatan');
        $roleInput  = $request->input('role') === 'siswa' ? 'murid' : $request->input('role');

        $request->merge([
            'email'   => $emailInput,
            'name'    => $nameInput,
            'jabatan' => $jabatanInput,
            'role'    => $roleInput,
        ]);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:6|confirmed',
            'role'      => 'required|in:murid,guru,admin',
            'jabatan'   => 'nullable|string|max:255',
            'nip'       => 'nullable|string|max:255',
            'nisn'      => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'role.required'      => 'Role user wajib dipilih.',
            'role.in'            => 'Role yang dipilih tidak valid.',
        ]);

        $dataUpdate = [
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'role'      => $validated['role'],
            'jabatan'   => $validated['jabatan'] ?? null,
            'nip'       => $validated['nip'] ?? null,
            'nisn'      => $validated['nisn'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);

        return redirect()->route('admin.users')
            ->with('success', 'Data user "' . $user->name . '" berhasil diperbarui.');
    }

    /**
     * Aktifkan atau nonaktifkan status user.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users')
            ->with('success', 'Akun "' . $user->name . '" berhasil ' . $statusLabel . '.');
    }

    /**
     * Hapus user dari database.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User "' . $nama . '" berhasil dihapus.');
    }
}
