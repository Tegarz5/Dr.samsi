
@extends('layouts.Frontend.murid')

@section('title', 'Kartu Hasil Studi')

@section('page-heading', 'Kartu Hasil Studi')

@push('styles')
<style>
    /* ==============================
       ANIMASI
    ============================== */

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

    .khs-content {
        animation: fadeIn .7s ease both;
    }

    .khs-header {
        animation: slideDown .7s ease both;
    }

    .khs-summary-card {
        opacity: 0;
        animation: slideUp .7s ease forwards;
    }

    .khs-summary-card:nth-child(1) { animation-delay: .1s; }
    .khs-summary-card:nth-child(2) { animation-delay: .2s; }
    .khs-summary-card:nth-child(3) { animation-delay: .3s; }
    .khs-summary-card:nth-child(4) { animation-delay: .4s; }

    .khs-section {
        opacity: 0;
        animation: slideUp .8s ease forwards;
        animation-delay: .4s;
    }

    /* ==============================
       HEADER
    ============================== */

    .khs-header {
        background: linear-gradient(120deg, #7041b8, #9366d5);
        padding: 30px;
        border-radius: 17px;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px rgba(112, 65, 184, .13);
    }

    .khs-header h2 {
        color: white;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .khs-header p {
        color: rgba(255,255,255,.9);
        font-size: 13px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .khs-header-icon {
        font-size: 48px;
        opacity: .9;
    }

    /* ==============================
       FILTER
    ============================== */

    .khs-filter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background: white;
        border: 1px solid #edf0f5;
        padding: 18px 20px;
        border-radius: 13px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(30,42,65,.03);
    }

    .khs-filter label {
        font-size: 12px;
        font-weight: 700;
        color: #526078;
        margin-right: 8px;
    }

    .khs-filter select {
        border: 1px solid #e1e5ed;
        padding: 9px 12px;
        border-radius: 8px;
        color: #263247;
        font-size: 12px;
        outline: none;
        background: white;
    }

    .btn-cetak {
        background: #7041b8;
        color: white;
        padding: 10px 17px;
        border-radius: 8px;
        border: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cetak:hover {
        background: #5d329f;
        color: white;
        transform: translateY(-2px);
    }

    /* ==============================
       SUMMARY CARDS
    ============================== */

    .khs-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 17px;
        margin-bottom: 28px;
    }

    .khs-summary-card {
        background: white;
        padding: 20px;
        border-radius: 14px;
        border: 1px solid #edf0f5;
        box-shadow: 0 5px 18px rgba(30,42,65,.04);
        transition: .3s;
    }

    .khs-summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 23px rgba(30,42,65,.09);
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 13px;
    }

    .summary-purple {
        background: #f1eaff;
        color: #7041b8;
    }

    .summary-green {
        background: #e8f5ee;
        color: #176b45;
    }

    .summary-blue {
        background: #eaf2ff;
        color: #3478c7;
    }

    .summary-orange {
        background: #fff2e4;
        color: #d17b20;
    }

    .summary-label {
        color: #8993a5;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #263247;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .summary-description {
        color: #a0a8b5;
        font-size: 10px;
    }

    /* ==============================
       SECTION CARD
    ============================== */

    .khs-box {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 23px;
        box-shadow: 0 5px 20px rgba(30,42,65,.04);
        margin-bottom: 25px;
    }

    .khs-box-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .khs-box-heading h3 {
        color: #263247;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .khs-box-heading p {
        color: #8993a5;
        font-size: 11px;
        margin-bottom: 0;
    }

    /* ==============================
       STUDENT INFORMATION
    ============================== */

    .student-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .student-info-item {
        border-bottom: 1px solid #f0f1f5;
        padding-bottom: 12px;
    }

    .student-info-item span {
        display: block;
        color: #8993a5;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .student-info-item strong {
        color: #263247;
        font-size: 13px;
    }

    /* ==============================
       CHART
    ============================== */

    .chart-container {
        position: relative;
        width: 100%;
        height: 320px;
    }

    /* ==============================
       TABLE
    ============================== */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .khs-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .khs-table thead {
        background: #f7f5fb;
    }

    .khs-table th {
        color: #7041b8;
        font-size: 11px;
        font-weight: 800;
        padding: 14px;
        text-align: left;
        white-space: nowrap;
    }

    .khs-table td {
        padding: 14px;
        color: #526078;
        font-size: 12px;
        border-bottom: 1px solid #f0f1f5;
    }

    .khs-table tbody tr {
        transition: .2s;
    }

    .khs-table tbody tr:hover {
        background: #faf8ff;
    }

    .nilai-badge {
        font-weight: 800;
        color: #263247;
    }

    .grade-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .grade-a {
        background: #e8f5ee;
        color: #176b45;
    }

    .grade-b {
        background: #eaf2ff;
        color: #3478c7;
    }

    .grade-c {
        background: #fff2e4;
        color: #d17b20;
    }

    /* ==============================
       INFORMATION
    ============================== */

    .information-box {
        background: #f8f5ff;
        border-left: 4px solid #7041b8;
        padding: 17px 20px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .information-box h4 {
        color: #7041b8;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .information-box p {
        color: #647086;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .grade-info {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }

    .grade-info-item {
        background: #fafbfc;
        border: 1px solid #edf0f5;
        padding: 13px;
        border-radius: 9px;
    }

    .grade-info-item strong {
        display: block;
        color: #263247;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .grade-info-item span {
        color: #8993a5;
        font-size: 10px;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media(max-width: 900px) {
        .khs-summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .grade-info {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .khs-header {
            padding: 23px;
        }

        .khs-header h2 {
            font-size: 19px;
        }

        .khs-summary-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .khs-summary-card {
            padding: 15px;
        }

        .summary-value {
            font-size: 21px;
        }

        .student-info-grid {
            grid-template-columns: 1fr 1fr;
        }

        .khs-box {
            padding: 17px;
        }

        .khs-filter {
            align-items: flex-start;
        }

        .khs-filter select {
            margin-bottom: 8px;
        }
    }

    @media(max-width: 380px) {
        .khs-summary-grid,
        .student-info-grid,
        .grade-info {
            grid-template-columns: 1fr;
        }
    }

    /* ==============================
       PRINT
    ============================== */

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            background: white !important;
        }

        .khs-content {
            animation: none !important;
        }

        .khs-header,
        .khs-summary-card,
        .khs-section {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .khs-filter,
        .btn-cetak,
        .sidebar,
        .main-sidebar,
        .navbar,
        .topbar,
        footer {
            display: none !important;
        }

        .khs-box,
        .khs-summary-card {
            break-inside: avoid;
        }

        .khs-table {
            min-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .khs-content,
        .khs-header,
        .khs-summary-card,
        .khs-section {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

@php
    $murid = $murid ?? [
        'nama' => auth()->user()->nama ?? 'Nama Murid',
        'nis' => auth()->user()->username ?? '-',
        'kelas' => auth()->user()->kelas_jabatan ?? '-',
        'semester' => 'Ganjil',
        'tahun_ajaran' => '2026/2027',
        'wali_kelas' => '-'
    ];

    $daftarNilai = $daftarNilai ?? [];

    $jumlahMapel = count($daftarNilai);

    $totalNilai = $jumlahMapel > 0 ? array_sum(array_column($daftarNilai, 'nilai')) : 0;

    $rataRata = $jumlahMapel > 0
        ? round($totalNilai / $jumlahMapel, 2)
        : 0;

    $nilaiTertinggi = $jumlahMapel > 0 ? max(array_column($daftarNilai, 'nilai')) : 0;
    $nilaiTerendah = $jumlahMapel > 0 ? min(array_column($daftarNilai, 'nilai')) : 0;

    $getPredikat = function ($nilai) {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        return 'D';
    };

    $getKeterangan = function ($nilai) {
        if ($nilai >= 90) return 'Sangat Baik';
        if ($nilai >= 80) return 'Baik';
        if ($nilai >= 70) return 'Cukup';
        return 'Perlu Bimbingan';
    };

    $predikatRataRata = $getPredikat($rataRata);
@endphp

<div class="khs-content">

    {{-- ==============================
         HEADER KHS
    ============================== --}}

    <div class="khs-header">
        <div class="row align-items-center">
            <div class="col-md-9">
                <h2>
                    <i class="fa fa-graduation-cap"></i>
                    Kartu Hasil Studi Murid
                </h2>

                <p>
                    Berikut adalah ringkasan hasil belajar dan pencapaian
                    akademik selama satu semester. Pelajari hasil nilaimu
                    untuk mengetahui perkembangan belajarmu.
                </p>
            </div>

            <div class="col-md-3 text-md-right text-center mt-3 mt-md-0">
                <i class="fa fa-file-text-o khs-header-icon"></i>
            </div>
        </div>
    </div>

    {{-- ==============================
         FILTER DAN CETAK
    ============================== --}}

    <div class="khs-filter">

        <div>
            <label for="semesterSelect">
                <i class="fa fa-calendar"></i>
                Semester
            </label>

            <select id="semesterSelect">
                <option value="Genap" selected>Genap</option>
                <option value="Ganjil">Ganjil</option>
            </select>

            <label for="tahunSelect">
                Tahun Ajaran
            </label>

            <select id="tahunSelect">
                <option value="2025/2026" selected>2025/2026</option>
                <option value="2024/2025">2024/2025</option>
            </select>
        </div>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fa fa-print"></i>
            Cetak KHS
        </button>

    </div>

    {{-- ==============================
         IDENTITAS MURID
    ============================== --}}

    <div class="khs-box khs-section">

        <div class="khs-box-heading">
            <div>
                <h3>
                    <i class="fa fa-user-circle"></i>
                    Identitas Murid
                </h3>
                <p>Informasi identitas pada kartu hasil studi</p>
            </div>
        </div>

        <div class="student-info-grid">

            <div class="student-info-item">
                <span>Nama Murid</span>
                <strong>{{ $murid['nama'] }}</strong>
            </div>

            <div class="student-info-item">
                <span>Nomor Induk Siswa</span>
                <strong>{{ $murid['nis'] }}</strong>
            </div>

            <div class="student-info-item">
                <span>Kelas</span>
                <strong>{{ $murid['kelas'] }}</strong>
            </div>

            <div class="student-info-item">
                <span>Semester</span>
                <strong>{{ $murid['semester'] }}</strong>
            </div>

            <div class="student-info-item">
                <span>Tahun Ajaran</span>
                <strong>{{ $murid['tahun_ajaran'] }}</strong>
            </div>

            <div class="student-info-item">
                <span>Wali Kelas</span>
                <strong>{{ $murid['wali_kelas'] }}</strong>
            </div>

        </div>

    </div>

    {{-- ==============================
         RINGKASAN NILAI
    ============================== --}}

    <div class="khs-summary-grid">

        <div class="khs-summary-card">

            <div class="summary-icon summary-purple">
                <i class="fa fa-bar-chart"></i>
            </div>

            <div class="summary-label">Rata-rata Nilai</div>

            <div class="summary-value">{{ number_format($rataRata, 2) }}</div>

            <div class="summary-description">
                Predikat {{ $predikatRataRata }}
            </div>

        </div>

        <div class="khs-summary-card">

            <div class="summary-icon summary-green">
                <i class="fa fa-trophy"></i>
            </div>

            <div class="summary-label">Nilai Tertinggi</div>

            <div class="summary-value">{{ $nilaiTertinggi }}</div>

            <div class="summary-description">
                Pencapaian terbaik
            </div>

        </div>

        <div class="khs-summary-card">

            <div class="summary-icon summary-blue">
                <i class="fa fa-book"></i>
            </div>

            <div class="summary-label">Jumlah Mapel</div>

            <div class="summary-value">{{ $jumlahMapel }}</div>

            <div class="summary-description">
                Mata pelajaran dinilai
            </div>

        </div>

        <div class="khs-summary-card">

            <div class="summary-icon summary-orange">
                <i class="fa fa-line-chart"></i>
            </div>

            <div class="summary-label">Nilai Terendah</div>

            <div class="summary-value">{{ $nilaiTerendah }}</div>

            <div class="summary-description">
                Perlu ditingkatkan
            </div>

        </div>

    </div>

    {{-- ==============================
         GRAFIK NILAI
    ============================== --}}

    <div class="khs-box khs-section">

        <div class="khs-box-heading">
            <div>
                <h3>
                    <i class="fa fa-line-chart"></i>
                    Grafik Hasil Belajar
                </h3>

                <p>
                    Perbandingan nilai setiap mata pelajaran
                </p>
            </div>
        </div>

        <div class="chart-container">
            <canvas id="grafikKhs"></canvas>
        </div>

    </div>

    {{-- ==============================
         TABEL NILAI
    ============================== --}}

    <div class="khs-box khs-section">

        <div class="khs-box-heading">
            <div>
                <h3>
                    <i class="fa fa-table"></i>
                    Rincian Hasil Studi
                </h3>

                <p>
                    Daftar nilai seluruh mata pelajaran
                </p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="khs-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>Nilai Akhir</th>
                        <th>Predikat</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($daftarNilai as $index => $item)

                        @php
                            $predikat = $getPredikat($item['nilai']);
                            $keterangan = $getKeterangan($item['nilai']);

                            $gradeClass = match($predikat) {
                                'A' => 'grade-a',
                                'B' => 'grade-b',
                                'C' => 'grade-c',
                                default => 'grade-c'
                            };
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $item['mapel'] }}</strong>
                            </td>

                            <td>
                                <span class="nilai-badge">
                                    {{ $item['nilai'] }}
                                </span>
                            </td>

                            <td>
                                <span class="grade-badge {{ $gradeClass }}">
                                    {{ $predikat }}
                                </span>
                            </td>

                            <td>{{ $keterangan }}</td>
                        </tr>

                    @endforeach

                </tbody>

                <tfoot>
                    <tr style="background:#f7f5fb;">
                        <td colspan="2">
                            <strong>Rata-rata Nilai</strong>
                        </td>

                        <td>
                            <strong>{{ number_format($rataRata, 2) }}</strong>
                        </td>

                        <td>
                            <span class="grade-badge grade-{{ strtolower($predikatRataRata) === 'a' ? 'a' : (strtolower($predikatRataRata) === 'b' ? 'b' : 'c') }}">
                                {{ $predikatRataRata }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $getKeterangan($rataRata) }}</strong>
                        </td>
                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

    {{-- ==============================
         KETERANGAN PREDIKAT
    ============================== --}}

    <div class="khs-box khs-section">

        <div class="khs-box-heading">
            <div>
                <h3>
                    <i class="fa fa-info-circle"></i>
                    Keterangan Predikat Nilai
                </h3>

                <p>
                    Panduan membaca hasil penilaian
                </p>
            </div>
        </div>

        <div class="grade-info">

            <div class="grade-info-item">
                <strong>A (90–100)</strong>
                <span>Sangat Baik</span>
            </div>

            <div class="grade-info-item">
                <strong>B (80–89)</strong>
                <span>Baik</span>
            </div>

            <div class="grade-info-item">
                <strong>C (70–79)</strong>
                <span>Cukup</span>
            </div>

            <div class="grade-info-item">
                <strong>D (Di bawah 70)</strong>
                <span>Perlu Bimbingan</span>
            </div>

        </div>

    </div>

    {{-- ==============================
         KESIMPULAN HASIL BELAJAR
    ============================== --}}

    <div class="khs-box khs-section">

        <div class="khs-box-heading">
            <div>
                <h3>
                    <i class="fa fa-lightbulb-o"></i>
                    Kesimpulan Hasil Belajar
                </h3>

                <p>
                    Ringkasan pencapaian akademik semester ini
                </p>
            </div>
        </div>

        <div class="information-box">

            <h4>
                <i class="fa fa-check-circle"></i>
                Hasil Belajar Murid
            </h4>

            <p>
                Berdasarkan hasil penilaian pada
                semester {{ $murid['semester'] }},
                tahun ajaran {{ $murid['tahun_ajaran'] }},
                kamu memperoleh rata-rata nilai
                <strong>{{ number_format($rataRata, 2) }}</strong>
                dengan predikat
                <strong>{{ $predikatRataRata }}</strong>
                ({{ $getKeterangan($rataRata) }}).

                Terus pertahankan prestasi dan tingkatkan
                semangat belajar agar hasil yang diperoleh
                semakin baik.
            </p>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikKhs');

    if (!canvas) return;

    const labels = @json(array_column($daftarNilai, 'mapel'));
    const values = @json(array_column($daftarNilai, 'nilai'));

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Nilai Akhir',

                data: values,

                backgroundColor: [
                    '#7041b8',
                    '#8060c5',
                    '#9279d0',
                    '#a58fdb',
                    '#b6a5e4',
                    '#c6b9eb',
                    '#d5ccef',
                    '#e1d9f4'
                ],

                borderRadius: 7,
                borderSkipped: false,
                barThickness: 24
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Nilai: ' + context.raw;
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: 100,

                    ticks: {
                        stepSize: 20,
                        color: '#8993a5',
                        font: {
                            size: 11
                        }
                    },

                    grid: {
                        color: '#f0f1f5'
                    }
                },

                x: {
                    ticks: {
                        color: '#647086',
                        maxRotation: 45,
                        minRotation: 0,
                        font: {
                            size: 10
                        }
                    },

                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>
@endpush
