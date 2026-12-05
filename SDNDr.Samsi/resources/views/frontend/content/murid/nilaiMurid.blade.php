@extends('layouts.Frontend.murid')

@section('title', 'Rekap Nilai - ' . (auth()->user()->nama ?? 'Murid'))

@section('page-heading', 'Nilai Akademik Murid')

@php
    $murid = auth()->user();
    $tahunDipilih = request('tahun_ajaran', $tahunDipilih ?? '2026/2027');
    $semesterDipilih = request('semester', $semesterDipilih ?? 'Ganjil');

    $daftarTahunAjaran = $daftarTahunAjaran ?? [
        '2026/2027',
        '2025/2026',
        '2024/2025',
    ];

    $dataNilai = collect($dataNilai ?? []);

    // Filter otomatis jika data dari controller membawa kolom tahun_ajaran / semester
    $dataNilaiTampil = $dataNilai->filter(function ($item) use ($tahunDipilih, $semesterDipilih) {
        $cocokTahun = !isset($item['tahun_ajaran']) || $item['tahun_ajaran'] === $tahunDipilih;
        $cocokSemester = !isset($item['semester']) || strtolower($item['semester']) === strtolower($semesterDipilih);
        return $cocokTahun && $cocokSemester;
    })->values();
@endphp

@push('styles')
<style>
    /* ANIMASI HALAMAN */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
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

    /* FILTER SEMESTER, TAHUN AJARAN & TOMBOL CETAK */
    .nilai-filter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        background: #fff;
        border-radius: 12px;
        padding: 16px 20px;
        border: 1px solid #eee;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
        margin-bottom: 22px;
        animation: slideDown .6s ease both;
    }

    .filter-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .filter-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-item label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin: 0;
        white-space: nowrap;
    }

    .filter-item select {
        padding: 9px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 13px;
        color: #263247;
        background: #fff;
        outline: none;
        transition: .25s ease;
    }

    .filter-item select:focus {
        border-color: #b00020;
        box-shadow: 0 0 0 3px rgba(176, 0, 32, 0.12);
    }

    .btn-filter-nilai,
    .btn-cetak-nilai {
        padding: 9px 16px;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .25s ease;
        white-space: nowrap;
    }

    .btn-filter-nilai {
        background: #b00020;
    }

    .btn-filter-nilai:hover {
        background: #850018;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(176, 0, 32, 0.22);
    }

    .btn-cetak-nilai {
        background: #263247;
    }

    .btn-cetak-nilai:hover {
        background: #111827;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(38, 50, 71, 0.22);
    }

    /* INFORMASI MURID (TAMPILAN LAYAR) */
    .info-murid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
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

    .info-item:nth-child(1) { animation-delay: .1s; }
    .info-item:nth-child(2) { animation-delay: .18s; }
    .info-item:nth-child(3) { animation-delay: .26s; }
    .info-item:nth-child(4) { animation-delay: .34s; }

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

    .grade-a { background: #dcfce7; color: #15803d; }
    .grade-b { background: #dbeafe; color: #1d4ed8; }
    .grade-c { background: #fef3c7; color: #b45309; }
    .grade-d { background: #fee2e2; color: #b91c1c; }

    .data-kosong {
        text-align: center;
        padding: 28px 14px !important;
        color: #888 !important;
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

    /* HEADER KHUSUS PRINT (TERSEMBUNYI DI LAYAR) */
    .print-only {
        display: none;
    }

    .print-header-simple {
        margin-bottom: 18px;
    }

    .print-header-simple h3 {
        margin: 0 0 12px;
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        text-transform: uppercase;
        border-bottom: 2px solid #000;
        padding-bottom: 8px;
    }

    .print-identitas {
        border-collapse: collapse;
        font-size: 12px;
        color: #1f2937;
    }

    .print-identitas td {
        padding: 2px 8px 2px 0;
        vertical-align: top;
    }

    .print-identitas .label-col {
        font-weight: 600;
        color: #4b5563;
        min-width: 95px;
    }

    .print-identitas .val-col {
        font-weight: 700;
        color: #111827;
    }

    /* RESPONSIVE */
    @media(max-width: 992px) {
        .info-murid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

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

        .filter-group,
        .filter-item,
        .filter-item select,
        .btn-filter-nilai,
        .btn-cetak-nilai {
            width: 100%;
        }
    }

    /* MODE CETAK (PEGANGAN SISWA - HITAM PUTIH) */
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        * {
            animation: none !important;
            transition: none !important;
            color: #000 !important;
        }

        html,
        body {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body * {
            visibility: hidden !important;
        }

        .print-area,
        .print-area * {
            visibility: visible !important;
        }

        .print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            background: #fff !important;
            opacity: 1 !important;
            transform: none !important;
        }

        .no-print {
            display: none !important;
        }

        .print-only {
            display: block !important;
        }

        .print-header-simple h3 {
            color: #000 !important;
            border-bottom: 2px solid #000 !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .nilai-table {
            width: 100%;
            min-width: 0 !important;
            font-size: 11px;
            border-collapse: collapse !important;
        }

        .nilai-table thead th {
            background: #f3f4f6 !important;
            color: #000 !important;
            border: 1px solid #000 !important;
            border-radius: 0 !important;
            padding: 10px 8px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .nilai-table tbody td {
            background: #fff !important;
            color: #000 !important;
            border: 1px solid #000 !important;
            padding: 9px 8px !important;
            font-size: 11px;
        }

        .nilai-angka,
        .mapel-name {
            color: #000 !important;
        }

        .grade-badge {
            background: transparent !important;
            color: #000 !important;
            padding: 0 !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .nilai-filter,
        .info-item,
        .nilai-card,
        .nilai-card-header,
        .nilai-table thead,
        .nilai-table tbody tr,
        .nilai-card-footer {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

    {{-- TOOLBAR: FILTER + TAMPILKAN DI KIRI, CETAK DI KANAN --}}
    <div class="nilai-filter no-print">
        <form action="{{ url()->current() }}" method="GET" class="filter-group">
            <div class="filter-item">
                <label for="tahun_ajaran">
                    <i class="fa fa-calendar"></i>
                    Tahun Ajaran:
                </label>
                <select name="tahun_ajaran" id="tahun_ajaran">
                    @foreach ($daftarTahunAjaran as $tahun)
                        <option value="{{ $tahun }}" {{ $tahunDipilih === $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label for="semester">
                    <i class="fa fa-book"></i>
                    Semester:
                </label>
                <select name="semester" id="semester">
                    <option value="Ganjil" {{ strtolower($semesterDipilih) === 'ganjil' ? 'selected' : '' }}>
                        Ganjil
                    </option>
                    <option value="Genap" {{ strtolower($semesterDipilih) === 'genap' ? 'selected' : '' }}>
                        Genap
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-filter-nilai">
                <i class="fa fa-search"></i>
                Tampilkan
            </button>
        </form>

        <button type="button" onclick="window.print()" class="btn-cetak-nilai">
            <i class="fa fa-print"></i>
            Cetak Nilai
        </button>
    </div>

    {{-- INFORMASI MURID (TAMPIL DI LAYAR) --}}
    <div class="info-murid no-print">

        <div class="info-item">
            <span>Nama Murid</span>
            <strong>{{ $murid->nama ?? 'Nama Murid' }}</strong>
        </div>

        <div class="info-item">
            <span>Kelas</span>
            <strong>{{ $murid->kelas_jabatan ?? $murid->kelas ?? '-' }}</strong>
        </div>

        <div class="info-item">
            <span>Tahun Ajaran</span>
            <strong>{{ $tahunDipilih }}</strong>
        </div>

        <div class="info-item">
            <span>Semester</span>
            <strong>{{ ucfirst(strtolower($semesterDipilih)) }}</strong>
        </div>

    </div>

    {{-- KARTU NILAI & AREA CETAK --}}
    <div class="nilai-card print-area">

        {{-- HEADER KHUSUS SAAT DICETAK --}}
        <div class="print-only print-header-simple">
            <h3>Rekap Nilai Akademik Murid</h3>
            <table class="print-identitas">
                <tr>
                    <td class="label-col">Nama Murid</td>
                    <td>:</td>
                    <td class="val-col">{{ $murid->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Kelas</td>
                    <td>:</td>
                    <td class="val-col">{{ $murid->kelas_jabatan ?? $murid->kelas ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Tahun Ajaran</td>
                    <td>:</td>
                    <td class="val-col">{{ $tahunDipilih }}</td>
                </tr>
                <tr>
                    <td class="label-col">Semester</td>
                    <td>:</td>
                    <td class="val-col">{{ ucfirst(strtolower($semesterDipilih)) }}</td>
                </tr>
            </table>
        </div>

        {{-- HEADER TAMPILAN LAYAR --}}
        <div class="nilai-card-header no-print">

            <div>
                <h4>Data Nilai Mata Pelajaran</h4>
                <p>
                    Rekap nilai Tahun Ajaran {{ $tahunDipilih }} — Semester {{ ucfirst(strtolower($semesterDipilih)) }}.
                </p>
            </div>

            <span class="badge-total">
                {{ $dataNilaiTampil->count() }} Mata Pelajaran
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

                    @forelse ($dataNilaiTampil as $index => $nilai)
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
                    @empty
                        <tr>
                            <td colspan="5" class="data-kosong">
                                Belum ada data nilai untuk Tahun Ajaran {{ $tahunDipilih }} Semester {{ ucfirst(strtolower($semesterDipilih)) }}.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="nilai-card-footer no-print">
            <i class="fa fa-info-circle"></i>
            Menampilkan nilai khusus periode Tahun Ajaran {{ $tahunDipilih }} Semester {{ ucfirst(strtolower($semesterDipilih)) }}.
        </div>

    </div>

@endsection