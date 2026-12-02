@extends('layouts.Admin.app')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('content')
@php
    $roleBadge = [
        'admin'          => ['label' => 'Admin',          'bg' => '#FFF5F5', 'txt' => '#CC0000'],
        'kepala_sekolah' => ['label' => 'Kepala Sekolah', 'bg' => '#FFF8E1', 'txt' => '#8B0000'],
        'guru'           => ['label' => 'Guru',           'bg' => '#E3F2FD', 'txt' => '#1565c0'],
        'siswa'          => ['label' => 'Siswa',          'bg' => '#E8F5E9', 'txt' => '#2e7d32'],
        'murid'          => ['label' => 'Siswa',          'bg' => '#E8F5E9', 'txt' => '#2e7d32'],
    ];

    $currentUserId = auth()->user()->id_user ?? auth()->id();
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-users" style="color:#CC0000; margin-right:8px;"></i>Kelola User</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Kelola User
        </div>
    </div>
    <button type="button" class="btn-admin-primary" onclick="bukaModalTambahUser()">
        <i class="fa fa-user-plus"></i> Tambah User Baru
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Total Akun Terdaftar</div>
                    <div class="stat-card-value">{{ $totalUser }}</div>
                    <div class="stat-card-desc">Semua role pengguna</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#FFF5F5; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-users" style="font-size:20px; color:#CC0000;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Akun Siswa</div>
                    <div class="stat-card-value" style="color:#2e7d32;">{{ $totalSiswa }}</div>
                    <div class="stat-card-desc">Peserta didik</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#E8F5E9; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-graduation-cap" style="font-size:20px; color:#2e7d32;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#1565c0;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Akun Guru</div>
                    <div class="stat-card-value" style="color:#1565c0;">{{ $totalGuru }}</div>
                    <div class="stat-card-desc">Tenaga pendidik</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#E3F2FD; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-id-badge" style="font-size:20px; color:#1565c0;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card yellow">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Admin &amp; Kepsek</div>
                    <div class="stat-card-value">{{ $totalAdminKepsek }}</div>
                    <div class="stat-card-desc">Pengelola &amp; pimpinan</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#FFF8E1; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-shield" style="font-size:20px; color:#8B0000;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Search --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.users') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:150px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Role</label>
            <select name="role" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="kepala_sekolah" {{ request('role') === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
        </div>
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Status Akun</label>
            <select name="status" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div style="flex:2; min-width:220px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari User</label>
            <div style="position:relative;">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="Cari nama, username, kelas/jabatan, NIP/NISN..."
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-left:36px;">
                <i class="fa fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px;"></i>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Filter
            </button>
            @if(request()->filled('role') || request()->filled('status') || request()->filled('cari'))
                <a href="{{ route('admin.users') }}" class="btn-admin-secondary" style="height:38px;">
                    <i class="fa fa-refresh"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Daftar User --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap; gap:10px;">
        <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
            <i class="fa fa-list-ul"></i> Daftar Akun Pengguna
        </h4>
        <span style="font-size:12px; color:#888; font-weight:500;">
            Menampilkan {{ $daftarUser->count() }} dari {{ $daftarUser->total() }} user
        </span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th style="width:45px;">#</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kelas / Jabatan</th>
                    <th>NIP / NISN</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarUser as $index => $user)
                    @php
                        $badge = $roleBadge[$user->role] ?? ['label' => ucfirst($user->role), 'bg' => '#F5F5F5', 'txt' => '#555'];
                        $isSelf = (int) $user->id_user === (int) $currentUserId;
                        $inisial = strtoupper(substr($user->nama ?? 'U', 0, 1));
                    @endphp
                    <tr>
                        <td style="color:#aaa; font-size:12px;">{{ $daftarUser->firstItem() + $index }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:34px; height:34px; border-radius:50%; background:{{ $badge['bg'] }}; color:{{ $badge['txt'] }}; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:13px; flex-shrink:0; border:1px solid rgba(0,0,0,0.06);">
                                    {{ $inisial }}
                                </div>
                                <div>
                                    <div style="font-weight:700; color:#1a1a1a;">
                                        {{ $user->nama }}
                                        @if($isSelf)
                                            <span style="background:#FFF8E1; color:#8B0000; font-size:10px; padding:2px 7px; border-radius:10px; font-weight:700; margin-left:4px;">Akun Anda</span>
                                        @endif
                                    </div>
                                    <div style="font-size:11px; color:#aaa;">ID #{{ $user->id_user }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-family:monospace; background:#F8F9FA; border:1px solid #EAEAEA; padding:3px 8px; border-radius:6px; font-size:12px; color:#333;">
                                {{ $user->username }}
                            </span>
                        </td>
                        <td>
                            <span style="background:{{ $badge['bg'] }}; color:{{ $badge['txt'] }}; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700; white-space:nowrap;">
                                {{ $badge['label'] }}
                            </span>
                        </td>
                        <td style="font-size:13px; color:#555;">{{ $user->kelas_jabatan ?: '—' }}</td>
                        <td style="font-size:12px; color:#666;">
                            @if($user->nip)
                                <div><strong>NIP:</strong> {{ $user->nip }}</div>
                            @endif
                            @if($user->nisn)
                                <div><strong>NISN:</strong> {{ $user->nisn }}</div>
                            @endif
                            @if(!$user->nip && !$user->nisn)
                                <span style="color:#bbb;">—</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if($user->is_active)
                                <span style="background:#e8f5e9; color:#2e7d32; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                    <i class="fa fa-check-circle"></i> Aktif
                                </span>
                            @else
                                <span style="background:#ffebee; color:#c62828; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                    <i class="fa fa-times-circle"></i> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td style="text-align:center; white-space:nowrap;">
                            {{-- Edit User --}}
                            <button type="button"
                                    onclick="bukaModalEditUser(this)"
                                    data-id="{{ $user->id_user }}"
                                    data-nama="{{ $user->nama }}"
                                    data-username="{{ $user->username }}"
                                    data-role="{{ $user->role }}"
                                    data-kelas-jabatan="{{ $user->kelas_jabatan ?? '' }}"
                                    data-nip="{{ $user->nip ?? '' }}"
                                    data-nisn="{{ $user->nisn ?? '' }}"
                                    data-is-active="{{ $user->is_active ? '1' : '0' }}"
                                    class="btn-admin-secondary"
                                    style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;"
                                    title="Edit User">
                                <i class="fa fa-pencil"></i>
                            </button>

                            @if(!$isSelf)
                                {{-- Toggle Status --}}
                                <button type="button"
                                        onclick="toggleStatusUser({{ $user->id_user }}, '{{ e($user->nama) }}', {{ $user->is_active ? 'true' : 'false' }})"
                                        class="btn-admin-secondary"
                                        style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:{{ $user->is_active ? '#fff8e1' : '#e8f5e9' }}; color:{{ $user->is_active ? '#f57f17' : '#2e7d32' }}; border-color:{{ $user->is_active ? '#ffe082' : '#c8e6c9' }};"
                                        title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                    <i class="fa {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>

                                {{-- Hapus User --}}
                                <button type="button"
                                        onclick="hapusUser({{ $user->id_user }}, '{{ e($user->nama) }}')"
                                        class="btn-admin-secondary"
                                        style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;"
                                        title="Hapus User">
                                    <i class="fa fa-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:36px 14px !important; color:#999;">
                            <i class="fa fa-user-times" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                            Tidak ada data user yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($daftarUser, 'links'))
        <div style="margin-top:20px;">
            {{ $daftarUser->appends(request()->query())->links() }}
        </div>
    @endif
</div>

{{-- Hidden Forms for Toggle Status & Delete --}}
<form id="formToggleStatusUser" method="POST" style="display:none;">
    @csrf
</form>

<form id="formHapusUser" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah User Baru --}}
<div id="modalTambahUser" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-user-plus" style="margin-right:8px;"></i>Tambah User Baru
            </h4>
            <button type="button" onclick="tutupModal('modalTambahUser')"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer; line-height:1;">&times;</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_form_mode" value="create">

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('_form_mode') === 'create' ? old('nama') : '' }}" required
                       class="form-control" placeholder="Contoh: Siti Aminah, S.Pd."
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Username *</label>
                    <input type="text" name="username" value="{{ old('_form_mode') === 'create' ? old('username') : '' }}" required
                           class="form-control" placeholder="Contoh: guru_siti (tanpa spasi)"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Role *</label>
                    <select name="role" id="tambahRole" required onchange="updatePlaceholderKelasJabatan('tambahRole', 'tambahKelasJabatan')"
                            class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="">-- Pilih Role --</option>
                        <option value="siswa" {{ old('_form_mode') === 'create' && old('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ old('_form_mode') === 'create' && old('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="kepala_sekolah" {{ old('_form_mode') === 'create' && old('role') === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                        <option value="admin" {{ old('_form_mode') === 'create' && old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Jabatan</label>
                <input type="text" name="kelas_jabatan" id="tambahKelasJabatan"
                       value="{{ old('_form_mode') === 'create' ? old('kelas_jabatan') : '' }}"
                       class="form-control" placeholder="Contoh: Kelas 5A / Wali Kelas 5A / Administrator"
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NIP <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                    <input type="text" name="nip" value="{{ old('_form_mode') === 'create' ? old('nip') : '' }}"
                           class="form-control" placeholder="Khusus Guru / Pegawai"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NISN <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                    <input type="text" name="nisn" value="{{ old('_form_mode') === 'create' ? old('nisn') : '' }}"
                           class="form-control" placeholder="Khusus Siswa"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Password * <span style="font-weight:400; color:#999;">(Min. 6 karakter)</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="tambahPassword" required minlength="6"
                               class="form-control" placeholder="Minimal 6 karakter"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:36px;">
                        <button type="button" onclick="togglePasswordVisibility('tambahPassword', this)"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#999; cursor:pointer;">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Konfirmasi Password *</label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirmation" id="tambahPasswordConfirm" required minlength="6"
                               class="form-control" placeholder="Ulangi password"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:36px;">
                        <button type="button" onclick="togglePasswordVisibility('tambahPasswordConfirm', this)"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#999; cursor:pointer;">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div style="margin-bottom:22px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Akun</label>
                <select name="is_active" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                    <option value="1" selected>Aktif</option>
                    <option value="0" {{ old('_form_mode') === 'create' && old('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="tutupModal('modalTambahUser')" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit User --}}
<div id="modalEditUser" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Data User
            </h4>
            <button type="button" onclick="tutupModal('modalEditUser')"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer; line-height:1;">&times;</button>
        </div>

        <form id="formEditUserAction" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_mode" value="edit">

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Lengkap *</label>
                <input type="text" name="nama" id="editNama" required
                       class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Username *</label>
                    <input type="text" name="username" id="editUsername" required
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Role *</label>
                    <select name="role" id="editRole" required onchange="updatePlaceholderKelasJabatan('editRole', 'editKelasJabatan')"
                            class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="kepala_sekolah">Kepala Sekolah</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Jabatan</label>
                <input type="text" name="kelas_jabatan" id="editKelasJabatan"
                       class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NIP <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                    <input type="text" name="nip" id="editNip"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NISN <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                    <input type="text" name="nisn" id="editNisn"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Password Baru <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="editPassword" minlength="6"
                               class="form-control" placeholder="Kosongkan jika tidak diubah"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:36px;">
                        <button type="button" onclick="togglePasswordVisibility('editPassword', this)"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#999; cursor:pointer;">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Konfirmasi Password Baru</label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirmation" id="editPasswordConfirm" minlength="6"
                               class="form-control" placeholder="Ulangi password baru"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:36px;">
                        <button type="button" onclick="togglePasswordVisibility('editPasswordConfirm', this)"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#999; cursor:pointer;">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div style="margin-bottom:22px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Akun</label>
                <select name="is_active" id="editIsActive" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="tutupModal('modalEditUser')" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalTambahUser() {
    document.getElementById('modalTambahUser').style.display = 'flex';
}

function tutupModal(id) {
    document.getElementById(id).style.display = 'none';
}

function bukaModalEditUser(btn) {
    var id = btn.getAttribute('data-id');
    var role = btn.getAttribute('data-role');
    if (role === 'murid') role = 'siswa';

    document.getElementById('formEditUserAction').action = '{{ url("admin/users") }}/' + id;
    document.getElementById('editNama').value = btn.getAttribute('data-nama') || '';
    document.getElementById('editUsername').value = btn.getAttribute('data-username') || '';
    document.getElementById('editRole').value = role;
    document.getElementById('editKelasJabatan').value = btn.getAttribute('data-kelas-jabatan') || '';
    document.getElementById('editNip').value = btn.getAttribute('data-nip') || '';
    document.getElementById('editNisn').value = btn.getAttribute('data-nisn') || '';
    document.getElementById('editIsActive').value = btn.getAttribute('data-is-active') || '1';
    document.getElementById('editPassword').value = '';
    document.getElementById('editPasswordConfirm').value = '';

    updatePlaceholderKelasJabatan('editRole', 'editKelasJabatan');
    document.getElementById('modalEditUser').style.display = 'flex';
}

function toggleStatusUser(id, nama, sedangAktif) {
    var aksi = sedangAktif ? 'menonaktifkan' : 'mengaktifkan';
    adminConfirm({
        title: (sedangAktif ? 'Nonaktifkan' : 'Aktifkan') + ' Akun User',
        message: 'Yakin ingin ' + aksi + ' akun "' + nama + '"?',
        confirmText: 'Ya, Lanjutkan',
        type: sedangAktif ? 'danger' : 'gold',
        onConfirm: function() {
            var form = document.getElementById('formToggleStatusUser');
            form.action = '{{ url("admin/users") }}/' + id + '/toggle-status';
            form.submit();
        }
    });
}

function hapusUser(id, nama) {
    adminConfirm({
        title: 'Hapus Akun User',
        message: 'Yakin ingin menghapus akun "' + nama + '"? Tindakan ini tidak dapat dibatalkan.',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusUser');
            form.action = '{{ url("admin/users") }}/' + id;
            form.submit();
        }
    });
}

function togglePasswordVisibility(inputId, btn) {
    var input = document.getElementById(inputId);
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa fa-eye';
    }
}

function updatePlaceholderKelasJabatan(selectId, inputId) {
    var role = document.getElementById(selectId).value;
    var input = document.getElementById(inputId);
    var placeholders = {
        siswa: 'Contoh: Kelas 5A',
        guru: 'Contoh: Wali Kelas 5A / Guru Matematika',
        kepala_sekolah: 'Contoh: Kepala Sekolah',
        admin: 'Contoh: Administrator'
    };
    input.placeholder = placeholders[role] || 'Contoh: Kelas 5A / Wali Kelas 5A / Administrator';
}

@if($errors->any() && old('_form_mode') === 'create')
    document.addEventListener('DOMContentLoaded', function() {
        bukaModalTambahUser();
    });
@endif
</script>
@endsection
