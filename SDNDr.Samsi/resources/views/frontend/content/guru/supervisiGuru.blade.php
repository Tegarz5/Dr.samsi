@extends('layouts.Frontend.guru')

@section('title', 'Supervisi Kepala Sekolah')

@section('page-heading', 'Supervisi Kepala Sekolah')

@push('styles')
<style>
    .dashboard-content {
        background: #edf0f4;
        padding: 24px;
        border-radius: 18px;
    }

    .supervisi-header {
        background: linear-gradient(120deg, #b80000, #e32626);
        padding: 30px 35px;
        border-radius: 17px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(184, 0, 0, .14);
    }

    .supervisi-header h1 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 8px;
        color: #fff;
    }

    .supervisi-header p {
        font-size: 14px;
        color: rgba(255, 255, 255, .92);
        margin: 0;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e1e5eb;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #FFF0F0;
        color: #C60000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-info span {
        display: block;
        font-size: 12px;
        color: #788397;
        margin-bottom: 4px;
    }

    .stat-info strong {
        font-size: 22px;
        font-weight: 800;
        color: #263247;
    }

    .table-card {
        background: #fff;
        border: 1px solid #e1e5eb;
        border-radius: 15px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
    }

    .table-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: #263247;
        margin: 0 0 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .table-card h3 i {
        color: #C60000;
    }

    .table-responsive-wrap {
        overflow-x: auto;
    }

    .supervisi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .supervisi-table th {
        background: #fff5f5;
        color: #9e0000;
        font-weight: 700;
        text-align: left;
        padding: 12px 14px;
        border-bottom: 2px solid #f2d7d7;
        white-space: nowrap;
    }

    .supervisi-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #eef1f5;
        color: #2c3e50;
        vertical-align: top;
    }

    .skor-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
    }

    .skor-baik {
        background: #E8F5E9;
        color: #2E7D32;
    }

    .skor-cukup {
        background: #FFF8E1;
        color: #EF6C00;
    }

    .skor-kurang {
        background: #FFEBEE;
        color: #C62828;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #788397;
    }

    .empty-state i {
        font-size: 36px;
        color: #d0d7e2;
        margin-bottom: 10px;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="dashboard-content">
<div class="supervisi-header">
    <h1>Hasil Supervisi Kepala Sekolah</h1>
    <p>
        Pantau catatan pembinaan, aspek penilaian, dan skor hasil supervisi dari Kepala Sekolah SDN Dr. Samsi.
    </p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa fa-clipboard"></i>
        </div>
        <div class="stat-info">
            <span>Total Supervisi</span>
            <strong>{{ $totalSupervisi }}</strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa fa-star"></i>
        </div>
        <div class="stat-info">
            <span>Rata-rata Skor</span>
            <strong>{{ $rataSkor }}</strong>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa fa-line-chart"></i>
        </div>
        <div class="stat-info">
            <span>Skor Terakhir</span>
            <strong>{{ $skorTerakhir !== null ? $skorTerakhir : '-' }}</strong>
        </div>
    </div>
</div>

<div class="table-card">
    <h3><i class="fa fa-list-alt"></i> Riwayat Supervisi dari Kepala Sekolah</h3>

    <div class="table-responsive-wrap">
        <table class="supervisi-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kepala Sekolah</th>
                    <th>Aspek Penilaian</th>
                    <th>Skor</th>
                    <th>Catatan Supervisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarSupervisi as $index => $sup)
                    @php
                        $skor = (int) $sup->skor;
                        $badgeClass = $skor >= 85 ? 'skor-baik' : ($skor >= 70 ? 'skor-cukup' : 'skor-kurang');
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="white-space:nowrap;">{{ \Carbon\Carbon::parse($sup->tanggal)->format('d M Y') }}</td>
                        <td>{{ $sup->nama_kepsek ?: 'Kepala Sekolah' }}</td>
                        <td><strong>{{ $sup->aspek }}</strong></td>
                        <td><span class="skor-badge {{ $badgeClass }}">{{ $skor }}/100</span></td>
                        <td>{{ $sup->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa fa-folder-open-o"></i>
                                Belum ada catatan supervisi dari Kepala Sekolah.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection
