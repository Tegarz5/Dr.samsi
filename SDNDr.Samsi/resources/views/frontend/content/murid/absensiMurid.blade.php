@extends('layouts.Frontend.murid')

@section('title', 'Rekap Absensi - ' . ($murid->nama ?? 'Murid'))

@section('page-heading', 'Rekap Absensi Murid')

@php
    use Carbon\Carbon;

    // Peta data absensi berdasarkan tanggal (YYYY-MM-DD) untuk kalender cetak
    $absensiPerTanggal = $dataBulan->keyBy(function ($item) {
        return $item->tanggal->format('Y-m-d');
    });

    $awalBulan = Carbon::createFromFormat('Y-m', $bulanDipilih)->startOfMonth();
    $jumlahHari = $awalBulan->daysInMonth;
    $hariPertama = $awalBulan->dayOfWeek; // 0 = Minggu, ..., 6 = Sabtu
    $totalSel = $hariPertama + $jumlahHari;
    $sisaSel = (7 - ($totalSel % 7)) % 7;
@endphp

@push('styles')
<style>

/* =========================================
   ANIMASI (SMOOTH & SLOW)
========================================= */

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

/* =========================================
   FILTER & TOOLBAR
========================================= */

.rekap-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    background: #fff;
    border-radius: 12px;
    padding: 16px 20px;
    border: 1px solid #eee;
    box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
    margin-bottom: 22px;
    animation: slideDown .9s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.filter-bulan {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.filter-bulan label {
    font-size: 13px;
    font-weight: 700;
    color: #374151;
    margin: 0;
    white-space: nowrap;
}

.filter-bulan input {
    padding: 9px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 13px;
    color: #263247;
    background: #fff;
    outline: none;
    transition: all 0.3s ease;
}

.filter-bulan input:focus {
    border-color: #176b45;
    box-shadow: 0 0 0 3px rgba(23, 107, 69, 0.14);
}

.btn-filter,
.btn-cetak {
    padding: 9px 16px;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-filter {
    background: #176b45;
}

.btn-filter:hover {
    background: #105333;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(23, 107, 69, 0.22);
}

.btn-cetak {
    background: #263247;
}

.btn-cetak:hover {
    background: #111827;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(38, 50, 71, 0.22);
}

/* =========================================
   KARTU INFORMASI MURID
========================================= */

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
    box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
    animation: slideUp .9s cubic-bezier(0.22, 1, 0.36, 1) both;
    transition: .3s ease;
}

.info-item:nth-child(1) { animation-delay: .12s; }
.info-item:nth-child(2) { animation-delay: .22s; }
.info-item:nth-child(3) { animation-delay: .32s; }

.info-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(23, 107, 69, .10);
    border-color: #bbf7d0;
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

/* =========================================
   KARTU TABEL ABSENSI
========================================= */

.absensi-card {
    background: #fff;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, .05);
    border: 1px solid #eee;
    animation: slideUp 1s cubic-bezier(0.22, 1, 0.36, 1) .35s both;
}

.absensi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    animation: fadeIn 1s ease .45s both;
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
    background: #ecfdf5;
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

/* =========================================
   TABEL LAYAR (TANPA SCROLLBAR MERAH & RATA TENGAH)
========================================= */

.tabel-wrapper {
    width: 100%;
    overflow-x: auto;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* Edge / IE lama */
}

.tabel-wrapper::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Edge */
}

.tabel-rekap {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}

.tabel-rekap thead th {
    background: #176b45;
    color: #fff;
    padding: 15px 14px;
    font-size: 13px;
    font-weight: 700;
    border: none;
    text-align: center;
    white-space: nowrap;
}

.tabel-rekap thead th:first-child {
    border-radius: 8px 0 0 0;
}

.tabel-rekap thead th:last-child {
    border-radius: 0 8px 0 0;
}

.tabel-rekap tbody tr {
    transition: background-color .25s ease;
}

.tabel-rekap tbody td {
    padding: 15px 14px;
    vertical-align: middle;
    color: #4b5563;
    font-size: 14px;
    border-bottom: 1px solid #eee;
    text-align: center;
}

.tabel-rekap tbody tr:hover {
    background: #f0fdf4;
}

.kolom-tanggal {
    color: #263247 !important;
    font-weight: 700;
    white-space: nowrap;
}

.status-label {
    display: inline-block;
    min-width: 65px;
    text-align: center;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 800;
    transition: .3s ease;
}

.status-label:hover {
    transform: scale(1.08);
}

.status-hadir {
    background: #dcfce7;
    color: #15803d;
}

.status-izin {
    background: #dbeafe;
    color: #1d4ed8;
}

.status-sakit {
    background: #fef9c3;
    color: #a16207;
}

.status-alpa,
.status-alpha {
    background: #fee2e2;
    color: #b91c1c;
}

.data-kosong {
    text-align: center !important;
    padding: 28px 14px !important;
    color: #888 !important;
}

.absensi-card-footer {
    padding-top: 18px;
    color: #888;
    font-size: 12px;
    animation: fadeIn 1s ease .7s both;
}

.absensi-card-footer i {
    color: #176b45;
    margin-right: 5px;
}

/* =========================================
   TAMPILAN CETAK: KALENDER (TERSEMBUNYI DI LAYAR)
========================================= */

.print-only {
    display: none;
}

.info-murid-polos {
    margin-bottom: 18px;
    font-size: 13px;
    color: #1f2937;
    line-height: 1.7;
}

.info-murid-polos table {
    border-collapse: collapse;
}

.info-murid-polos td {
    padding: 2px 6px 2px 0;
    vertical-align: top;
}

.info-murid-polos .info-label {
    font-weight: 600;
    color: #4b5563;
    min-width: 70px;
}

.info-murid-polos .info-value {
    font-weight: 700;
    color: #111827;
}

.kalender-judul {
    text-align: center;
    font-size: 16px;
    font-weight: 800;
    color: #111827;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
}

.tabel-kalender {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.tabel-kalender thead th {
    background: #f3f4f6;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
    padding: 10px 6px;
    text-align: center;
    border: 1px solid #d1d5db;
}

.tabel-kalender thead th.hari-minggu {
    color: #dc2626;
}

.tabel-kalender tbody td {
    height: 68px;
    border: 1px solid #d1d5db;
    text-align: center;
    vertical-align: middle;
    padding: 6px;
    background: #ffffff;
}

.tabel-kalender tbody td.sel-kosong {
    background: #fafafa;
}

.tabel-kalender tbody td.kolom-minggu .tanggal-bulat:not(.kal-hadir):not(.kal-izin):not(.kal-sakit):not(.kal-alpa) {
    color: #dc2626;
}

.tanggal-bulat {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    font-size: 13px;
    font-weight: 700;
    color: #1f2937;
    box-sizing: border-box;
}

/* WARNA STATUS (TETAP TERLIHAT SAAT PRINT MESKI BACKGROUND GRAPHICS MATI) */
.tanggal-bulat.kal-hadir {
    background: #dcfce7;
    border: 2.5px solid #16a34a;
    color: #15803d;
}

.tanggal-bulat.kal-izin {
    background: #dbeafe;
    border: 2.5px solid #2563eb;
    color: #1d4ed8;
}

.tanggal-bulat.kal-sakit {
    background: #fef9c3;
    border: 2.5px solid #eab308;
    color: #a16207;
}

.tanggal-bulat.kal-alpa {
    background: #fee2e2;
    border: 2.5px solid #dc2626;
    color: #b91c1c;
}

.catatan-pojok-wrapper {
    display: flex;
    justify-content: flex-end;
    margin-top: 14px;
}

.catatan-pojok {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    font-size: 11px;
    color: #374151;
    background: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 6px 12px;
}

.catatan-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 700;
}

/* Titik dibuat dari border agar selalu tampil saat dicetak */
.dot {
    width: 0;
    height: 0;
    border-radius: 50%;
    display: inline-block;
}

.dot-hadir { border: 5px solid #16a34a; }
.dot-izin  { border: 5px solid #2563eb; }
.dot-sakit { border: 5px solid #eab308; }
.dot-alpa  { border: 5px solid #dc2626; }

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 768px) {
    .info-murid {
        grid-template-columns: 1fr;
    }

    .absensi-card {
        padding: 18px 14px;
    }

    .absensi-card-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .tabel-rekap {
        min-width: 550px;
    }

    .filter-bulan,
    .filter-bulan input,
    .btn-filter,
    .btn-cetak {
        width: 100%;
    }
}

/* =========================================
   PRINT (HANYA TAMPILKAN VERSI KALENDER)
========================================= */

@media print {

    @page {
        size: A4 portrait;
        margin: 15mm;
    }

    * {
        animation: none !important;
        transition: none !important;
    }

    html,
    body {
        background: white !important;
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
        background: white !important;
        opacity: 1 !important;
        transform: none !important;
    }

    .no-print,
    .screen-only {
        display: none !important;
    }

    .print-only {
        display: block !important;
    }

    .tabel-kalender thead th,
    .tabel-kalender tbody td,
    .tanggal-bulat,
    .dot,
    .catatan-pojok {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .tanggal-bulat.kal-hadir {
        border: 3px solid #16a34a !important;
        color: #15803d !important;
        background: #dcfce7 !important;
    }

    .tanggal-bulat.kal-izin {
        border: 3px solid #2563eb !important;
        color: #1d4ed8 !important;
        background: #dbeafe !important;
    }

    .tanggal-bulat.kal-sakit {
        border: 3px solid #eab308 !important;
        color: #a16207 !important;
        background: #fef9c3 !important;
    }

    .tanggal-bulat.kal-alpa {
        border: 3px solid #dc2626 !important;
        color: #b91c1c !important;
        background: #fee2e2 !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rekap-toolbar,
    .info-item,
    .absensi-card,
    .absensi-card-header,
    .absensi-card-footer {
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
}

</style>
@endpush


@section('content')

    {{-- TOOLBAR: FILTER + TAMPILKAN DI KIRI, CETAK DI KANAN --}}
    <div class="rekap-toolbar no-print">
        <form action="{{ url()->current() }}" method="GET" class="filter-bulan">
            <label for="bulan">
                <i class="fa fa-calendar"></i>
                Pilih Bulan:
            </label>

            <input
                type="month"
                name="bulan"
                id="bulan"
                value="{{ $bulanDipilih }}"
                required
            >

            <button type="submit" class="btn-filter">
                <i class="fa fa-search"></i>
                Tampilkan
            </button>
        </form>

        <button type="button" onclick="window.print()" class="btn-cetak">
            <i class="fa fa-print"></i>
            Cetak Rekap
        </button>
    </div>

    {{-- KARTU INFORMASI MURID (TAMPIL DI LAYAR) --}}
    <div class="info-murid no-print">
        <div class="info-item">
            <span>Nama Murid</span>
            <strong>{{ $murid->nama ?? '-' }}</strong>
        </div>

        <div class="info-item">
            <span>Kelas</span>
            <strong>{{ $murid->kelas_jabatan ?? '-' }}</strong>
        </div>

        <div class="info-item">
            <span>Periode</span>
            <strong>{{ $namaBulan }}</strong>
        </div>
    </div>

    {{-- KARTU TABEL & AREA CETAK --}}
    <div class="absensi-card print-area" id="areaCetak">

        {{-- HEADER TAMPILAN LAYAR --}}
        <div class="absensi-card-header no-print">
            <div>
                <h4>Data Kehadiran Murid</h4>
                <p>Rekap kehadiran periode {{ $namaBulan }}.</p>
            </div>

            <span class="badge-total">
                {{ $dataBulan->count() }} Hari Tercatat
            </span>
        </div>

        {{-- ========================================
             VERSI LAYAR: TABEL KEHADIRAN
        ========================================= --}}
        <div class="tabel-wrapper screen-only">
            <table class="tabel-rekap">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="24%">Tanggal</th>
                        <th width="16%">Hari</th>
                        <th width="18%">Status</th>
                        <th width="34%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataBulan as $index => $absensi)
                        @php
                            $status = strtolower($absensi->status);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="kolom-tanggal">
                                {{ $absensi->tanggal->locale('id')->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                {{ $absensi->tanggal->locale('id')->translatedFormat('l') }}
                            </td>
                            <td>
                                <span class="status-label status-{{ $status }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td>
                                {{ $absensi->keterangan ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="data-kosong">
                                Belum terdapat catatan kehadiran pada bulan {{ $namaBulan }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="absensi-card-footer no-print">
            <i class="fa fa-info-circle"></i>
            Menampilkan data kehadiran khusus periode {{ $namaBulan }}.
        </div>

        {{-- ========================================
             VERSI CETAK: IDENTITAS + KALENDER KEHADIRAN
        ========================================= --}}
        <div class="print-only">
            <div class="info-murid-polos">
                <table>
                    <tr>
                        <td class="info-label">Nama</td>
                        <td>:</td>
                        <td class="info-value">{{ $murid->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Kelas</td>
                        <td>:</td>
                        <td class="info-value">{{ $murid->kelas_jabatan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Periode</td>
                        <td>:</td>
                        <td class="info-value">{{ $namaBulan }}</td>
                    </tr>
                </table>
            </div>

            <div class="kalender-judul">
                {{ $namaBulan }}
            </div>

            <table class="tabel-kalender">
                <thead>
                    <tr>
                        <th class="hari-minggu">Minggu</th>
                        <th>Senin</th>
                        <th>Selasa</th>
                        <th>Rabu</th>
                        <th>Kamis</th>
                        <th>Jumat</th>
                        <th>Sabtu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @for($i = 0; $i < $hariPertama; $i++)
                            <td class="sel-kosong"></td>
                        @endfor

                        @for($hari = 1; $hari <= $jumlahHari; $hari++)
                            @php
                                $tanggalObj = $awalBulan->copy()->day($hari);
                                $kunciTanggal = $tanggalObj->format('Y-m-d');
                                $absensi = $absensiPerTanggal->get($kunciTanggal);

                                $statusRaw = strtolower($absensi->status ?? '');
                                $statusClass = match ($statusRaw) {
                                    'hadir' => 'kal-hadir',
                                    'izin' => 'kal-izin',
                                    'sakit' => 'kal-sakit',
                                    'alpa', 'alpha' => 'kal-alpa',
                                    default => '',
                                };

                                $isMinggu = $tanggalObj->dayOfWeek === 0;
                            @endphp

                            <td class="{{ $isMinggu ? 'kolom-minggu' : '' }}">
                                <span class="tanggal-bulat {{ $statusClass }}">
                                    {{ $hari }}
                                </span>
                            </td>

                            @if(($hariPertama + $hari) % 7 === 0 && $hari < $jumlahHari)
                                </tr><tr>
                            @endif
                        @endfor

                        @for($i = 0; $i < $sisaSel; $i++)
                            <td class="sel-kosong"></td>
                        @endfor
                    </tr>
                </tbody>
            </table>

            <div class="catatan-pojok-wrapper">
                <div class="catatan-pojok">
                    <span class="catatan-item"><span class="dot dot-hadir"></span> Hadir</span>
                    <span class="catatan-item"><span class="dot dot-izin"></span> Izin</span>
                    <span class="catatan-item"><span class="dot dot-sakit"></span> Sakit</span>
                    <span class="catatan-item"><span class="dot dot-alpa"></span> Alpha</span>
                </div>
            </div>
        </div>

    </div>

@endsection