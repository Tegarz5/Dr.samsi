<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Tampilkan halaman Data Murid & Kenaikan Kelas.
     */
    public function index(Request $request)
    {
        $query = Siswa::query()->orderBy('kelas')->orderBy('nama');

        if ($request->filled('tahun_ajaran') && $request->tahun_ajaran !== 'semua') {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        if ($request->filled('kelas') && $request->kelas !== 'semua') {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', '%' . $keyword . '%')
                  ->orWhere('nisn', 'like', '%' . $keyword . '%')
                  ->orWhere('nama_ortu', 'like', '%' . $keyword . '%');
            });
        }

        $daftarMurid = $query->get();
        $daftarKelas = Kelas::orderByDesc('tahun_ajaran')->orderBy('tingkat')->orderBy('nama_kelas')->get();
        $daftarTahunAjaran = Siswa::whereNotNull('tahun_ajaran')
            ->where('tahun_ajaran', '!=', '')
            ->distinct()
            ->pluck('tahun_ajaran')
            ->merge(
                Kelas::whereNotNull('tahun_ajaran')
                    ->where('tahun_ajaran', '!=', '')
                    ->distinct()
                    ->pluck('tahun_ajaran')
            )
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();
        $akunMuridMap = User::murid()->whereNotNull('nisn')->get()->keyBy('nisn');

        return view('admin.murid.index', compact(
            'daftarMurid',
            'daftarKelas',
            'daftarTahunAjaran',
            'akunMuridMap'
        ));
    }

    /**
     * Simpan data murid baru beserta akun loginnya.
     */
    public function store(Request $request)
    {
        $request->merge([
            'nisn' => trim((string) $request->input('nisn')),
            'nama' => trim((string) $request->input('nama')),
        ]);

        $validated = $request->validate([
            'nisn'          => 'required|string|max:20|unique:siswa,nisn',
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas'         => 'required|string|max:50',
            'nama_ortu'     => 'nullable|string|max:255',
            'no_hp_ortu'    => 'nullable|string|max:30',
            'alamat'        => 'nullable|string|max:500',
            'password'      => 'nullable|string|min:6',
        ], [
            'nisn.required'          => 'NISN wajib diisi.',
            'nisn.unique'            => 'NISN sudah terdaftar.',
            'nama.required'          => 'Nama lengkap murid wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'kelas.required'         => 'Kelas wajib dipilih.',
            'password.min'           => 'Password minimal 6 karakter.',
        ]);

        $kelasObj = Kelas::where('nama_kelas', $validated['kelas'])->orderByDesc('tahun_ajaran')->first();
        $rombel = $kelasObj ? ('Kelas ' . $kelasObj->tingkat) : $validated['kelas'];
        $tahunAjaran = $kelasObj ? $kelasObj->tahun_ajaran : '2026/2027';

        $siswa = Siswa::create([
            'nisn'          => $validated['nisn'],
            'nama'          => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'kelas'         => $validated['kelas'],
            'rombel'        => $rombel,
            'tahun_ajaran'  => $tahunAjaran,
            'nama_ortu'     => $validated['nama_ortu'] ?? null,
            'no_hp_ortu'    => $validated['no_hp_ortu'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
            'is_active'     => true,
        ]);

        $plainPassword = $request->filled('password') ? $validated['password'] : 'password';
        $this->syncUserAccount($siswa, $plainPassword);

        return redirect()->route('admin.murid')
            ->with('success', 'Data murid "' . $siswa->nama . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data murid dan sinkronkan dengan akun login.
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $oldNisn = $siswa->nisn;

        $request->merge([
            'nisn' => trim((string) $request->input('nisn')),
            'nama' => trim((string) $request->input('nama')),
        ]);

        $validated = $request->validate([
            'nisn'          => 'required|string|max:20|unique:siswa,nisn,' . $siswa->id,
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas'         => 'required|string|max:50',
            'nama_ortu'     => 'nullable|string|max:255',
            'no_hp_ortu'    => 'nullable|string|max:30',
            'alamat'        => 'nullable|string|max:500',
            'is_active'     => 'nullable|boolean',
        ], [
            'nisn.required'  => 'NISN wajib diisi.',
            'nisn.unique'    => 'NISN sudah digunakan murid lain.',
            'nama.required'  => 'Nama lengkap murid wajib diisi.',
            'kelas.required' => 'Kelas wajib dipilih.',
        ]);

        $kelasObj = Kelas::where('nama_kelas', $validated['kelas'])->orderByDesc('tahun_ajaran')->first();
        $rombel = $kelasObj ? ('Kelas ' . $kelasObj->tingkat) : $siswa->rombel;
        $tahunAjaran = $kelasObj ? $kelasObj->tahun_ajaran : $siswa->tahun_ajaran;

        $siswa->update([
            'nisn'          => $validated['nisn'],
            'nama'          => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'kelas'         => $validated['kelas'],
            'rombel'        => $rombel,
            'tahun_ajaran'  => $tahunAjaran,
            'nama_ortu'     => $validated['nama_ortu'] ?? null,
            'no_hp_ortu'    => $validated['no_hp_ortu'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
            'is_active'     => $request->has('is_active') ? $request->boolean('is_active') : $siswa->is_active,
        ]);

        $user = User::murid()->where('nisn', $oldNisn)->first();
        if ($user) {
            $user->update([
                'name'      => $siswa->nama,
                'nisn'      => $siswa->nisn,
                'username'  => $user->username === $oldNisn ? $siswa->nisn : $user->username,
                'jabatan'   => $siswa->kelas,
                'is_active' => $siswa->is_active,
            ]);
        } else {
            $this->syncUserAccount($siswa, 'password');
        }

        return redirect()->route('admin.murid')
            ->with('success', 'Data murid "' . $siswa->nama . '" berhasil diperbarui.');
    }

    /**
     * Perbarui password akun login murid.
     */
    public function updatePassword(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::murid()->where('nisn', $siswa->nisn)->first();
        if ($user) {
            $user->update(['password' => Hash::make($validated['password'])]);
        } else {
            $this->syncUserAccount($siswa, $validated['password']);
        }

        return redirect()->route('admin.murid')
            ->with('success', 'Password akun murid "' . $siswa->nama . '" berhasil diperbarui.');
    }

    /**
     * Proses kenaikan kelas atau kelulusan massal.
     */
    public function naikKelas(Request $request)
    {
        $validated = $request->validate([
            'dari_kelas' => 'required|string|max:50',
            'tindakan'   => 'required|in:naik,lulus',
            'ke_kelas'   => 'nullable|required_if:tindakan,naik|string|max:50',
        ], [
            'dari_kelas.required' => 'Kelas asal wajib dipilih.',
            'ke_kelas.required_if' => 'Kelas tujuan wajib dipilih untuk kenaikan kelas.',
        ]);

        $muridList = Siswa::where('kelas', $validated['dari_kelas'])
            ->where('is_active', true)
            ->get();

        if ($muridList->isEmpty()) {
            return redirect()->route('admin.murid')
                ->with('error', 'Tidak ada murid aktif di kelas ' . $validated['dari_kelas'] . '.');
        }

        $nisnList = $muridList->pluck('nisn')->filter()->toArray();

        if ($validated['tindakan'] === 'naik') {
            $kelasTujuan = Kelas::where('nama_kelas', $validated['ke_kelas'])->orderByDesc('tahun_ajaran')->first();
            $rombelBaru  = $kelasTujuan ? ('Kelas ' . $kelasTujuan->tingkat) : $validated['ke_kelas'];

            $updateData = [
                'kelas'  => $validated['ke_kelas'],
                'rombel' => $rombelBaru,
            ];
            if ($kelasTujuan && $kelasTujuan->tahun_ajaran) {
                $updateData['tahun_ajaran'] = $kelasTujuan->tahun_ajaran;
            }

            Siswa::where('kelas', $validated['dari_kelas'])
                ->where('is_active', true)
                ->update($updateData);

            if (!empty($nisnList)) {
                User::murid()->whereIn('nisn', $nisnList)->update(['jabatan' => $validated['ke_kelas']]);
            }

            return redirect()->route('admin.murid')
                ->with('success', $muridList->count() . ' murid dari kelas ' . $validated['dari_kelas'] . ' berhasil dinaikkan ke kelas ' . $validated['ke_kelas'] . '.');
        }

        Siswa::where('kelas', $validated['dari_kelas'])
            ->where('is_active', true)
            ->update(['is_active' => false]);

        if (!empty($nisnList)) {
            User::murid()->whereIn('nisn', $nisnList)->update(['is_active' => false]);
        }

        return redirect()->route('admin.murid')
            ->with('success', $muridList->count() . ' murid dari kelas ' . $validated['dari_kelas'] . ' berhasil diluluskan / dinonaktifkan.');
    }

    /**
     * Hapus data murid dan akun loginnya.
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $nama = $siswa->nama;

        DB::transaction(function () use ($siswa) {
            DB::table('nilai')->where('siswa_id', $siswa->id)->delete();
            DB::table('absensi')->where('siswa_id', $siswa->id)->delete();
            User::murid()->where('nisn', $siswa->nisn)->delete();
            $siswa->delete();
        });

        return redirect()->route('admin.murid')
            ->with('success', 'Data murid "' . $nama . '" berhasil dihapus.');
    }

    private function syncUserAccount(Siswa $siswa, string $plainPassword): void
    {
        $email = $siswa->nisn . '@murid.sdndrsamsi.sch.id';
        $counter = 1;
        while (User::where('email', $email)->where('nisn', '!=', $siswa->nisn)->exists()) {
            $email = $siswa->nisn . '_' . $counter . '@murid.sdndrsamsi.sch.id';
            $counter++;
        }

        User::updateOrCreate(
            ['nisn' => $siswa->nisn, 'role' => 'murid'],
            [
                'name'      => $siswa->nama,
                'username'  => $siswa->nisn,
                'email'     => $email,
                'jabatan'   => $siswa->kelas,
                'password'  => Hash::make($plainPassword),
                'is_active' => $siswa->is_active,
            ]
        );
    }
}
