@extends('layouts.Frontend.guru')

@section('title', 'Absensi Siswa')

@section('page-heading', 'Absensi Siswa')

@push('styles')
<style>
    .table-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e1e5eb;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
        padding: 25px;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .table-header h3 {
        margin: 0;
        font-size: 16px;
        color: #b30000;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-group {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 13px;
        color: #444;
        background: #fff;
    }

    .table-responsive-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background: #FFF5F5;
        color: #b30000;
        font-size: 11px;
        padding: 14px 15px;
        text-align: left;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .custom-table td {
        padding: 14px 15px;
        font-size: 13px;
        color: #444;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }

    .custom-table tr:hover {
        background: #fafafa;
    }

    .radio-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .radio-label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .radio-label input {
        accent-color: #b30000;
        cursor: pointer;
    }

    .btn-simpan {
        background: #d32f2f;
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        transition: 0.2s;
    }

    .btn-simpan:hover {
        background: #b30000;
    }
</style>
@endpush

@section('content')
@php $daftarSiswa = $daftarSiswa ?? []; @endphp

@if (session('success'))
    <div style="background:#e8f5e9; color:#2e7d32; padding:12px 18px; border-radius:10px; margin-bottom:18px; border-left:4px solid #2e7d32; font-weight:600; font-size:13px;">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="table-card">
    <div class="table-header">
        <h3><i class="fa fa-check-square-o"></i> Presensi Kehadiran — {{ $kelasDipilih }}</h3>
        <form method="GET" action="{{ route('guru.absensi') }}" class="filter-group">
            <select name="kelas" class="filter-select" onchange="this.form.submit()">
                <option value="Kelas 5A" {{ $kelasDipilih === 'Kelas 5A' ? 'selected' : '' }}>Kelas 5A</option>
                <option value="Kelas 5B" {{ $kelasDipilih === 'Kelas 5B' ? 'selected' : '' }}>Kelas 5B</option>
                <option value="Semua" {{ $kelasDipilih === 'Semua' ? 'selected' : '' }}>Semua Kelas</option>
            </select>
            <input type="date" name="tanggal" value="{{ $tanggalDipilih ?? date('Y-m-d') }}" class="filter-select" onchange="this.form.submit()">
        </form>
    </div>

    <form action="{{ route('guru.absensi.simpan') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggalDipilih ?? date('Y-m-d') }}">

        <div class="table-responsive-wrap">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA SISWA</th>
                        <th>KELAS</th>
                        <th>STATUS KEHADIRAN</th>
                        <th>KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarSiswa as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight:bold; color:#333;">{{ $siswa['nama'] }}</td>
                        <td>{{ $siswa['kelas'] }}</td>
                        <td>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Hadir" {{ $siswa['status'] === 'Hadir' ? 'checked' : '' }}> Hadir</label>
                                <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Sakit" {{ $siswa['status'] === 'Sakit' ? 'checked' : '' }}> Sakit</label>
                                <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Izin" {{ $siswa['status'] === 'Izin' ? 'checked' : '' }}> Izin</label>
                                <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Alpa" {{ $siswa['status'] === 'Alpa' ? 'checked' : '' }}> Alpa</label>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="keterangan[{{ $siswa['id_user'] }}]" value="{{ $siswa['keterangan'] }}" placeholder="Catatan (opsional)" style="padding:6px 10px; border:1px solid #ddd; border-radius:6px; font-size:12px; width:100%;">
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#888; padding:20px;">Belum ada siswa di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="text-align: right; margin-top: 15px;">
            <button type="submit" class="btn-simpan">
                <i class="fa fa-save"></i> Simpan Absensi ke Database
            </button>
        </div>
    </form>
</div>
@endsection
