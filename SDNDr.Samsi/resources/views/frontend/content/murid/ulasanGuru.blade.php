@extends('layouts.Frontend.murid')

@section('title', 'Ulasan Guru')

@section('page-heading', 'Ulasan Guru')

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
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================================
       BANNER INFORMASI
    ========================================= */
    .ulasan-info {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-left: 4px solid #d97706;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 26px;
        color: #92400e;
        font-size: 13.5px;
        line-height: 1.5;
        box-shadow: 0 3px 10px rgba(217, 119, 6, 0.06);
        animation: slideDown 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .ulasan-info i {
        font-size: 18px;
        color: #d97706;
        flex-shrink: 0;
    }

    /* =========================================
       DAFTAR GURU (GRID & CARD)
    ========================================= */
    .guru-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .guru-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eceff4;
        padding: 0 !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.35s ease;
        animation: slideUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .guru-card:nth-child(1) { animation-delay: .10s; }
    .guru-card:nth-child(2) { animation-delay: .18s; }
    .guru-card:nth-child(3) { animation-delay: .26s; }
    .guru-card:nth-child(4) { animation-delay: .34s; }
    .guru-card:nth-child(5) { animation-delay: .42s; }
    .guru-card:nth-child(6) { animation-delay: .50s; }

    .guru-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 14px 28px rgba(166, 106, 0, 0.14);
        border-color: #f3d28c;
    }

    .guru-card-top {
        height: 92px;
        width: 100%;
        background: linear-gradient(135deg, #9a6000 0%, #c9850c 55%, #ebb543 100%);
        position: relative;
    }

    .guru-profile {
        text-align: center;
        padding: 0 22px 24px;
        margin-top: -48px;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
        z-index: 2;
    }

    .guru-photo {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 5px solid #ffffff;
        object-fit: cover;
        background: #fef3c7;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
        transition: transform 0.35s ease;
    }

    .guru-inisial {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 5px solid #ffffff;
        background: linear-gradient(145deg, #fffbeb, #fde68a);
        color: #9a6000;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-size: 32px;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
        transition: transform 0.35s ease;
    }

    .guru-card:hover .guru-photo,
    .guru-card:hover .guru-inisial {
        transform: scale(1.06);
    }

    .guru-profile h4 {
        color: #1e293b;
        font-size: 17px;
        font-weight: 800;
        margin: 14px 0 8px;
        line-height: 1.3;
    }

    .guru-mapel {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .guru-deskripsi {
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
        margin: 0 0 18px;
        flex: 1;
    }

    .btn-ulasan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 16px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #a66a00, #c4810b);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-ulasan:hover {
        background: linear-gradient(135deg, #875400, #a66a00);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(166, 106, 0, 0.25);
    }

    /* =========================================
       MODAL FORM ULASAN
    ========================================= */
    .modal-ulasan {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        padding: 20px;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.25s ease;
    }

    .modal-ulasan.active {
        display: flex;
    }

    .modal-content-ulasan {
        background: #ffffff;
        width: 100%;
        max-width: 520px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
        animation: slideUp 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .modal-header-ulasan {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 14px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .modal-header-ulasan h4 {
        color: #a66a00;
        font-size: 18px;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-close-modal {
        border: none;
        background: #f1f5f9;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
        color: #64748b;
        transition: 0.2s ease;
    }

    .btn-close-modal:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .form-ulasan label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 7px;
    }

    .form-ulasan .form-group {
        margin-bottom: 16px;
    }

    .form-ulasan .form-control {
        width: 100%;
        padding: 10px 13px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
        color: #1e293b;
        background: #ffffff;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-ulasan .form-control[readonly] {
        background: #f8fafc;
        color: #475569;
    }

    .form-ulasan textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    .form-ulasan .form-control:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14);
    }

    .rating-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 6px;
    }

    .rating-stars input {
        display: none;
    }

    .rating-stars label {
        font-size: 32px;
        color: #e2e8f0;
        cursor: pointer;
        margin: 0;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .rating-stars label:hover,
    .rating-stars label:hover ~ label,
    .rating-stars input:checked ~ label {
        color: #f59e0b;
    }

    .rating-stars label:hover {
        transform: scale(1.12);
    }

    .rating-text {
        color: #a66a00;
        font-size: 12.5px;
        font-weight: 600;
        margin-top: 6px;
    }

    .btn-kirim {
        width: 100%;
        border: none;
        padding: 12px;
        border-radius: 10px;
        background: linear-gradient(135deg, #a66a00, #c4810b);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        transition: 0.3s ease;
        cursor: pointer;
    }

    .btn-kirim:hover {
        background: linear-gradient(135deg, #875400, #a66a00);
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(166, 106, 0, 0.25);
    }

    /* =========================================
       NOTIFIKASI
    ========================================= */
    .notifikasi-ulasan {
        display: none;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
        animation: slideDown 0.4s ease;
    }

    .notifikasi-ulasan.success {
        display: block;
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */
    @media(max-width: 992px) {
        .guru-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .guru-grid {
            grid-template-columns: 1fr;
        }

        .modal-content-ulasan {
            padding: 20px;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        .ulasan-info,
        .guru-card,
        .modal-content-ulasan {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

@php
    $dataGuru = $dataGuru ?? [];
@endphp

{{-- NOTIFIKASI --}}
@if (session('success'))
    <div id="notifikasiUlasan" class="notifikasi-ulasan success" style="display:block;">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@elseif ($errors->any())
    <div id="notifikasiUlasan" class="notifikasi-ulasan" style="display:block; background:#fdecec; border:1px solid #f5b5b5; color:#a10000;">
        <i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
@else
    <div id="notifikasiUlasan" class="notifikasi-ulasan"></div>
@endif

{{-- INFORMASI --}}
<div class="ulasan-info">
    <i class="fa fa-info-circle"></i>
    <span>
        Pilih guru yang ingin kamu beri ulasan. Sampaikan pendapat dengan
        sopan dan gunakan bahasa yang baik.
    </span>
</div>

{{-- DAFTAR PROFIL GURU --}}
<div class="guru-grid">

    @foreach ($dataGuru as $guru)
        <div class="guru-card">

            <div class="guru-card-top"></div>

            <div class="guru-profile">

                @if ($guru['foto'])
                    <img
                        src="{{ asset($guru['foto']) }}"
                        alt="{{ $guru['nama'] }}"
                        class="guru-photo"
                    >
                @else
                    <div class="guru-inisial">
                        {{ strtoupper(substr($guru['nama'], 0, 1)) }}
                    </div>
                @endif

                <h4>{{ $guru['nama'] }}</h4>

                <div class="guru-mapel">
                    <i class="fa fa-book"></i>
                    {{ $guru['mapel'] }}
                </div>

                <p class="guru-deskripsi">
                    {{ $guru['deskripsi'] }}
                </p>

                <button
                    type="button"
                    class="btn-ulasan"
                    onclick="bukaFormUlasan(
                        {{ $guru['id'] }},
                        @js($guru['nama']),
                        @js($guru['mapel'])
                    )"
                >
                    <i class="fa fa-pencil"></i>
                    Beri Ulasan
                </button>

            </div>
        </div>
    @endforeach

</div>

{{-- MODAL FORM ULASAN --}}
<div class="modal-ulasan" id="modalUlasan">

    <div class="modal-content-ulasan">

        <div class="modal-header-ulasan">
            <h4>
                <i class="fa fa-commenting"></i>
                Form Ulasan Guru
            </h4>

            <button
                type="button"
                class="btn-close-modal"
                onclick="tutupFormUlasan()"
            >
                &times;
            </button>
        </div>

        <form id="formUlasan" action="{{ route('murid.ulasan.store') }}" method="POST" class="form-ulasan">
            @csrf
            <input type="hidden" id="guruId" name="id_guru_dinilai">

            <div class="form-group">
                <label>Nama Guru</label>
                <input
                    type="text"
                    id="namaGuru"
                    class="form-control"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Mata Pelajaran</label>
                <input
                    type="text"
                    id="mapelGuru"
                    class="form-control"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Penilaian Guru</label>

                <div class="rating-stars">
                    <input type="radio" name="rating" id="bintang5" value="5" required>
                    <label for="bintang5">&#9733;</label>

                    <input type="radio" name="rating" id="bintang4" value="4">
                    <label for="bintang4">&#9733;</label>

                    <input type="radio" name="rating" id="bintang3" value="3">
                    <label for="bintang3">&#9733;</label>

                    <input type="radio" name="rating" id="bintang2" value="2">
                    <label for="bintang2">&#9733;</label>

                    <input type="radio" name="rating" id="bintang1" value="1">
                    <label for="bintang1">&#9733;</label>
                </div>

                <div class="rating-text" id="ratingText">
                    Pilih penilaian bintang 1 sampai 5.
                </div>
            </div>

            <div class="form-group">
                <label>Ulasan atau Masukan</label>

                <textarea
                    id="isiUlasan"
                    name="isi_ulasan"
                    class="form-control"
                    rows="5"
                    placeholder="Tuliskan pendapat atau masukan kamu mengenai pembelajaran guru..."
                    required
                    minlength="5"
                    maxlength="1000"
                ></textarea>
            </div>

            <button type="submit" class="btn-kirim">
                <i class="fa fa-paper-plane"></i>
                Kirim Ulasan
            </button>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // MEMBUKA FORM ULASAN
    function bukaFormUlasan(id, nama, mapel) {
        document.getElementById('formUlasan').reset();

        document.getElementById('guruId').value = id;
        document.getElementById('namaGuru').value = nama;
        document.getElementById('mapelGuru').value = mapel;

        document.getElementById('ratingText').textContent =
            'Pilih penilaian bintang 1 sampai 5.';

        document.getElementById('modalUlasan').classList.add('active');
    }

    // MENUTUP FORM ULASAN
    function tutupFormUlasan() {
        document.getElementById('modalUlasan').classList.remove('active');
    }

    // TEKS PENILAIAN BINTANG
    document.querySelectorAll('input[name="rating"]').forEach(function(input) {
        input.addEventListener('change', function() {
            const teks = {
                1: 'Sangat Kurang',
                2: 'Kurang',
                3: 'Cukup',
                4: 'Baik',
                5: 'Sangat Baik'
            };

            document.getElementById('ratingText').textContent =
                teks[this.value];
        });
    });

    // VALIDASI SEBELUM KIRIM KE DATABASE
    document.getElementById('formUlasan').addEventListener('submit', function(e) {
        const rating = document.querySelector('input[name="rating"]:checked');
        const isi = document.getElementById('isiUlasan').value.trim();

        if (!rating) {
            e.preventDefault();
            alert('Silakan pilih penilaian terlebih dahulu.');
            return;
        }

        if (isi.length < 5) {
            e.preventDefault();
            alert('Ulasan minimal 5 karakter.');
            return;
        }
    });

    // TUTUP MODAL JIKA AREA LUAR DIKLIK
    document.getElementById('modalUlasan').addEventListener('click', function(e) {
        if (e.target === this) {
            tutupFormUlasan();
        }
    });

    // TUTUP MODAL DENGAN TOMBOL ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupFormUlasan();
        }
    });
</script>
@endpush