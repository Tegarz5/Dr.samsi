@extends('layouts.Admin.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')

@section('content')
@php
    $kategoriBadge = [
        'Wajib'           => ['bg' => '#FFF5F5', 'txt' => '#CC0000'],
        'Muatan Lokal'    => ['bg' => '#E3F2FD', 'txt' => '#1565c0'],
        'Projek P5'       => ['bg' => '#FFF8E1', 'txt' => '#8B0000'],
        'Ekstrakurikuler' => ['bg' => '#E8F5E9', 'txt' => '#2e7d32'],
    ];

    $opsiTingkat = [
        'Semua Kelas',
        'Kelas I - III',
        'Kelas IV - VI',
        'Kelas I',
        'Kelas II',
        'Kelas III',
        'Kelas IV',
        'Kelas V',
        'Kelas VI',
    ];
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-book" style="color:#CC0000; margin-right:8px;"></i>Kelola Mata Pelajaran</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Mata Pelajaran
        </div>
    </div>
    <button type="button" class="btn-admin-primary" onclick="bukaModalTambahMapel()">
        <i class="fa fa-plus-circle"></i> Tambah Mata Pelajaran
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Total Mata Pelajaran</div>
                    <div class="stat-card-value">{{ $totalMapel }}</div>
                    <div class="stat-card-desc">Terdaftar di database</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#FFF5F5; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-book" style="font-size:20px; color:#CC0000;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Mapel Aktif</div>
                    <div class="stat-card-value" style="color:#2e7d32;">{{ $totalAktif }}</div>
                    <div class="stat-card-desc">Berjalan semester ini</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#E8F5E9; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-check-circle" style="font-size:20px; color:#2e7d32;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#1565c0;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Mapel Wajib</div>
                    <div class="stat-card-value" style="color:#1565c0;">{{ $totalWajib }}</div>
                    <div class="stat-card-desc">Kurikulum nasional</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#E3F2FD; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-bookmark" style="font-size:20px; color:#1565c0;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card yellow">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">Total Jam / Minggu</div>
                    <div class="stat-card-value">{{ $totalJam }}</div>
                    <div class="stat-card-desc">Jam pelajaran aktif</div>
                </div>
                <div style="width:44px; height:44px; border-radius:10px; background:#FFF8E1; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-clock-o" style="font-size:20px; color:#8B0000;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Search --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.mapel') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Kategori</label>
            <select name="kategori" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kategori</option>
                <option value="Wajib" {{ request('kategori') === 'Wajib' ? 'selected' : '' }}>Wajib</option>
                <option value="Muatan Lokal" {{ request('kategori') === 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                <option value="Projek P5" {{ request('kategori') === 'Projek P5' ? 'selected' : '' }}>Projek P5</option>
                <option value="Ekstrakurikuler" {{ request('kategori') === 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
            </select>
        </div>
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Tingkat Kelas</label>
            <select name="tingkat_kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Tingkat</option>
                @foreach($opsiTingkat as $tingkat)
                    <option value="{{ $tingkat }}" {{ request('tingkat_kelas') === $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:120px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Status</label>
            <select name="status" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div style="flex:2; min-width:200px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari Mata Pelajaran</label>
            <div style="position:relative;">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="Cari kode atau nama mata pelajaran..."
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-left:36px;">
                <i class="fa fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px;"></i>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Filter
            </button>
            @if(request()->filled('kategori') || request()->filled('tingkat_kelas') || request()->filled('status') || request()->filled('cari'))
                <a href="{{ route('admin.mapel') }}" class="btn-admin-secondary" style="height:38px;">
                    <i class="fa fa-refresh"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Daftar Mata Pelajaran --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap; gap:10px;">
        <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
            <i class="fa fa-list"></i> Daftar Mata Pelajaran
        </h4>
        <span style="font-size:12px; color:#888; font-weight:500;">
            Menampilkan {{ $daftarMapel->count() }} dari {{ $daftarMapel->total() }} mata pelajaran
        </span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th style="width:45px;">#</th>
                    <th>Kode</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Kategori</th>
                    <th>Tingkat Kelas</th>
                    <th style="text-align:center;">KKM</th>
                    <th style="text-align:center;">JP/Minggu</th>
                    <th>Guru Pengampu</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarMapel as $index => $mapel)
                    @php
                        $kat = $kategoriBadge[$mapel->kategori] ?? ['bg' => '#F5F5F5', 'txt' => '#555'];
                    @endphp
                    <tr>
                        <td style="color:#aaa; font-size:12px;">{{ $daftarMapel->firstItem() + $index }}</td>
                        <td>
                            <span style="font-family:monospace; font-weight:800; background:#FFF5F5; color:#CC0000; border:1px solid #FFE5E5; padding:3px 8px; border-radius:6px; font-size:12px;">
                                {{ $mapel->kode_mapel }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight:700; color:#1a1a1a;">{{ $mapel->nama_mapel }}</div>
                            @if($mapel->deskripsi)
                                <div style="font-size:11px; color:#888; max-width:260px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $mapel->deskripsi }}">
                                    {{ $mapel->deskripsi }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span style="background:{{ $kat['bg'] }}; color:{{ $kat['txt'] }}; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700; white-space:nowrap;">
                                {{ $mapel->kategori }}
                            </span>
                        </td>
                        <td style="font-size:12.5px; color:#555;">{{ $mapel->tingkat_kelas }}</td>
                        <td style="text-align:center; font-weight:800; color:#CC0000;">{{ $mapel->kkm }}</td>
                        <td style="text-align:center; font-weight:700; color:#555;">{{ $mapel->jam_per_minggu }} JP</td>
                        <td style="font-size:12.5px; color:#555;">
                            @if($mapel->guruPengampu)
                                <i class="fa fa-user-circle" style="color:#CC0000; margin-right:4px;"></i>{{ $mapel->guruPengampu->nama }}
                            @else
                                <span style="color:#bbb;">Belum ditentukan</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if($mapel->is_active)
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
                            {{-- Edit Mapel --}}
                            <button type="button"
                                    onclick="bukaModalEditMapel(this)"
                                    data-id="{{ $mapel->id }}"
                                    data-kode="{{ $mapel->kode_mapel }}"
                                    data-nama="{{ $mapel->nama_mapel }}"
                                    data-kategori="{{ $mapel->kategori }}"
                                    data-tingkat="{{ $mapel->tingkat_kelas }}"
                                    data-kkm="{{ $mapel->kkm }}"
                                    data-jam="{{ $mapel->jam_per_minggu }}"
                                    data-guru-id="{{ $mapel->guru_pengampu_id ?? '' }}"
                                    data-deskripsi="{{ $mapel->deskripsi ?? '' }}"
                                    data-is-active="{{ $mapel->is_active ? '1' : '0' }}"
                                    class="btn-admin-secondary"
                                    style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;"
                                    title="Edit Mata Pelajaran">
                                <i class="fa fa-pencil"></i>
                            </button>

                            {{-- Toggle Status --}}
                            <button type="button"
                                    onclick="toggleStatusMapel({{ $mapel->id }}, '{{ e($mapel->nama_mapel) }}', {{ $mapel->is_active ? 'true' : 'false' }})"
                                    class="btn-admin-secondary"
                                    style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:{{ $mapel->is_active ? '#fff8e1' : '#e8f5e9' }}; color:{{ $mapel->is_active ? '#f57f17' : '#2e7d32' }}; border-color:{{ $mapel->is_active ? '#ffe082' : '#c8e6c9' }};"
                                    title="{{ $mapel->is_active ? 'Nonaktifkan Mapel' : 'Aktifkan Mapel' }}">
                                <i class="fa {{ $mapel->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                            </button>

                            {{-- Hapus Mapel --}}
                            <button type="button"
                                    onclick="hapusMapel({{ $mapel->id }}, '{{ e($mapel->nama_mapel) }}')"
                                    class="btn-admin-secondary"
                                    style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;"
                                    title="Hapus Mata Pelajaran">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:36px 14px !important; color:#999;">
                            <i class="fa fa-book" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                            Tidak ada mata pelajaran yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($daftarMapel, 'links'))
        <div style="margin-top:20px;">
            {{ $daftarMapel->appends(request()->query())->links() }}
        </div>
    @endif
</div>

{{-- Hidden Forms for Toggle Status & Delete --}}
<form id="formToggleStatusMapel" method="POST" style="display:none;">
    @csrf
</form>

<form id="formHapusMapel" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Mata Pelajaran Baru --}}
<div id="modalTambahMapel" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-plus-circle" style="margin-right:8px;"></i>Tambah Mata Pelajaran Baru
            </h4>
            <button type="button" onclick="tutupModalMapel('modalTambahMapel')"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer; line-height:1;">&times;</button>
        </div>

        <form action="{{ route('admin.mapel.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_form_mode" value="create">

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" value="{{ old('_form_mode') === 'create' ? old('kode_mapel') : '' }}"
                           required maxlength="20" class="form-control" placeholder="Contoh: BING"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
                </div>
                <div style="flex:2; min-width:240px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" value="{{ old('_form_mode') === 'create' ? old('nama_mapel') : '' }}"
                           required maxlength="100" class="form-control" placeholder="Contoh: Bahasa Inggris"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kategori *</label>
                    <select name="kategori" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="Wajib" {{ old('_form_mode') === 'create' && old('kategori') === 'Wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="Muatan Lokal" {{ old('_form_mode') === 'create' && old('kategori') === 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                        <option value="Projek P5" {{ old('_form_mode') === 'create' && old('kategori') === 'Projek P5' ? 'selected' : '' }}>Projek P5</option>
                        <option value="Ekstrakurikuler" {{ old('_form_mode') === 'create' && old('kategori') === 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tingkat Kelas *</label>
                    <select name="tingkat_kelas" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        @foreach($opsiTingkat as $tingkat)
                            <option value="{{ $tingkat }}" {{ old('_form_mode') === 'create' && old('tingkat_kelas') === $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">KKM (0–100) *</label>
                    <input type="number" name="kkm" min="0" max="100" required
                           value="{{ old('_form_mode') === 'create' ? old('kkm', 75) : 75 }}"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jam / Minggu *</label>
                    <input type="number" name="jam_per_minggu" min="1" max="20" required
                           value="{{ old('_form_mode') === 'create' ? old('jam_per_minggu', 2) : 2 }}"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status</label>
                    <select name="is_active" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="1" selected>Aktif</option>
                        <option value="0" {{ old('_form_mode') === 'create' && old('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                <select name="guru_pengampu_id" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($daftarGuru as $guru)
                        <option value="{{ $guru->id_user }}" {{ old('_form_mode') === 'create' && (string) old('guru_pengampu_id') === (string) $guru->id_user ? 'selected' : '' }}>
                            {{ $guru->nama }} {{ $guru->kelas_jabatan ? '(' . $guru->kelas_jabatan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:22px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi Singkat <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                <textarea name="deskripsi" rows="2" class="form-control" placeholder="Keterangan ringkas mengenai mata pelajaran..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('_form_mode') === 'create' ? old('deskripsi') : '' }}</textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="tutupModalMapel('modalTambahMapel')" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Mata Pelajaran
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Mata Pelajaran --}}
<div id="modalEditMapel" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Mata Pelajaran
            </h4>
            <button type="button" onclick="tutupModalMapel('modalEditMapel')"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer; line-height:1;">&times;</button>
        </div>

        <form id="formEditMapelAction" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_mode" value="edit">

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" id="editKodeMapel" required maxlength="20"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
                </div>
                <div style="flex:2; min-width:240px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" id="editNamaMapel" required maxlength="100"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kategori *</label>
                    <select name="kategori" id="editKategoriMapel" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="Wajib">Wajib</option>
                        <option value="Muatan Lokal">Muatan Lokal</option>
                        <option value="Projek P5">Projek P5</option>
                        <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tingkat Kelas *</label>
                    <select name="tingkat_kelas" id="editTingkatMapel" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        @foreach($opsiTingkat as $tingkat)
                            <option value="{{ $tingkat }}">{{ $tingkat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">KKM (0–100) *</label>
                    <input type="number" name="kkm" id="editKkmMapel" min="0" max="100" required
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jam / Minggu *</label>
                    <input type="number" name="jam_per_minggu" id="editJamMapel" min="1" max="20" required
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status</label>
                    <select name="is_active" id="editStatusMapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                <select name="guru_pengampu_id" id="editGuruMapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($daftarGuru as $guru)
                        <option value="{{ $guru->id_user }}">
                            {{ $guru->nama }} {{ $guru->kelas_jabatan ? '(' . $guru->kelas_jabatan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:22px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi Singkat <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                <textarea name="deskripsi" id="editDeskripsiMapel" rows="2" class="form-control"
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="tutupModalMapel('modalEditMapel')" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalTambahMapel() {
    document.getElementById('modalTambahMapel').style.display = 'flex';
}

function tutupModalMapel(id) {
    document.getElementById(id).style.display = 'none';
}

function bukaModalEditMapel(btn) {
    var id = btn.getAttribute('data-id');
    document.getElementById('formEditMapelAction').action = '{{ url("admin/mata-pelajaran") }}/' + id;
    document.getElementById('editKodeMapel').value = btn.getAttribute('data-kode') || '';
    document.getElementById('editNamaMapel').value = btn.getAttribute('data-nama') || '';
    document.getElementById('editKategoriMapel').value = btn.getAttribute('data-kategori') || 'Wajib';
    document.getElementById('editTingkatMapel').value = btn.getAttribute('data-tingkat') || 'Semua Kelas';
    document.getElementById('editKkmMapel').value = btn.getAttribute('data-kkm') || 75;
    document.getElementById('editJamMapel').value = btn.getAttribute('data-jam') || 2;
    document.getElementById('editGuruMapel').value = btn.getAttribute('data-guru-id') || '';
    document.getElementById('editDeskripsiMapel').value = btn.getAttribute('data-deskripsi') || '';
    document.getElementById('editStatusMapel').value = btn.getAttribute('data-is-active') || '1';
    document.getElementById('modalEditMapel').style.display = 'flex';
}

function toggleStatusMapel(id, nama, sedangAktif) {
    var aksi = sedangAktif ? 'menonaktifkan' : 'mengaktifkan';
    adminConfirm({
        title: (sedangAktif ? 'Nonaktifkan' : 'Aktifkan') + ' Mata Pelajaran',
        message: 'Yakin ingin ' + aksi + ' mata pelajaran "' + nama + '"?',
        confirmText: 'Ya, Lanjutkan',
        type: sedangAktif ? 'danger' : 'gold',
        onConfirm: function() {
            var form = document.getElementById('formToggleStatusMapel');
            form.action = '{{ url("admin/mata-pelajaran") }}/' + id + '/toggle-status';
            form.submit();
        }
    });
}

function hapusMapel(id, nama) {
    adminConfirm({
        title: 'Hapus Mata Pelajaran',
        message: 'Yakin ingin menghapus mata pelajaran "' + nama + '"? Tindakan ini tidak dapat dibatalkan.',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusMapel');
            form.action = '{{ url("admin/mata-pelajaran") }}/' + id;
            form.submit();
        }
    });
}

@if($errors->any() && old('_form_mode') === 'create')
    document.addEventListener('DOMContentLoaded', function() {
        bukaModalTambahMapel();
    });
@endif
</script>
@endsection
