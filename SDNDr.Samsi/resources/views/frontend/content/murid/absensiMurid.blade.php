@extends('layouts.Frontend.murid')

@section('title', 'Absensi Murid')

@section('page-heading', 'Riwayat Kehadiran Murid')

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

    .absensi-header {
        margin-bottom: 25px;
        animation: slideDown .6s ease both;
    }

    .absensi-header h2 {
        color: #176b45;
        font-weight: 800;
    }

    .absensi-header p {
        color: #6b7280;
        font-size: 14px;
    }

    /* KARTU RINGKASAN */
    .info-absensi {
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

    .info-item:nth-child(1) {
        animation-delay: .1s;
    }

    .info-item:nth-child(2) {
        animation-delay: .2s;
    }

    .info-item:nth-child(3) {
        animation-delay: .3s;
    }

    .info-item:nth-child(4) {
        animation-delay: .4s;
    }

    .info-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(23,107,69,.10);
        border-color: #b9e4ca;
    }

    .info-item span {
        display: block;
        color: #777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-item strong {
        color: #263247;
        font-size: 24px;
        font-weight: 800;
    }

    .info-item .keterangan {
        font-size: 12px;
        font-weight: 500;
        color: #888;
        margin-top: 5px;
    }

    /* KARTU GRAFIK DAN TABEL */
    .absensi-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
        border: 1px solid #eee;
        margin-bottom: 25px;
        animation: slideUp .7s ease .4s both;
    }

    .absensi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .absensi-card-header h4 {
        font-weight: 700;
        color: #263247;
        margin: 0 0 6px;
    }

    .absensi-card-header p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .badge-total {
        background: #e8f5e9;
        color: #176b45;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .3s ease;
    }

    .badge-total:hover {
        background: #176b45;
        color: #fff;
        transform: scale(1.05);
    }

    /* GRAFIK */
    .grafik-container {
        height: 300px;
        position: relative;
        animation: fadeIn .8s ease .5s both;
    }

    /* TABEL */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .absensi-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .absensi-table thead {
        animation: slideDown .6s ease .5s both;
    }

    .absensi-table thead th {
        background: #176b45;
        color: #fff;
        padding: 15px 14px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        white-space: nowrap;
    }

    .absensi-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .absensi-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    .absensi-table tbody tr {
        animation: slideUp .5s ease both;
        transition: .25s ease;
    }

    .absensi-table tbody tr:nth-child(1) { animation-delay: .55s; }
    .absensi-table tbody tr:nth-child(2) { animation-delay: .62s; }
    .absensi-table tbody tr:nth-child(3) { animation-delay: .69s; }
    .absensi-table tbody tr:nth-child(4) { animation-delay: .76s; }
    .absensi-table tbody tr:nth-child(5) { animation-delay: .83s; }
    .absensi-table tbody tr:nth-child(6) { animation-delay: .90s; }
    .absensi-table tbody tr:nth-child(7) { animation-delay: .97s; }

    .absensi-table tbody td {
        padding: 15px 14px;
        vertical-align: middle;
        color: #4b5563;
        font-size: 14px;
        border-bottom: 1px solid #eee;
    }

    .absensi-table tbody tr:hover {
        background: #f1faf4;
        transform: scale(1.005);
    }

    .tanggal {
        color: #263247 !important;
        font-weight: 700;
    }

    /* STATUS KEHADIRAN */
    .status {
        display: inline-block;
        min-width: 65px;
        text-align: center;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 800;
        transition: .3s ease;
    }

    .status:hover {
        transform: scale(1.1);
    }

    .status-hadir {
        background: #dcfce7;
        color: #15803d;
    }

    .status-izin {
        background: #fef3c7;
        color: #b45309;
    }

    .status-sakit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-alpa {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* FILTER */
    .filter-absensi {
        border: 1px solid #ddd;
        border-radius: 7px;
        padding: 9px 12px;
        color: #555;
        outline: none;
        transition: .3s ease;
    }

    .filter-absensi:focus {
        border-color: #176b45;
        box-shadow: 0 0 0 3px rgba(23,107,69,.10);
    }

    /* FOOTER */
    .absensi-card-footer {
        padding-top: 18px;
        color: #888;
        font-size: 12px;
        animation: fadeIn .8s ease 1s both;
    }

    .absensi-card-footer i {
        color: #176b45;
        margin-right: 5px;
    }

    /* TOMBOL KEMBALI */
    .btn-kembali {
        display: inline-block;
        margin-top: 5px;
        padding: 11px 18px;
        background: #176b45;
        color: #fff;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        transition: all .3s ease;
        animation: slideUp .6s ease 1.1s both;
    }

    .btn-kembali:hover {
        background: #105333;
        color: #fff;
        text-decoration: none;
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(23,107,69,.25);
    }

    /* RESPONSIVE */
    @media(max-width: 992px) {
        .info-absensi {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 768px) {
        .info-absensi {
            grid-template-columns: 1fr;
        }

        .absensi-card {
            padding: 18px 14px;
        }

        .absensi-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .absensi-table {
            min-width: 750px;
        }

        .grafik-container {
            height: 260px;
        }
    }

    /* MENGHORMATI PENGATURAN REDUCED MOTION */
    @media (prefers-reduced-motion: reduce) {
        .absensi-header,
        .info-item,
        .absensi-card,
        .absensi-card-header,
        .grafik-container,
        .absensi-table thead,
        .absensi-table tbody tr,
        .absensi-card-footer,
        .btn-kembali {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

    @php
        $dataAbsensi = $dataAbsensi ?? [];
        $totalHadir = count(array_filter($dataAbsensi, fn($a) => $a['status'] === 'Hadir'));
        $totalIzin  = count(array_filter($dataAbsensi, fn($a) => $a['status'] === 'Izin'));
        $totalSakit = count(array_filter($dataAbsensi, fn($a) => $a['status'] === 'Sakit'));
        $totalAlpa  = count(array_filter($dataAbsensi, fn($a) => $a['status'] === 'Alpa'));
        $totalPertemuan = count($dataAbsensi);
    @endphp

    {{-- HEADER --}}
    <div class="absensi-header">
        <h2>
            <i class="fa fa-calendar-check-o"></i>
            Absensi Murid
        </h2>

        <p>
            Berikut adalah catatan dan riwayat kehadiran kamu di sekolah.
        </p>
    </div>

    {{-- INFORMASI RINGKASAN --}}
    <div class="info-absensi">

        <div class="info-item">
            <span>Total Pertemuan</span>
            <strong>{{ $totalPertemuan }}</strong>
            <div class="keterangan">Jumlah seluruh pertemuan</div>
        </div>

        <div class="info-item">
            <span>Hadir</span>
            <strong style="color:#15803d;">{{ $totalHadir }}</strong>
            <div class="keterangan">Jumlah kehadiran</div>
        </div>

        <div class="info-item">
            <span>Izin dan Sakit</span>
            <strong style="color:#2471a3;">{{ $totalIzin + $totalSakit }}</strong>
            <div class="keterangan">Jumlah izin dan sakit</div>
        </div>

        <div class="info-item">
            <span>Alpa</span>
            <strong style="color:#b91c1c;">{{ $totalAlpa }}</strong>
            <div class="keterangan">Tanpa keterangan</div>
        </div>

    </div>

    {{-- GRAFIK KEHADIRAN --}}
    <div class="absensi-card">

        <div class="absensi-card-header">
            <div>
                <h4>Grafik Kehadiran</h4>
                <p>Statistik kehadiran berdasarkan status absensi.</p>
            </div>

            <span class="badge-total">
                Tahun Ajaran 2026/2027
            </span>
        </div>

        <div class="grafik-container">
            <canvas id="grafikAbsensi"></canvas>
        </div>

    </div>

    {{-- CATATAN KEHADIRAN --}}
    <div class="absensi-card">

        <div class="absensi-card-header">

            <div>
                <h4>Catatan Kehadiran</h4>
                <p>Daftar riwayat kehadiran berdasarkan tanggal.</p>
            </div>

            <select id="filterStatus" class="filter-absensi">
                <option value="semua">Semua Status</option>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpa">Alpa</option>
            </select>

        </div>

        <div class="table-responsive">

            <table class="absensi-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody id="tabelAbsensi">

                    @foreach ($dataAbsensi as $index => $absensi)
                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td class="tanggal">
                                {{ $absensi['tanggal'] }}
                            </td>

                            <td>
                                {{ $absensi['hari'] }}
                            </td>

                            <td>
                                {{ $absensi['masuk'] }}
                            </td>

                            <td>
                                {{ $absensi['pulang'] }}
                            </td>

                            <td>
                                <span class="status status-{{ strtolower($absensi['status']) }}">
                                    {{ $absensi['status'] }}
                                </span>
                            </td>

                            <td>
                                {{ $absensi['keterangan'] }}
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="absensi-card-footer">
            <i class="fa fa-info-circle"></i>
            Data absensi di atas merupakan data dummy.
        </div>

    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // GRAFIK KEHADIRAN
        const ctx = document.getElementById('grafikAbsensi');

        if (ctx) {
            new Chart(ctx, {
                type: 'bar',

                data: {
                    labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],

                    datasets: [{
                        label: 'Jumlah Kehadiran',

                        data: [
                            {{ $totalHadir }},
                            {{ $totalIzin }},
                            {{ $totalSakit }},
                            {{ $totalAlpa }}
                        ],

                        backgroundColor: [
                            '#28a745',
                            '#f1c40f',
                            '#3498db',
                            '#e74c3c'
                        ],

                        borderRadius: 8,
                        barThickness: 45
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    animation: {
                        duration: 1200,
                        easing: 'easeOutQuart'
                    },

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                stepSize: 1
                            },

                            title: {
                                display: true,
                                text: 'Jumlah Hari'
                            }
                        }
                    }
                }
            });
        }

        // FILTER STATUS KEHADIRAN
        const filterStatus = document.getElementById('filterStatus');

        if (filterStatus) {
            filterStatus.addEventListener('change', function () {

                const status = this.value;
                const rows = document.querySelectorAll('#tabelAbsensi tr');

                rows.forEach(function (row) {

                    const statusElement = row.querySelector('.status');
                    const statusText = statusElement.textContent.trim();

                    if (status === 'semua' || statusText === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }

                });

            });
        }

    });
</script>
@endpush