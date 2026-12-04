@extends('layouts.Admin.app')

@section('title', 'Pengumuman Sekolah')
@section('page-title', 'Pengumuman Sekolah')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-bullhorn" style="color:#CC0000; margin-right:8px;"></i>Pengumuman Sekolah</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Pengumuman
        </div>
    </div>
    <div style="font-size:13px; color:#888;">
        Total: <strong style="color:#CC0000;">{{ $daftarPengumuman->count() }}</strong> Pengumuman
    </div>
</div>

<div class="row">
    {{-- Kiri: Buat Pengumuman --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-plus-circle"></i> Buat Pengumuman</h4>

            <form action="{{ route('admin.pengumuman.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Judul *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                           class="form-control" placeholder="Contoh: Pembagian Rapor Semester Ganjil"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                           class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Target Pembaca *</label>
                    <select name="target" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="semua" {{ old('target') === 'semua' ? 'selected' : '' }}>Semua (Guru &amp; Murid)</option>
                        <option value="guru" {{ old('target') === 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="murid" {{ old('target') === 'murid' ? 'selected' : '' }}>Murid</option>
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Isi Pengumuman *</label>
                    <textarea name="isi" rows="4" required class="form-control" placeholder="Tuliskan isi pengumuman secara lengkap..."
                              style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('isi') }}</textarea>
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-paper-plane"></i> Publikasikan
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Pengumuman --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-list"></i> Daftar Pengumuman</h4>

            @forelse($daftarPengumuman as $item)
                @php
                    $targetBg  = $item->target === 'semua' ? '#FFF5F5' : ($item->target === 'guru' ? '#FFF8E1' : '#e8f5e9');
                    $targetTxt = $item->target === 'semua' ? '#CC0000' : ($item->target === 'guru' ? '#8B0000' : '#2e7d32');
                @endphp
                <div style="padding:16px 0; border-bottom:1px solid #F2F2F2; display:flex; justify-content:space-between; align-items:flex-start; gap:16px;">
                    <div style="flex:1;">
                        <div style="font-size:15px; font-weight:800; color:#1a1a1a; margin-bottom:4px;">
                            {{ $item->judul }}
                        </div>
                        <div style="font-size:12px; color:#888; margin-bottom:8px;">
                            {{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}
                            &bull; Target:
                            <span style="background:{{ $targetBg }}; color:{{ $targetTxt }}; padding:2px 9px; border-radius:10px; font-size:11px; font-weight:700;">
                                {{ $item->target }}
                            </span>
                        </div>
                        <div style="font-size:13px; color:#444; line-height:1.55;">
                            {{ $item->isi }}
                        </div>
                    </div>

                    <div style="display:flex; gap:6px; flex-shrink:0;">
                        <button type="button"
                                onclick="bukaModalEditPengumuman(this)"
                                data-id="{{ $item->id }}"
                                data-judul="{{ $item->judul }}"
                                data-tanggal="{{ $item->tanggal ? $item->tanggal->format('Y-m-d') : date('Y-m-d') }}"
                                data-target="{{ $item->target }}"
                                data-isi="{{ $item->isi }}"
                                class="btn-admin-secondary" style="padding:5px 10px; font-size:11px; border-radius:6px;">
                            <i class="fa fa-pencil"></i> Edit
                        </button>
                        <button type="button"
                                data-id="{{ $item->id }}"
                                data-judul="{{ $item->judul }}"
                                onclick="hapusPengumuman(this.dataset.id, this.dataset.judul)"
                                class="btn-admin-secondary" style="padding:5px 10px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div style="text-align:center; padding:36px 14px; color:#999;">
                    <i class="fa fa-bullhorn" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                    Belum ada pengumuman yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusPengumuman" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Pengumuman --}}
<div id="modalEditPengumuman" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:520px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Pengumuman
            </h4>
            <button type="button" onclick="document.getElementById('modalEditPengumuman').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditPengumuman" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Judul *</label>
                <input type="text" name="judul" id="editPengumumanJudul" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tanggal *</label>
                    <input type="date" name="tanggal" id="editPengumumanTanggal" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Target Pembaca *</label>
                    <select name="target" id="editPengumumanTarget" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="semua">Semua (Guru &amp; Murid)</option>
                        <option value="guru">Guru</option>
                        <option value="murid">Murid</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Isi Pengumuman *</label>
                <textarea name="isi" id="editPengumumanIsi" rows="4" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditPengumuman').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalEditPengumuman(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditPengumuman').action = '{{ url("/admin/pengumuman") }}/' + id;
        document.getElementById('editPengumumanJudul').value = btn.getAttribute('data-judul') || '';
        document.getElementById('editPengumumanTanggal').value = btn.getAttribute('data-tanggal') || '';
        document.getElementById('editPengumumanTarget').value = btn.getAttribute('data-target') || 'semua';
        document.getElementById('editPengumumanIsi').value = btn.getAttribute('data-isi') || '';
        document.getElementById('modalEditPengumuman').style.display = 'flex';
    }

    function hapusPengumuman(id, judul) {
        showAdminConfirm({
            title: 'Hapus Pengumuman',
            message: 'Yakin ingin menghapus pengumuman "' + judul + '"?',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusPengumuman');
                form.action = '{{ url("/admin/pengumuman") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
