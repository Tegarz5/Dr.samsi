@extends('layouts.Admin.app')

@section('title', 'Data Guru')
@section('page-title', 'Data Guru')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-user" style="color:#CC0000; margin-right:8px;"></i>Data Guru</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Guru
        </div>
    </div>
    <div style="font-size:13px; color:#888; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
        <span>Tenaga Pengajar Aktif: <strong style="color:#CC0000;">{{ $daftarGuruAktif->count() }}</strong> Guru</span>
        @if($daftarGuruNonaktif->count() > 0)
            <span style="background:#FFF3E0; color:#E65100; border:1px solid #FFE0B2; padding:2px 10px; border-radius:12px; font-size:12px; font-weight:700;">
                {{ $daftarGuruNonaktif->count() }} Nonaktif
            </span>
        @endif
    </div>
</div>

<div class="row">
    {{-- Kiri: Tambah Guru --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-user-plus"></i> Tambah Guru</h4>

            <form action="{{ route('admin.guru.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="form-control" placeholder="Contoh: Budi Santoso, S.Pd."
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Username Login *</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                           class="form-control" placeholder="Contoh: guru1"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NIP <span style="font-weight:400; color:#999;">(Opsional, hanya angka)</span></label>
                    <input type="text" name="nip" value="{{ old('nip') }}" inputmode="numeric" pattern="[0-9]*"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                           class="form-control" placeholder="Contoh: 198503102010011002"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Guru *</label>
                    <select id="tambahJenisGuru" onchange="toggleMapelSelect('tambah')" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="kelas" {{ old('mapel_id') ? '' : 'selected' }}>Wali Kelas / Guru Kelas</option>
                        <option value="mapel" {{ old('mapel_id') ? 'selected' : '' }}>Guru Mata Pelajaran Khusus</option>
                    </select>
                </div>

                <div id="tambahMapelWrap" style="margin-bottom:14px; {{ old('mapel_id') ? '' : 'display:none;' }}">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran Khusus *</label>
                    <select name="mapel_id" id="tambahGuruMapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Password *</label>
                    <input type="password" name="password" required minlength="6"
                           class="form-control" placeholder="Minimal 6 karakter"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-save"></i> Simpan Guru
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Guru --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-list"></i> Daftar Guru Aktif
                </h4>
                <form action="{{ route('admin.guru') }}" method="GET" style="display:flex; gap:6px; align-items:center;">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / username / NIP..."
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:210px;">
                    <button type="submit" class="btn-admin-primary" style="padding:6px 12px; font-size:12px;">
                        <i class="fa fa-search"></i>
                    </button>
                    @if(request('cari'))
                        <a href="{{ route('admin.guru') }}" class="btn-admin-secondary" style="padding:6px 10px; font-size:12px;">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Jenis &amp; Kelas Diajar</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarGuruAktif as $guru)
                            @php
                                $kelasArr = is_array($guru->kelas_diajar) ? $guru->kelas_diajar : [];
                                $isGuruMapel = !empty($guru->mapel_id) && $guru->mapel;
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight:700; color:#1a1a1a;">{{ $guru->name }}</div>
                                    <div style="font-size:11.5px; color:#888;">NIP: {{ $guru->nip ?: '-' }}</div>
                                </td>
                                <td>
                                    <span style="font-family:monospace; color:#CC0000; font-weight:600; font-size:12.5px;">
                                        {{ $guru->username }}
                                    </span>
                                </td>
                                <td>
                                    @if($isGuruMapel)
                                        <span style="display:inline-block; background:#FFF8E1; color:#8B0000; border:1px solid #FFE082; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                            Guru Mapel: {{ $guru->mapel->nama_mapel }}
                                        </span>
                                        @if(count($kelasArr) > 0)
                                            <div style="font-size:11px; color:#666; margin-top:4px;">
                                                Kelas: {{ implode(', ', $kelasArr) }}
                                            </div>
                                        @endif
                                    @else
                                        <span style="display:inline-block; background:#FFF5F5; color:#CC0000; border:1px solid #FFE5E5; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                            Guru Kelas
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <button type="button"
                                            onclick="bukaModalEditGuru(this)"
                                            data-id="{{ $guru->id }}"
                                            data-name="{{ $guru->name }}"
                                            data-username="{{ $guru->username }}"
                                            data-email="{{ $guru->email }}"
                                            data-nip="{{ $guru->nip ?? '' }}"
                                            data-mapel-id="{{ $guru->mapel_id ?? '' }}"
                                            data-kelas='@json($kelasArr)'
                                            data-active="{{ $guru->is_active ? '1' : '0' }}"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    <button type="button"
                                            data-id="{{ $guru->id }}"
                                            data-name="{{ $guru->name }}"
                                            onclick="bukaModalPasswordGuru(this.dataset.id, this.dataset.name)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;">
                                        <i class="fa fa-key"></i> Edit Password
                                    </button>
                                    <form action="{{ route('admin.guru.toggle-status', $guru->id) }}" method="POST" style="display:inline-block; margin-right:3px;">
                                        @csrf
                                        <button type="submit"
                                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#FFF3E0; color:#E65100; border-color:#FFE0B2;"
                                                title="Nonaktifkan Guru">
                                            <i class="fa fa-ban"></i> Nonaktifkan
                                        </button>
                                    </form>
                                    <button type="button"
                                            data-id="{{ $guru->id }}"
                                            data-name="{{ $guru->name }}"
                                            onclick="hapusGuru(this.dataset.id, this.dataset.name)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:36px 14px; color:#999;">
                                    <i class="fa fa-user" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                                    Belum ada data guru aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tampilan Guru Nonaktif (muncul jika ada guru nonaktif) --}}
        @if($daftarGuruNonaktif->count() > 0)
            <div class="admin-card" style="margin-top:20px; border-top:4px solid #E65100;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px; padding-bottom:12px; border-bottom:2px solid #FFF3E0;">
                    <div>
                        <h4 class="admin-card-title" style="margin:0; border:none; padding:0; color:#E65100;">
                            <i class="fa fa-user-times"></i> Daftar Guru Nonaktif ({{ $daftarGuruNonaktif->count() }})
                        </h4>
                        <div style="font-size:12px; color:#888; margin-top:4px;">
                            Guru nonaktif tidak dihitung ke dalam jumlah tenaga pengajar dan tidak dapat login.
                        </div>
                    </div>
                    <span style="background:#FFF3E0; color:#E65100; border:1px solid #FFE0B2; padding:4px 12px; border-radius:14px; font-size:11.5px; font-weight:700;">
                        Status: Nonaktif
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table" style="margin:0;">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Jenis &amp; Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarGuruNonaktif as $guru)
                                @php
                                    $kelasArr = is_array($guru->kelas_diajar) ? $guru->kelas_diajar : [];
                                    $isGuruMapel = !empty($guru->mapel_id) && $guru->mapel;
                                @endphp
                                <tr style="background:#FFFDF9;">
                                    <td>
                                        <div style="font-weight:700; color:#555;">{{ $guru->name }}</div>
                                        <div style="font-size:11.5px; color:#999;">NIP: {{ $guru->nip ?: '-' }}</div>
                                    </td>
                                    <td>
                                        <span style="font-family:monospace; color:#888; font-weight:600; font-size:12.5px;">
                                            {{ $guru->username }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($isGuruMapel)
                                            <span style="display:inline-block; background:#F5F5F5; color:#666; border:1px solid #E0E0E0; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                                Guru Mapel: {{ $guru->mapel->nama_mapel }}
                                            </span>
                                        @else
                                            <span style="display:inline-block; background:#F5F5F5; color:#666; border:1px solid #E0E0E0; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                                Guru Kelas
                                            </span>
                                        @endif
                                        <span style="display:inline-block; background:#FFEBEE; color:#C62828; border:1px solid #FFCDD2; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700; margin-left:4px;">
                                            Nonaktif
                                        </span>
                                    </td>
                                    <td style="text-align:center; white-space:nowrap;">
                                        <form action="{{ route('admin.guru.toggle-status', $guru->id) }}" method="POST" style="display:inline-block; margin-right:3px;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn-admin-secondary" style="padding:5px 10px; font-size:11px; border-radius:6px; background:#E8F5E9; color:#2E7D32; border-color:#C8E6C9;">
                                                <i class="fa fa-check-circle"></i> Aktifkan
                                            </button>
                                        </form>
                                        <button type="button"
                                                onclick="bukaModalEditGuru(this)"
                                                data-id="{{ $guru->id }}"
                                                data-name="{{ $guru->name }}"
                                                data-username="{{ $guru->username }}"
                                                data-email="{{ $guru->email }}"
                                                data-nip="{{ $guru->nip ?? '' }}"
                                                data-mapel-id="{{ $guru->mapel_id ?? '' }}"
                                                data-kelas='@json($kelasArr)'
                                                data-active="0"
                                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                            <i class="fa fa-pencil"></i> Edit
                                        </button>
                                        <button type="button"
                                                data-id="{{ $guru->id }}"
                                                data-name="{{ $guru->name }}"
                                                onclick="hapusGuru(this.dataset.id, this.dataset.name)"
                                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusGuru" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Guru & Atur Mapel/Kelas --}}
<div id="modalEditGuru" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:540px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Data Guru
            </h4>
            <button type="button" onclick="document.getElementById('modalEditGuru').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditGuru" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Lengkap *</label>
                <input type="text" name="name" id="editGuruName" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>

            <div style="display:flex; gap:10px; margin-bottom:12px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Username Login *</label>
                    <input type="text" name="username" id="editGuruUsername" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Email *</label>
                    <input type="email" name="email" id="editGuruEmail" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">NIP <span style="font-weight:400; color:#999;">(Hanya angka)</span></label>
                    <input type="text" name="nip" id="editGuruNip" inputmode="numeric" pattern="[0-9]*"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Status Akun</label>
                    <select name="is_active" id="editGuruActive" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Jenis Guru *</label>
                    <select id="editJenisGuru" onchange="toggleMapelSelect('edit')" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="kelas">Wali Kelas / Guru Kelas</option>
                        <option value="mapel">Guru Mata Pelajaran Khusus</option>
                    </select>
                </div>
                <div id="editMapelWrap" style="flex:1; min-width:180px; display:none;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Mata Pelajaran Khusus *</label>
                    <select name="mapel_id" id="editGuruMapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditGuru').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Password Guru --}}
<div id="modalPasswordGuru" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:440px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-key" style="margin-right:8px;"></i>Edit Password Guru
            </h4>
            <button type="button" onclick="document.getElementById('modalPasswordGuru').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formPasswordGuru" method="POST">
            @csrf
            @method('PUT')
            <p style="font-size:13px; color:#555; margin-bottom:14px;">
                Atur password baru untuk: <strong id="passwordGuruNama"></strong>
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
                <button type="button" onclick="document.getElementById('modalPasswordGuru').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-check"></i> Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleMapelSelect(prefix) {
        var jenis = document.getElementById(prefix + 'JenisGuru').value;
        var wrap = document.getElementById(prefix + 'MapelWrap');
        var select = document.getElementById(prefix + 'GuruMapel');
        if (jenis === 'mapel') {
            wrap.style.display = 'block';
            select.required = true;
        } else {
            wrap.style.display = 'none';
            select.required = false;
            select.value = '';
        }
    }

    function bukaModalEditGuru(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditGuru').action = '{{ url("/admin/guru") }}/' + id;
        document.getElementById('editGuruName').value = btn.getAttribute('data-name') || '';
        document.getElementById('editGuruUsername').value = btn.getAttribute('data-username') || '';
        document.getElementById('editGuruEmail').value = btn.getAttribute('data-email') || '';
        document.getElementById('editGuruNip').value = btn.getAttribute('data-nip') || '';
        document.getElementById('editGuruActive').value = btn.getAttribute('data-active') || '1';

        var mapelId = btn.getAttribute('data-mapel-id') || '';
        document.getElementById('editJenisGuru').value = mapelId ? 'mapel' : 'kelas';
        document.getElementById('editGuruMapel').value = mapelId;
        toggleMapelSelect('edit');

        document.getElementById('modalEditGuru').style.display = 'flex';
    }

    function bukaModalPasswordGuru(id, nama) {
        document.getElementById('formPasswordGuru').action = '{{ url("/admin/guru") }}/' + id + '/password';
        document.getElementById('passwordGuruNama').textContent = nama;
        document.getElementById('modalPasswordGuru').style.display = 'flex';
    }

    function hapusGuru(id, nama) {
        showAdminConfirm({
            title: 'Hapus Data Guru',
            message: 'Yakin ingin menghapus data guru "' + nama + '"? Tindakan ini tidak dapat dibatalkan.',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusGuru');
                form.action = '{{ url("/admin/guru") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
