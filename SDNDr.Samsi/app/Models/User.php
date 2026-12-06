<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name', 'email', 'username', 'password',
        'role', 'nip', 'nisn', 'jabatan', 'mapel_id', 'kelas_diajar', 'foto', 'is_active',
    ];

    public function getIdUserAttribute()
    {
        return $this->attributes['id'] ?? $this->attributes['id_user'] ?? null;
    }

    public function getNamaAttribute()
    {
        return $this->attributes['name'] ?? $this->attributes['nama'] ?? null;
    }

    public function getUsernameAttribute($value = null)
    {
        return $value ?: ($this->attributes['email'] ?? null);
    }

    public function getKelasJabatanAttribute()
    {
        return $this->attributes['jabatan'] ?? $this->attributes['kelas_jabatan'] ?? null;
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
        'kelas_diajar'      => 'array',
    ];

    // Scopes
    public function scopeGuru($query)   { return $query->where('role', 'guru'); }
    public function scopeAdmin($query)  { return $query->where('role', 'admin'); }
    public function scopeMurid($query)  { return $query->whereIn('role', ['siswa', 'murid']); }
    public function scopeKepsek($query) { return $query->where('role', 'kepala_sekolah'); }

    public function isAdmin()     { return $this->role === 'admin'; }
    public function isGuru()      { return $this->role === 'guru'; }
    public function isGuruMapel() { return $this->isGuru() && !empty($this->mapel_id); }
    public function isMurid()     { return in_array($this->role, ['siswa', 'murid'], true); }
    public function isKepsek()    { return $this->role === 'kepala_sekolah'; }

    // Relasi
    public function mapel()       { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function waliKelasDi() { return $this->hasMany(Kelas::class, 'wali_kelas_id'); }
    public function evaluasi()    { return $this->hasMany(Evaluasi::class, 'guru_id'); }
    public function nilai()       { return $this->hasMany(Nilai::class, 'guru_id'); }
    public function arsip()       { return $this->hasMany(Arsip::class, 'diarsip_oleh'); }
}
