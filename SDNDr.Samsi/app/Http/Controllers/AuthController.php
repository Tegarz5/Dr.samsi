<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman form login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login berdasarkan username & password di database,
     * lalu arahkan ke dashboard sesuai role.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', trim($request->input('username')))->first();

        if (!$user) {
            return back()
                ->withErrors(['login' => 'Username tidak ditemukan.'])
                ->withInput($request->only('username'));
        }

        $passwordInput = $request->input('password');
        $passwordValid = Hash::check($passwordInput, $user->password) || $passwordInput === $user->password;

        if (!$passwordValid) {
            return back()
                ->withErrors(['login' => 'Password salah.'])
                ->withInput($request->only('username'));
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put([
            'id_user'       => $user->id_user,
            'nama'          => $user->nama,
            'username'      => $user->username,
            'role'          => $user->role,
            'kelas_jabatan' => $user->kelas_jabatan,
        ]);

        switch ($user->role) {
            case 'kepala_sekolah':
                return redirect()->route('kepsek.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'guru':
                return redirect()->route('dashboard.guru');
            case 'siswa':
            case 'murid':
                return redirect()->route('dashboard.murid');
            default:
                return redirect()->route('beranda');
        }
    }

    /**
     * Proses logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
