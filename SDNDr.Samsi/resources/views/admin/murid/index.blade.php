@extends('layouts.Admin.app')

@section('title', 'Data Murid & Kenaikan Kelas')
@section('page-title', 'Data Murid & Kenaikan Kelas')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-users" style="color:#CC0000; margin-right:8px;"></i>Data Murid &amp; Kenaikan Kelas</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Murid
        </div>
    </div>
    <div style="font-size:13px; color:#888;">
        Total: <strong style="color:#CC0000;">{{ $daftarMurid->count() }}</strong> Murid
    </div>
</div>

<div class="row">
    {{-- Kiri: Tambah Murid + Kenaikan Kelas Massal --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-user-plus"></i> Tambah Murid</h4>

            <form action="{{ route('admin.murid.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">NISN (Juga Username Login) *</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required
                           class="form-control" placeholder="Contoh: 0123456001"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                           class="form-control" placeholder="Nama lengkap murid"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Kelas *</label>
                    <div class="kelas-search-wrap" style="position:relative;">
                        <input type="hidden" name="kelas" id="tambahMuridKelasVal" value="{{ old('kelas', $daftarKelas->first()->nama_kelas ?? '1A') }}">
                        <input type="text" id="tambahMuridKelasSearch" autocomplete="off" required
                               value="{{ old('kelas') ? old('kelas') : ($daftarKelas->first() ? $daftarKelas->first()->nama_kelas . ' (' . $daftarKelas->first()->tahun_ajaran . ')' : '1A (2026/2027)') }}"
                               placeholder="Cari kelas / tahun ajaran (mis: 1A, 2027)..."
                               class="form-control kelas-search-input"
                               data-target-hidden="tambahMuridKelasVal"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:32px;">
                        <i class="fa fa-search" style="position:absolute; right:11px; top:50%; transform:translateY(-50%); color:#aaa; font-size:12px; pointer-events:none;"></i>
                        <div class="kelas-search-dropdown" style="display:none; position:absolute; top:100%; left:0; right:0; z-index:999; background:#fff; border:1px solid #EAEAEA; border-radius:8px; margin-top:4px; max-height:200px; overflow-y:auto; box-shadow:0 8px 24px rgba(0,0,0,0.12);">
                            @forelse($daftarKelas as $k)
                                <div class="kelas-search-item"
                                     data-value="{{ $k->nama_kelas }}"
                                     data-label="{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})"
                                     data-search="{{ strtolower($k->nama_kelas . ' ' . $k->tahun_ajaran) }}"
                                     style="padding:8px 12px; font-size:13px; cursor:pointer; border-bottom:1px solid #F5F5F5;">
                                    <strong>{{ $k->nama_kelas }}</strong> <span style="color:#888; font-size:12px;">({{ $k->tahun_ajaran }})</span>
                                </div>
                            @empty
                                <div class="kelas-search-item" data-value="1A" data-label="1A (2026/2027)" data-search="1a 2026/2027"
                                     style="padding:8px 12px; font-size:13px; cursor:pointer;">1A (2026/2027)</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" value="{{ old('nama_ortu') }}"
                           class="form-control" placeholder="Nama orang tua / wali murid"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:16px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Password Akun (Default: password)</label>
                    <input type="password" name="password" minlength="6"
                           class="form-control" placeholder="Kosongkan untuk default: password"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-save"></i> Simpan Murid
                </button>
            </form>
        </div>

        {{-- Kenaikan Kelas / Kelulusan Massal --}}
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-level-up"></i> Kenaikan Kelas / Kelulusan Massal</h4>

            <form action="{{ route('admin.murid.naik-kelas') }}" method="POST">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Dari Kelas *</label>
                    <div class="kelas-search-wrap" style="position:relative;">
                        <input type="hidden" name="dari_kelas" id="dariKelasVal" value="{{ $daftarKelas->first()->nama_kelas ?? '' }}">
                        <input type="text" id="dariKelasSearch" autocomplete="off" required
                               value="{{ $daftarKelas->first() ? 'Kelas ' . $daftarKelas->first()->nama_kelas . ' (' . $daftarKelas->first()->tahun_ajaran . ')' : '' }}"
                               placeholder="Cari kelas asal (mis: 1A, 2026)..."
                               class="form-control kelas-search-input"
                               data-target-hidden="dariKelasVal"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:32px;">
                        <i class="fa fa-search" style="position:absolute; right:11px; top:50%; transform:translateY(-50%); color:#aaa; font-size:12px; pointer-events:none;"></i>
                        <div class="kelas-search-dropdown" style="display:none; position:absolute; top:100%; left:0; right:0; z-index:999; background:#fff; border:1px solid #EAEAEA; border-radius:8px; margin-top:4px; max-height:200px; overflow-y:auto; box-shadow:0 8px 24px rgba(0,0,0,0.12);">
                            @foreach($daftarKelas as $k)
                                <div class="kelas-search-item"
                                     data-value="{{ $k->nama_kelas }}"
                                     data-label="Kelas {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})"
                                     data-search="{{ strtolower('kelas ' . $k->nama_kelas . ' ' . $k->tahun_ajaran) }}"
                                     style="padding:8px 12px; font-size:13px; cursor:pointer; border-bottom:1px solid #F5F5F5;">
                                    <strong>Kelas {{ $k->nama_kelas }}</strong> <span style="color:#888; font-size:12px;">({{ $k->tahun_ajaran }})</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tindakan *</label>
                    <select name="tindakan" id="tindakanMassal" onchange="toggleKelasTujuan()" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="naik">Naik ke Kelas Tujuan</option>
                        <option value="lulus">Luluskan / Nonaktifkan</option>
                    </select>
                </div>

                <div id="kelasTujuanBox" style="margin-bottom:16px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Ke Kelas Tujuan (Jika Naik Kelas)</label>
                    <div class="kelas-search-wrap" style="position:relative;">
                        <input type="hidden" name="ke_kelas" id="keKelasSelect" value="">
                        <input type="text" id="keKelasSearch" autocomplete="off"
                               placeholder="Cari kelas tujuan (mis: 2A, 2027)..."
                               class="form-control kelas-search-input"
                               data-target-hidden="keKelasSelect"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-right:32px;">
                        <i class="fa fa-search" style="position:absolute; right:11px; top:50%; transform:translateY(-50%); color:#aaa; font-size:12px; pointer-events:none;"></i>
                        <div class="kelas-search-dropdown" style="display:none; position:absolute; top:100%; left:0; right:0; z-index:999; background:#fff; border:1px solid #EAEAEA; border-radius:8px; margin-top:4px; max-height:200px; overflow-y:auto; box-shadow:0 8px 24px rgba(0,0,0,0.12);">
                            @foreach($daftarKelas as $k)
                                <div class="kelas-search-item"
                                     data-value="{{ $k->nama_kelas }}"
                                     data-label="Kelas {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})"
                                     data-search="{{ strtolower('kelas ' . $k->nama_kelas . ' ' . $k->tahun_ajaran) }}"
                                     style="padding:8px 12px; font-size:13px; cursor:pointer; border-bottom:1px solid #F5F5F5;">
                                    <strong>Kelas {{ $k->nama_kelas }}</strong> <span style="color:#888; font-size:12px;">({{ $k->tahun_ajaran }})</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center; background:#2e7d32;">
                    <i class="fa fa-check-circle"></i> Proses Kenaikan Kelas
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Murid --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-list"></i> Daftar Murid
                </h4>

                <form action="{{ route('admin.murid') }}" method="GET" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NISN..."
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:160px;">
                    <select name="tahun_ajaran" onchange="this.form.submit()" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:155px;">
                        <option value="semua">Semua Tahun Ajaran</option>
                        @foreach($daftarTahunAjaran as $ta)
                            <option value="{{ $ta }}" {{ request('tahun_ajaran') === $ta ? 'selected' : '' }}>
                                TA {{ $ta }}
                            </option>
                        @endforeach
                    </select>
                    <select name="kelas" onchange="this.form.submit()" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:135px;">
                        <option value="semua">Semua Kelas</option>
                        @foreach($daftarKelas as $k)
                            <option value="{{ $k->nama_kelas }}" {{ request('kelas') === $k->nama_kelas ? 'selected' : '' }}>
                                Kelas {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-admin-primary" style="padding:6px 10px; font-size:12px;">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th style="text-align:center;">Kelas</th>
                            <th style="text-align:center;">Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarMurid as $murid)
                            @php
                                $akun = $akunMuridMap->get($murid->nisn);
                                $loginName = $akun ? $akun->username : $murid->nisn;
                            @endphp
                            <tr>
                                <td style="font-size:12.5px; color:#555; font-family:monospace;">{{ $murid->nisn }}</td>
                                <td>
                                    <div style="font-weight:700; color:#1a1a1a;">{{ $murid->nama }}</div>
                                    <div style="font-size:11px; color:#CC0000;">Login: {{ $loginName }}</div>
                                </td>
                                <td style="text-align:center;">
                                    <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:10px; font-weight:700; font-size:11.5px;">
                                        {{ $murid->kelas }}
                                    </span>
                                    @if($murid->tahun_ajaran)
                                        <div style="font-size:10.5px; color:#888; margin-top:3px;">{{ $murid->tahun_ajaran }}</div>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    @if($murid->is_active)
                                        <span style="background:#e8f5e9; color:#2e7d32; padding:3px 10px; border-radius:10px; font-size:11px; font-weight:700;">Aktif</span>
                                    @else
                                        <span style="background:#ffebee; color:#c62828; padding:3px 10px; border-radius:10px; font-size:11px; font-weight:700;">Lulus / Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <button type="button"
                                            onclick="bukaModalEditMurid(this)"
                                            data-id="{{ $murid->id }}"
                                            data-nisn="{{ $murid->nisn }}"
                                            data-nama="{{ $murid->nama }}"
                                            data-jk="{{ $murid->jenis_kelamin }}"
                                            data-kelas="{{ $murid->kelas }}"
                                            data-ortu="{{ $murid->nama_ortu ?? '' }}"
                                            data-hp="{{ $murid->no_hp_ortu ?? '' }}"
                                            data-alamat="{{ $murid->alamat ?? '' }}"
                                            data-active="{{ $murid->is_active ? '1' : '0' }}"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    <button type="button"
                                            data-id="{{ $murid->id }}"
                                            data-nama="{{ $murid->nama }}"
                                            onclick="bukaModalPasswordMurid(this.dataset.id, this.dataset.nama)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;">
                                        <i class="fa fa-key"></i> Edit Password
                                    </button>
                                    <button type="button"
                                            data-id="{{ $murid->id }}"
                                            data-nama="{{ $murid->nama }}"
                                            onclick="hapusMurid(this.dataset.id, this.dataset.nama)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:36px 14px; color:#999;">
                                    <i class="fa fa-users" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                                    Belum ada data murid terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusMurid" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Murid --}}
<div id="modalEditMurid" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:520px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Data Murid
            </h4>
            <button type="button" onclick="document.getElementById('modalEditMurid').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditMurid" method="POST">
            @csrf
            @method('PUT')
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">NISN *</label>
                    <input type="text" name="nisn" id="editMuridNisn" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" id="editMuridJk" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Lengkap *</label>
                <input type="text" name="nama" id="editMuridNama" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Kelas *</label>
                    <select name="kelas" id="editMuridKelas" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        @foreach($daftarKelas as $k)
                            <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Status</label>
                    <select name="is_active" id="editMuridActive" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="1">Aktif</option>
                        <option value="0">Lulus / Nonaktif</option>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" id="editMuridOrtu" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">No. HP Ortu</label>
                    <input type="text" name="no_hp_ortu" id="editMuridHp" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Alamat</label>
                <textarea name="alamat" id="editMuridAlamat" rows="2" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditMurid').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Password Murid --}}
<div id="modalPasswordMurid" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:440px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-key" style="margin-right:8px;"></i>Edit Password Murid
            </h4>
            <button type="button" onclick="document.getElementById('modalPasswordMurid').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formPasswordMurid" method="POST">
            @csrf
            @method('PUT')
            <p style="font-size:13px; color:#555; margin-bottom:14px;">
                Atur password baru untuk murid: <strong id="passwordMuridNama"></strong>
            </p>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Password Baru *</label>
                <input type="password" name="password" required minlength="6" class="form-control" placeholder="Minimal 6 karakter" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Konfirmasi Password Baru *</label>
                <input type="password" name="password_confirmation" required minlength="6" class="form-control" placeholder="Ulangi password baru" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalPasswordMurid').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-check"></i> Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleKelasTujuan() {
        var tindakan = document.getElementById('tindakanMassal').value;
        var box = document.getElementById('kelasTujuanBox');
        var searchEl = document.getElementById('keKelasSearch');
        if (tindakan === 'lulus') {
            box.style.display = 'none';
            if (searchEl) searchEl.required = false;
        } else {
            box.style.display = 'block';
            if (searchEl) searchEl.required = true;
        }
    }
    toggleKelasTujuan();

    document.querySelectorAll('.kelas-search-wrap').forEach(function(wrap) {
        var input = wrap.querySelector('.kelas-search-input');
        var hidden = document.getElementById(input.getAttribute('data-target-hidden'));
        var dropdown = wrap.querySelector('.kelas-search-dropdown');
        var items = wrap.querySelectorAll('.kelas-search-item');

        function filterItems(query) {
            var q = (query || '').trim().toLowerCase();
            var anyVisible = false;
            items.forEach(function(item) {
                var hay = item.getAttribute('data-search') || '';
                var match = !q || hay.indexOf(q) !== -1;
                item.style.display = match ? 'block' : 'none';
                if (match) anyVisible = true;
            });
            dropdown.style.display = anyVisible ? 'block' : 'none';
        }

        input.addEventListener('focus', function() {
            filterItems('');
        });

        input.addEventListener('input', function() {
            hidden.value = '';
            input.setCustomValidity('Pilih kelas dari daftar yang tersedia.');
            filterItems(input.value);
        });

        items.forEach(function(item) {
            item.addEventListener('mouseenter', function() {
                item.style.background = '#FFF5F5';
            });
            item.addEventListener('mouseleave', function() {
                item.style.background = '#FFFFFF';
            });
            item.addEventListener('mousedown', function(e) {
                e.preventDefault();
                hidden.value = item.getAttribute('data-value');
                input.value = item.getAttribute('data-label');
                input.setCustomValidity('');
                dropdown.style.display = 'none';
            });
        });

        document.addEventListener('click', function(e) {
            if (!wrap.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    });

    function bukaModalEditMurid(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditMurid').action = '{{ url("/admin/murid") }}/' + id;
        document.getElementById('editMuridNisn').value = btn.getAttribute('data-nisn') || '';
        document.getElementById('editMuridNama').value = btn.getAttribute('data-nama') || '';
        document.getElementById('editMuridJk').value = btn.getAttribute('data-jk') || 'L';

        var kelasSelect = document.getElementById('editMuridKelas');
        var kelasVal = btn.getAttribute('data-kelas') || '';
        if (kelasVal && ![...kelasSelect.options].some(o => o.value === kelasVal)) {
            var opt = document.createElement('option');
            opt.value = kelasVal;
            opt.text = kelasVal;
            kelasSelect.add(opt);
        }
        kelasSelect.value = kelasVal;

        document.getElementById('editMuridOrtu').value = btn.getAttribute('data-ortu') || '';
        document.getElementById('editMuridHp').value = btn.getAttribute('data-hp') || '';
        document.getElementById('editMuridAlamat').value = btn.getAttribute('data-alamat') || '';
        document.getElementById('editMuridActive').value = btn.getAttribute('data-active') || '1';
        document.getElementById('modalEditMurid').style.display = 'flex';
    }

    function bukaModalPasswordMurid(id, nama) {
        document.getElementById('formPasswordMurid').action = '{{ url("/admin/murid") }}/' + id + '/password';
        document.getElementById('passwordMuridNama').textContent = nama;
        document.getElementById('modalPasswordMurid').style.display = 'flex';
    }

    function hapusMurid(id, nama) {
        showAdminConfirm({
            title: 'Hapus Data Murid',
            message: 'Yakin ingin menghapus murid "' + nama + '" beserta akun loginnya?',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusMurid');
                form.action = '{{ url("/admin/murid") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
