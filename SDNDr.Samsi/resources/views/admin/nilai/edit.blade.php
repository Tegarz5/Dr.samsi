@extends('layouts.Admin.app')

@section('title', 'Edit Nilai Siswa')
@section('page-title', 'Edit & Verifikasi Nilai')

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
                <i class="fa fa-user"></i> Informasi Siswa &amp; Mata Pelajaran
            </h4>

            <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-6 col-sm-12">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Siswa</label>
                        <input type="text" class="form-control" value="{{ $nilai->siswa->nama ?? 'Siswa' }}" readonly
                               style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px; font-weight:700;">
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">NISN</label>
                        <input type="text" class="form-control" value="{{ $nilai->siswa->nisn ?? '-' }}" readonly
                               style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    </div>
                </div>

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-4 col-sm-6">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas</label>
                        <input type="text" class="form-control" value="{{ $nilai->kelas ?? '-' }}" readonly
                               style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran</label>
                        <input type="text" class="form-control" value="{{ $nilai->mata_pelajaran ?? '-' }}" readonly
                               style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu</label>
                        <input type="text" class="form-control" value="{{ $nilai->guru->name ?? 'Guru' }}" readonly
                               style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    </div>
                </div>

                <hr style="border-top:1px solid #FFE5E5; margin:24px 0;">

                <h4 class="admin-card-title">
                    <i class="fa fa-calculator"></i> Komponen Nilai
                </h4>

                <div class="row" style="margin-bottom:18px;">
                    <div class="col-md-4 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">
                            Nilai Tugas / Harian (Bobot 30%) *
                        </label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_tugas"
                               class="form-control @error('nilai_tugas') is-invalid @enderror"
                               value="{{ old('nilai_tugas', $nilai->nilai_tugas ?? 0) }}" required
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#1a1a1a;">
                        @error('nilai_tugas')
                            <span style="color:#c62828; font-size:11px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">
                            Nilai UTS (Bobot 30%) *
                        </label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uts"
                               class="form-control @error('nilai_uts') is-invalid @enderror"
                               value="{{ old('nilai_uts', $nilai->nilai_uts ?? 0) }}" required
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#CC0000;">
                        @error('nilai_uts')
                            <span style="color:#c62828; font-size:11px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-12" style="margin-bottom:12px;">
                        <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">
                            Nilai UAS (Bobot 40%)
                        </label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uas"
                               class="form-control @error('nilai_uas') is-invalid @enderror"
                               value="{{ old('nilai_uas', $nilai->nilai_uas ?? 0) }}"
                               style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#2e7d32;">
                        @error('nilai_uas')
                            <span style="color:#c62828; font-size:11px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Tambahan</label>
                    <textarea name="catatan" rows="3" class="form-control" placeholder="Tuliskan catatan atau rekomendasi jika ada..."
                              style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('catatan', $nilai->catatan ?? '') }}</textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
                    <a href="{{ route('admin.nilai') }}" class="btn-admin-secondary">Batal</a>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fa fa-check-circle"></i> Simpan &amp; Verifikasi Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
