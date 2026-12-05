@extends('layouts.Frontend.guru')

@section('title', 'Pengelolaan Nilai')

@section('page-heading', 'Pengelolaan Nilai')

@push('styles')
<style>
    .alert-success {
        background: #E8F5E9;
        border-left: 4px solid #2E7D32;
        padding: 14px 20px;
        border-radius: 10px;
        color: #2E7D32;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        border: 1px solid #e1e5eb;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
        border-left: 4px solid #b30000;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card.green { border-left-color: #2E7D32; }
    .stat-card.orange { border-left-color: #E65100; }
    .stat-card span { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-card h3 { margin: 6px 0 0; font-size: 26px; color: #333; font-weight: 800; }
    .stat-icon { width: 42px; height: 42px; background: #FFF5F5; color: #b30000; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 18px; }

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

    .filter-select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 13px;
        color: #444;
        cursor: pointer;
        background: #fff;
    }

    .table-responsive-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .custom-table { width: 100%; border-collapse: collapse; }
    .custom-table th { background: #FFF5F5; color: #b30000; font-size: 11px; padding: 14px 12px; text-align: left; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }
    .custom-table td { padding: 14px 12px; font-size: 13px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
    .custom-table tr:hover { background: #fafafa; }

    .input-nilai { width: 65px; padding: 6px 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; text-align: center; font-weight: 600; color: #333; }
    .input-nilai:focus { outline: none; border-color: #b30000; background: #FFF5F5; }

    .badge-predikat { display: inline-block; width: 26px; height: 26px; line-height: 26px; text-align: center; border-radius: 6px; font-weight: 800; font-size: 12px; }
    .pred-A { background: #E8F5E9; color: #2E7D32; }
    .pred-B { background: #E3F2FD; color: #1565C0; }
    .pred-C { background: #FFF8E1; color: #F57F17; }
    .pred-D { background: #FFEBEE; color: #C62828; }

    .badge-tuntas { background: #E8F5E9; color: #2E7D32; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
    .badge-remedial { background: #FFEBEE; color: #C62828; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }

    .btn-simpan { background: #d32f2f; color: white; border: none; padding: 10px 22px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; }
    .btn-simpan:hover { background: #b30000; }

    .bobot-info { font-size: 12px; color: #777; margin-top: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
</style>
@endpush

@section('content')
@if (session('success'))
    <div class="alert-success">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

{{-- RINGKASAN NILAI --}}
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <span>Rata-rata Kelas</span>
            <h3 style="color:#b30000;">{{ $rataRata }}</h3>
        </div>
        <div class="stat-icon"><i class="fa fa-bar-chart"></i></div>
    </div>
    <div class="stat-card green">
        <div>
            <span>Siswa Tuntas (&ge; {{ $kkm }})</span>
            <h3 style="color:#2E7D32;">{{ $jumlahTuntas }}</h3>
        </div>
        <div class="stat-icon" style="background:#E8F5E9; color:#2E7D32;"><i class="fa fa-check"></i></div>
    </div>
    <div class="stat-card orange">
        <div>
            <span>Perlu Remedial (&lt; {{ $kkm }})</span>
            <h3 style="color:#E65100;">{{ $jumlahRemedial }}</h3>
        </div>
        <div class="stat-icon" style="background:#FFF3E0; color:#E65100;"><i class="fa fa-exclamation-triangle"></i></div>
    </div>
</div>

{{-- KARTU TABEL INPUT NILAI --}}
<div class="table-card">
    <div class="table-header">
        <h3><i class="fa fa-line-chart"></i> Daftar Nilai — {{ $kelasDipilih }} ({{ $mapelDipilih }})</h3>

        {{-- Filter Kelas, Mapel, Semester & Tahun Ajaran --}}
        <form method="GET" action="{{ route('guru.nilai') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
            <select name="kelas" class="filter-select" onchange="this.form.submit()">
                <option value="Semua" {{ $kelasDipilih === 'Semua' ? 'selected' : '' }}>Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}" {{ $kelasDipilih === $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                @endforeach
            </select>

            <select name="mapel" class="filter-select" onchange="this.form.submit()">
                @foreach($daftarMapel as $m)
                    <option value="{{ $m }}" {{ $mapelDipilih === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>

            <select name="semester" class="filter-select" onchange="this.form.submit()">
                <option value="Ganjil" {{ ($semesterDipilih ?? 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ ($semesterDipilih ?? 'Ganjil') === 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>

            <select name="tahun_ajaran" class="filter-select" onchange="this.form.submit()">
                <option value="2026/2027" {{ ($tahunAjaran ?? '2026/2027') === '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                <option value="2025/2026" {{ ($tahunAjaran ?? '2026/2027') === '2025/2026' ? 'selected' : '' }}>2025/2026</option>
            </select>
        </form>
    </div>

    <form action="{{ route('guru.nilai.simpan') }}" method="POST">
        @csrf
        <input type="hidden" name="kelas" value="{{ $kelasDipilih }}">
        <input type="hidden" name="mapel" value="{{ $mapelDipilih }}">
        <input type="hidden" name="semester" value="{{ $semesterDipilih ?? 'Ganjil' }}">
        <input type="hidden" name="tahun_ajaran" value="{{ $tahunAjaran ?? '2026/2027' }}">

        <div class="table-responsive-wrap">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA SISWA</th>
                        <th title="Pertimbangan deskripsi capaian kompetensi (tidak masuk rumus NA)">FORMATIF</th>
                        <th title="Rata-rata Sumatif Lingkup Materi">RATA-RATA SLM</th>
                        <th title="Sumatif Akhir Semester">SAS</th>
                        <th title="Pembulatan((Rata-rata SLM + SAS) / 2)">NILAI AKHIR (NA)</th>
                        <th>DESKRIPSI CAPAIAN</th>
                        <th>PREDIKAT</th>
                        <th>STATUS</th>
                        <th style="text-align:center;">EDIT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarNilai as $index => $siswa)
                    <tr class="row-nilai">
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight:bold; color:#333;">
                            {{ $siswa['nama'] }}
                            <div style="font-size:11px; font-weight:500; color:#888;">Kelas {{ $siswa['kelas'] }}</div>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="nilai_formatif[{{ $siswa['id_user'] }}]" value="{{ $siswa['formatif'] }}" min="0" max="100" class="input-nilai input-formatif">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="nilai_slm[{{ $siswa['id_user'] }}]" value="{{ $siswa['slm'] }}" min="0" max="100" class="input-nilai input-slm" oninput="hitungNilaiAkhir(this)" required>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="nilai_sas[{{ $siswa['id_user'] }}]" value="{{ $siswa['sas'] }}" min="0" max="100" class="input-nilai input-sas" oninput="hitungNilaiAkhir(this)" required>
                        </td>
                        <td>
                            <strong class="nilai-akhir-text" style="color:#b30000; font-size:15px;">{{ (int) round($siswa['akhir']) }}</strong>
                        </td>
                        <td>
                            <input type="text" name="catatan[{{ $siswa['id_user'] }}]" value="{{ $siswa['catatan'] }}" placeholder="Deskripsi capaian kompetensi..." style="padding:6px 10px; border:1px solid #ddd; border-radius:6px; font-size:12px; width:100%;">
                        </td>
                        <td>
                            <span class="badge-predikat pred-{{ $siswa['predikat'] }}">{{ $siswa['predikat'] }}</span>
                        </td>
                        <td>
                            @if ($siswa['tuntas'])
                                <span class="badge-tuntas badge-status">Tuntas</span>
                            @else
                                <span class="badge-remedial badge-status">Remedial</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <button type="button"
                                onclick="bukaModalEdit('{{ $siswa['id_user'] }}', '{{ addslashes($siswa['nama']) }}', '{{ $siswa['formatif'] }}', '{{ $siswa['slm'] }}', '{{ $siswa['sas'] }}', '{{ addslashes($siswa['catatan']) }}')"
                                style="background:#1565C0; color:#fff; border:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap;">
                                <i class="fa fa-pencil"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" style="text-align:center; color:#888; padding:20px;">Belum ada siswa di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bobot-info">
            <span>* Rumus e-Rapor Kurikulum Merdeka: <strong>NA = Pembulatan((Rata-rata SLM + SAS) / 2)</strong>. Nilai Formatif menjadi bahan pertimbangan deskripsi capaian kompetensi (tidak dihitung ke NA) | KKM: <strong>{{ $kkm }}</strong></span>
            <button type="submit" class="btn-simpan">
                <i class="fa fa-save"></i> Simpan Perubahan Nilai
            </button>
        </div>
    </form>
</div>

{{-- MODAL EDIT NILAI PER SISWA --}}
<div id="modalEditNilai" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1100; justify-content:center; align-items:center;">
    <div style="background:#fff; width:90%; max-width:460px; border-radius:12px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid #eee; padding-bottom:10px;">
            <h3 style="margin:0; font-size:16px; color:#b30000;"><i class="fa fa-pencil"></i> Edit Nilai Siswa (e-Rapor)</h3>
            <button type="button" onclick="tutupModalEdit()" style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">&times;</button>
        </div>

        <form action="{{ route('guru.nilai.simpan') }}" method="POST">
            @csrf
            <input type="hidden" name="kelas" value="{{ $kelasDipilih }}">
            <input type="hidden" name="mapel" value="{{ $mapelDipilih }}">
            <input type="hidden" name="semester" value="{{ $semesterDipilih ?? 'Ganjil' }}">
            <input type="hidden" name="tahun_ajaran" value="{{ $tahunAjaran ?? '2026/2027' }}">

            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Nama Siswa</label>
                <input type="text" id="modal_nama_siswa" readonly style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px; background:#f5f5f5; font-weight:600; color:#333;">
            </div>

            <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Formatif (Ref.)</label>
                    <input type="number" step="0.01" min="0" max="100" id="modal_formatif" style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Rata-rata SLM</label>
                    <input type="number" step="0.01" min="0" max="100" id="modal_slm" oninput="hitungModalAkhir()" required style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Nilai SAS</label>
                    <input type="number" step="0.01" min="0" max="100" id="modal_sas" oninput="hitungModalAkhir()" required style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px;">
                </div>
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Nilai Akhir — Pembulatan((SLM + SAS) / 2)</label>
                <input type="text" id="modal_akhir" readonly style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px; background:#FFF5F5; font-weight:800; color:#b30000;">
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#555; margin-bottom:4px;">Deskripsi Capaian Kompetensi (Opsional)</label>
                <input type="text" id="modal_catatan" placeholder="Susun deskripsi capaian kompetensi berdasarkan formatif..." style="width:100%; box-sizing:border-box; padding:8px 10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="tutupModalEdit()" style="background:#eee; color:#444; border:none; padding:9px 16px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer;">Batal</button>
                <button type="submit" style="background:#d32f2f; color:#fff; border:none; padding:9px 18px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer;">
                    <i class="fa fa-save"></i> Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function hitungNilaiAkhir(inputEl) {
        const row = inputEl.closest('.row-nilai');
        if (!row) return;

        const slm = Math.min(100, Math.max(0, parseFloat(row.querySelector('.input-slm').value) || 0));
        const sas = Math.min(100, Math.max(0, parseFloat(row.querySelector('.input-sas').value) || 0));

        const akhir = Math.round((slm + sas) / 2);
        row.querySelector('.nilai-akhir-text').textContent = akhir;

        const badgePredikat = row.querySelector('.badge-predikat');
        let predikat = 'D';
        if (akhir >= 90) predikat = 'A';
        else if (akhir >= 80) predikat = 'B';
        else if (akhir >= 70) predikat = 'C';

        badgePredikat.textContent = predikat;
        badgePredikat.className = 'badge-predikat pred-' + predikat;

        const badgeStatus = row.querySelector('.badge-status');
        if (akhir >= {{ $kkm }}) {
            badgeStatus.textContent = 'Tuntas';
            badgeStatus.className = 'badge-tuntas badge-status';
        } else {
            badgeStatus.textContent = 'Remedial';
            badgeStatus.className = 'badge-remedial badge-status';
        }
    }

    function hitungModalAkhir() {
        const slm = Math.min(100, Math.max(0, parseFloat(document.getElementById('modal_slm').value) || 0));
        const sas = Math.min(100, Math.max(0, parseFloat(document.getElementById('modal_sas').value) || 0));
        const akhir = Math.round((slm + sas) / 2);
        document.getElementById('modal_akhir').value = akhir;
    }

    function bukaModalEdit(idSiswa, namaSiswa, formatif, slm, sas, catatan) {
        document.getElementById('modal_nama_siswa').value = namaSiswa;

        const inputFormatif = document.getElementById('modal_formatif');
        const inputSlm = document.getElementById('modal_slm');
        const inputSas = document.getElementById('modal_sas');
        const inputCatatan = document.getElementById('modal_catatan');

        inputFormatif.name = 'nilai_formatif[' + idSiswa + ']';
        inputSlm.name = 'nilai_slm[' + idSiswa + ']';
        inputSas.name = 'nilai_sas[' + idSiswa + ']';
        inputCatatan.name = 'catatan[' + idSiswa + ']';

        inputFormatif.value = formatif;
        inputSlm.value = slm;
        inputSas.value = sas;
        inputCatatan.value = catatan;

        hitungModalAkhir();
        document.getElementById('modalEditNilai').style.display = 'flex';
    }

    function tutupModalEdit() {
        document.getElementById('modalEditNilai').style.display = 'none';
    }
</script>
@endpush
