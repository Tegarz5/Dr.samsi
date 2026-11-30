@extends('layouts.Frontend.murid')

@section('title', 'Ulasan Guru')

@section('page-heading', 'Ulasan Guru')

@push('styles')
<style>
    /* ANIMASI */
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

    .ulasan-header {
        margin-bottom: 25px;
        animation: slideDown .6s ease both;
    }

    .ulasan-header h2 {
        color: #a66a00;
        font-weight: 800;
    }

    .ulasan-header p {
        color: #6b7280;
        font-size: 14px;
    }

    /* INFORMASI */
    .ulasan-info {
        background: #fff8e8;
        border: 1px solid #f5dfaa;
        border-radius: 12px;
        padding: 17px 20px;
        margin-bottom: 25px;
        color: #805600;
        animation: slideUp .6s ease .1s both;
    }

    .ulasan-info i {
        margin-right: 8px;
        color: #d18a00;
    }

    /* DAFTAR GURU */
    .guru-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .guru-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eee;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        overflow: hidden;
        transition: .3s ease;
        animation: slideUp .6s ease both;
    }

    .guru-card:nth-child(1) { animation-delay: .15s; }
    .guru-card:nth-child(2) { animation-delay: .25s; }
    .guru-card:nth-child(3) { animation-delay: .35s; }
    .guru-card:nth-child(4) { animation-delay: .45s; }
    .guru-card:nth-child(5) { animation-delay: .55s; }
    .guru-card:nth-child(6) { animation-delay: .65s; }

    .guru-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 10px 25px rgba(166,106,0,.12);
        border-color: #f0d49a;
    }

    .guru-card-top {
        height: 85px;
        background: linear-gradient(135deg, #a66a00, #e5ad3c);
    }

    .guru-profile {
        text-align: center;
        padding: 0 20px 20px;
        margin-top: -48px;
    }

    .guru-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 5px solid #fff;
        object-fit: cover;
        background: #fff1cf;
        box-shadow: 0 3px 10px rgba(0,0,0,.10);
    }

    .guru-inisial {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 5px solid #fff;
        background: #fff1cf;
        color: #a66a00;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-size: 32px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(0,0,0,.10);
    }

    .guru-profile h4 {
        color: #263247;
        font-size: 17px;
        font-weight: 800;
        margin: 13px 0 5px;
    }

    .guru-mapel {
        color: #a66a00;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .guru-deskripsi {
        color: #777;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
    }

    .btn-ulasan {
        display: block;
        width: 100%;
        margin-top: 16px;
        padding: 11px;
        border: none;
        border-radius: 8px;
        background: #a66a00;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
        transition: .3s ease;
        cursor: pointer;
    }

    .btn-ulasan:hover {
        background: #805000;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(166,106,0,.2);
    }

    /* MODAL FORM */
    .modal-ulasan {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(0,0,0,.55);
        padding: 20px;
        align-items: center;
        justify-content: center;
        animation: fadeIn .3s ease;
    }

    .modal-ulasan.active {
        display: flex;
    }

    .modal-content-ulasan {
        background: #fff;
        width: 100%;
        max-width: 550px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 15px;
        padding: 25px;
        animation: slideUp .35s ease;
    }

    .modal-header-ulasan {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .modal-header-ulasan h4 {
        color: #a66a00;
        font-weight: 800;
        margin: 0;
    }

    .btn-close-modal {
        border: none;
        background: #f3f4f6;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        color: #555;
    }

    .form-ulasan label {
        font-size: 14px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-ulasan .form-group {
        margin-bottom: 18px;
    }

    .form-ulasan .form-control {
        border-radius: 8px;
        min-height: 43px;
        border: 1px solid #ddd;
        box-shadow: none;
    }

    .form-ulasan textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-ulasan .form-control:focus {
        border-color: #d49a2c;
        box-shadow: 0 0 0 3px rgba(166,106,0,.1);
    }

    .rating-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .rating-stars input {
        display: none;
    }

    .rating-stars label {
        font-size: 30px;
        color: #ddd;
        cursor: pointer;
        transition: .2s;
    }

    .rating-stars label:hover,
    .rating-stars label:hover ~ label,
    .rating-stars input:checked ~ label {
        color: #f1b82d;
    }

    .rating-text {
        color: #a66a00;
        font-size: 13px;
        margin-top: 5px;
    }

    .btn-kirim {
        width: 100%;
        border: none;
        padding: 12px;
        border-radius: 8px;
        background: #a66a00;
        color: #fff;
        font-weight: 700;
        transition: .3s;
        cursor: pointer;
    }

    .btn-kirim:hover {
        background: #805000;
        transform: translateY(-2px);
    }

    /* NOTIFIKASI */
    .notifikasi-ulasan {
        display: none;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        animation: slideDown .4s ease;
    }

    .notifikasi-ulasan.success {
        display: block;
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .btn-kembali {
        display: inline-block;
        margin-top: 25px;
        padding: 11px 18px;
        background: #a66a00;
        color: #fff;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s ease;
        animation: slideUp .6s ease .8s both;
    }

    .btn-kembali:hover {
        background: #805000;
        color: #fff;
        text-decoration: none;
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(166,106,0,.25);
    }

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
        .ulasan-header,
        .ulasan-info,
        .guru-card,
        .modal-content-ulasan,
        .btn-kembali {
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

{{-- HEADER --}}
<div class="ulasan-header">
    <h2>
        <i class="fa fa-comments"></i>
        Ulasan Guru
    </h2>

    <p>
        Berikan penilaian dan masukan terhadap guru yang mengajar kamu.
    </p>
</div>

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
    Pilih guru yang ingin kamu beri ulasan. Sampaikan pendapat dengan
    sopan dan gunakan bahasa yang baik.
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
        document.getElementById('guruId').value = id;
        document.getElementById('namaGuru').value = nama;
        document.getElementById('mapelGuru').value = mapel;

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