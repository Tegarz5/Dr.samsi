@extends('layouts.Admin.app')

@section('title', 'Edit Nilai Siswa')
@section('page-title', 'Edit Nilai Siswa')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-pencil-square-o" style="color:#CC0000; margin-right:8px;"></i>Edit Nilai Siswa</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; <a href="{{ route('admin.nilai') }}">Pengelolaan Nilai</a>
            &rsaquo; Edit Nilai
        </div>
    </div>
    <a href="{{ route('admin.nilai') }}" class="btn-admin-secondary">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8 col-md-10 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title">
                <i class="fa fa-user"></i> Data Nilai Siswa
            </h4>

            <form action="{{ route('admin.nilai.update', $nilai->id_nilai) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-6 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Siswa *</label>
                        <select name="id_siswa" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                            @foreach($daftarSiswa as $s)
                                <option value="{{ $s->id_user }}" {{ old('id_siswa', $nilai->id_siswa) == $s->id_user ? 'selected' : '' }}>
                                    {{ $s->nama }} ({{ $s->kelas_jabatan ?: 'Tanpa Kelas' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu *</label>
                        <select name="id_guru" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                            @foreach($daftarGuru as $g)
                                <option value="{{ $g->id_user }}" {{ old('id_guru', $nilai->id_guru) == $g->id_user ? 'selected' : '' }}>
                                    {{ $g->nama }}{{ $g->kelas_jabatan ? ' (' . $g->kelas_jabatan . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-4 col-sm-6" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                        <select name="mata_pelajaran" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                            @foreach($daftarMapel as $m)
                                <option value="{{ $m }}" {{ old('mata_pelajaran', $nilai->mata_pelajaran) === $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-sm-6" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                        <select name="semester" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                            <option value="Ganjil" {{ old('semester', $nilai->semester) === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester', $nilai->semester) === 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-4 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran *</label>
                        <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $nilai->tahun_ajaran) }}" required maxlength="20"
                               class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    </div>
                </div>

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-4 col-sm-12">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai (0 - 100) *</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai"
                               class="form-control @error('nilai') is-invalid @enderror"
                               value="{{ old('nilai', $nilai->nilai) }}" required
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:15px; font-weight:700; color:#CC0000;">
                        @error('nilai')
                            <span style="color:#c62828; font-size:11px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Tambahan</label>
                    <textarea name="catatan" rows="3" maxlength="255" class="form-control" placeholder="Tuliskan catatan atau rekomendasi jika ada..."
                              style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('catatan', $nilai->catatan ?? '') }}</textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
                    <a href="{{ route('admin.nilai') }}" class="btn-admin-secondary">Batal</a>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fa fa-check-circle"></i> Perbarui Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
