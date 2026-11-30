@extends('layouts.Frontend.murid')

@section('title', 'Nilai Murid')

@section('page-heading', 'Nilai Akademik Murid')

@push('styles')
<style>
    /* ANIMASI HALAMAN */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .nilai-header {
        margin-bottom: 25px;
        animation: slideDown .6s ease both;
    }

    .nilai-header p {
        color: #6b7280;
        font-size: 14px;
    }

    /* INFORMASI MURID */
    .info-murid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .info-item {
        background: #fff;
        border-radius: 12px;
        padding: 18px 20px;
        border: 1px solid #eee;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
        animation: slideUp .6s ease both;
        transition: .3s ease;
    }

    .info-item:nth-child(1) {
        animation-delay: .1s;
    }

    .info-item:nth-child(2) {
        animation-delay: .2s;
    }

    .info-item:nth-child(3) {
        animation-delay: .3s;
    }

    .info-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(176,0,32,.10);
        border-color: #f2c4cb;
    }

    .info-item span {
        display: block;
        color: #777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-item strong {
        color: #263247;
        font-size: 15px;
    }

    /* KARTU NILAI */
    .nilai-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
        border: 1px solid #eee;
        animation: slideUp .7s ease .35s both;
    }

    .nilai-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        animation: fadeIn .8s ease .5s both;
    }

    .nilai-card-header h4 {
        font-weight: 700;
        color: #263247;
        margin: 0 0 6px;
    }

    .nilai-card-header p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .badge-total {
        background: #fff0f1;
        color: #b00020;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .3s ease;
    }

    .badge-total:hover {
        background: #b00020;
        color: #fff;
        transform: scale(1.05);
    }

    /* TABEL */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .nilai-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .nilai-table thead {
        animation: slideDown .6s ease .5s both;
    }

    .nilai-table thead th {
        background: #b00020;
        color: #fff;
        padding: 15px 14px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        white-space: nowrap;
    }

    .nilai-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .nilai-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    .nilai-table tbody tr {
        animation: slideUp .5s ease both;
        transition: .25s ease;
    }

    .nilai-table tbody tr:nth-child(1) { animation-delay: .55s; }
    .nilai-table tbody tr:nth-child(2) { animation-delay: .62s; }
    .nilai-table tbody tr:nth-child(3) { animation-delay: .69s; }
    .nilai-table tbody tr:nth-child(4) { animation-delay: .76s; }
    .nilai-table tbody tr:nth-child(5) { animation-delay: .83s; }
    .nilai-table tbody tr:nth-child(6) { animation-delay: .90s; }
    .nilai-table tbody tr:nth-child(7) { animation-delay: .97s; }
    .nilai-table tbody tr:nth-child(8) { animation-delay: 1.04s; }

    .nilai-table tbody td {
        padding: 15px 14px;
        vertical-align: middle;
        color: #4b5563;
        font-size: 14px;
        border-bottom: 1px solid #eee;
    }

    .nilai-table tbody tr:hover {
        background: #fff3f4;
        transform: scale(1.005);
    }

    .mapel-name {
        color: #263247 !important;
        font-weight: 700;
    }

    .nilai-angka {
        font-weight: 800;
        color: #b00020;
        font-size: 15px;
        display: inline-block;
        transition: .3s ease;
    }

    .nilai-table tbody tr:hover .nilai-angka {
        transform: scale(1.12);
    }

    /* GRADE */
    .grade-badge {
        display: inline-block;
        min-width: 35px;
        text-align: center;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 800;
        transition: .3s ease;
    }

    .grade-badge:hover {
        transform: scale(1.15);
    }

    .grade-a {
        background: #dcfce7;
        color: #15803d;
    }

    .grade-b {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .grade-c {
        background: #fef3c7;
        color: #b45309;
    }

    .grade-d {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* FOOTER */
    .nilai-card-footer {
        padding-top: 18px;
        color: #888;
        font-size: 12px;
        animation: fadeIn .8s ease 1s both;
    }

    .nilai-card-footer i {
        color: #b00020;
        margin-right: 5px;
    }

    /* TOMBOL KEMBALI */
    .btn-kembali {
        display: inline-block;
        margin-top: 22px;
        padding: 11px 18px;
        background: #b00020;
        color: #fff;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        transition: all .3s ease;
        animation: slideUp .6s ease 1.1s both;
    }

    .btn-kembali:hover {
        background: #850018;
        color: #fff;
        text-decoration: none;
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(176,0,32,.25);
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
        .info-murid {
            grid-template-columns: 1fr;
        }

        .nilai-card {
            padding: 18px 14px;
        }

        .nilai-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .nilai-table {
            min-width: 650px;
        }
    }

    /* MENGHORMATI PENGATURAN REDUCED MOTION */
    @media (prefers-reduced-motion: reduce) {
        .info-item,
        .nilai-card,
        .nilai-card-header,
        .nilai-table thead,
        .nilai-table tbody tr,
        .nilai-card-footer,
        .btn-kembali,
        .nilai-header {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

    @php
        $dataNilai = $dataNilai ?? [];
    @endphp

    {{-- INFORMASI MURID --}}
    <div class="info-murid">

        <div class="info-item">
            <span>Nama Murid</span>
            <strong>{{ auth()->user()->nama ?? 'Nama Murid' }}</strong>
        </div>

        <div class="info-item">
            <span>Kelas</span>
            <strong>{{ auth()->user()->kelas ?? 'Kelas 6' }}</strong>
        </div>

        <div class="info-item">
            <span>Tahun Ajaran</span>
            <strong>2026/2027</strong>
        </div>

    </div>

    {{-- TABEL NILAI --}}
    <div class="nilai-card">

        <div class="nilai-card-header">

            <div>
                <h4>Data Nilai Mata Pelajaran</h4>
                <p>Daftar nilai akademik berdasarkan mata pelajaran.</p>
            </div>

            <span class="badge-total">
                {{ count($dataNilai) }} Mata Pelajaran
            </span>

        </div>

        <div class="table-responsive">

            <table class="nilai-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru / Pengajar</th>
                        <th>Nilai Angka</th>
                        <th>Grade</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($dataNilai as $index => $nilai)
                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td class="mapel-name">
                                {{ $nilai['mapel'] }}
                            </td>

                            <td>
                                {{ $nilai['guru'] }}
                            </td>

                            <td>
                                <span class="nilai-angka">
                                    {{ $nilai['nilai'] }}
                                </span>
                            </td>

                            <td>
                                <span class="grade-badge grade-{{ strtolower($nilai['grade']) }}">
                                    {{ $nilai['grade'] }}
                                </span>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="nilai-card-footer">
            <i class="fa fa-info-circle"></i>
            Data nilai di atas merupakan data dummy.
        </div>

    </div>


@endsection