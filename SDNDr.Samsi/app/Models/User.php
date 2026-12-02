<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama', 'username', 'password',
        'role', 'kelas_jabatan',
        'nip', 'nisn', 'jabatan', 'foto', 'is_active',
    ];

    public function getIdAttribute()
    {
        return $this->attributes[$this->getKeyName()] ?? $this->attributes['id_user'] ?? $this->attributes['id'] ?? null;
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
    ];

    // Scopes
    public function scopeGuru($query)   { return $query->where('role', 'guru'); }
    public function scopeAdmin($query)  { return $query->where('role', 'admin'); }
    public function scopeMurid($query)  { return $query->whereIn('role', ['siswa', 'murid']); }
    public function scopeKepsek($query) { return $query->where('role', 'kepala_sekolah'); }

    public function isAdmin()  { return $this->role === 'admin'; }
    public function isGuru()   { return $this->role === 'guru'; }
    public function isMurid()  { return in_array($this->role, ['siswa', 'murid'], true); }
    public function isKepsek() { return $this->role === 'kepala_sekolah'; }

    // Relasi
    public function evaluasi()    { return $this->hasMany(Evaluasi::class, 'guru_id'); }
    public function uploadNilai() { return $this->hasMany(UploadNilai::class, 'guru_id'); }
    public function nilai()       { return $this->hasMany(Nilai::class, 'guru_id'); }
    public function arsip()       { return $this->hasMany(Arsip::class, 'diarsip_oleh'); }
}
