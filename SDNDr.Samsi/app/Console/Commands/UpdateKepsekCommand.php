<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class UpdateKepsekCommand extends Command
{
    protected $signature = 'kepsek:update
                            {--name= : Nama lengkap Kepala Sekolah}
                            {--username= : Username login Kepala Sekolah}
                            {--email= : Email Kepala Sekolah}
                            {--nip= : NIP Kepala Sekolah}
                            {--password= : Password baru Kepala Sekolah (minimal 6 karakter)}';

    protected $description = 'Lihat atau perbarui data dan password akun Kepala Sekolah secara aman';

    public function handle(): int
    {
        $kepsek = User::where('role', 'kepala_sekolah')->first();

        if (!$kepsek) {
            $this->error('Akun Kepala Sekolah (role=kepala_sekolah) tidak ditemukan.');
            return 1;
        }

        $updates = [];

        if ($this->option('name')) {
            $updates['name'] = trim((string) $this->option('name'));
        }
        if ($this->option('username')) {
            $username = trim((string) $this->option('username'));
            if (User::where('username', $username)->where('id', '!=', $kepsek->id)->exists()) {
                $this->error("Username '{$username}' sudah digunakan oleh akun lain.");
                return 1;
            }
            $updates['username'] = $username;
        }
        if ($this->option('email')) {
            $email = trim((string) $this->option('email'));
            if (User::where('email', $email)->where('id', '!=', $kepsek->id)->exists()) {
                $this->error("Email '{$email}' sudah digunakan oleh akun lain.");
                return 1;
            }
            $updates['email'] = $email;
        }
        if ($this->option('nip') !== null) {
            $updates['nip'] = trim((string) $this->option('nip'));
        }
        if ($this->option('password')) {
            $password = (string) $this->option('password');
            if (strlen($password) < 6) {
                $this->error('Password minimal 6 karakter.');
                return 1;
            }
            $updates['password'] = Hash::make($password);
        }

        if (!empty($updates)) {
            $kepsek->update($updates);
            $kepsek->refresh();
            $this->info('Akun Kepala Sekolah berhasil diperbarui.');
        }

        $this->table(
            ['ID', 'Nama', 'Username', 'Email', 'NIP', 'Aktif'],
            [[
                $kepsek->id,
                $kepsek->name,
                $kepsek->username,
                $kepsek->email,
                $kepsek->nip ?? '-',
                $kepsek->is_active ? 'Ya' : 'Tidak',
            ]]
        );

        return 0;
    }
}
