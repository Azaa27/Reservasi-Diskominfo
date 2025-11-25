@extends('admin.layouts.app')

@section('title', 'Tambah Peminjaman')

@push('styles')
<style>
    body {
        background: #eef1f7;
    }

    .card {
        border-radius: 18px;
        border: none;
        overflow: hidden;
        box-shadow: 0px 10px 28px rgba(0, 0, 0, 0.06);
    }

    .card-header {
        background: linear-gradient(135deg, #2f4aad, #4f6ddb);
        padding: 22px 30px;
        font-size: 22px;
        font-weight: 600;
        color: white !important;
        letter-spacing: 0.2px;
    }

    .card-body {
        padding: 35px !important;
        background: #fff;
    }

    /* Spacing antar input */
    .form-section .row {
        row-gap: 28px !important;
    }

    .form-label {
        font-weight: 600;
        font-size: 15px;
        color: #2f3542;
        margin-bottom: 8px;
    }

    .form-control,
    select {
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 15px;
        border: 1px solid #d2d8e1;
        transition: all .25s ease;
        background: #ffffff;
    }

    .form-control:focus,
    select:focus {
        border-color: #3d56c4;
        box-shadow: 0 0 0 4px rgba(61, 86, 196, 0.18);
    }

    textarea.form-control {
        min-height: 110px;
    }

    /* Tombol */
    .btn-primary {
        background-color: #3248b7;
        border: none;
        padding: 12px 28px;
        font-size: 16px;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.25s;
    }

    .btn-primary:hover {
        background-color: #283c9b;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: #e7e9ee;
        border: none;
        padding: 12px 28px;
        font-size: 16px;
        border-radius: 12px;
        font-weight: 600;
        color: #374151;
        transition: 0.25s;
    }

    .btn-secondary:hover {
        background-color: #d4d7de;
        transform: translateY(-2px);
    }

    /* Upload Dokumen */
    .file-upload-wrapper {
        position: relative;
        border: 2px dashed #c8cfe3;
        border-radius: 14px;
        padding: 25px;
        text-align: center;
        background: #fafbff;
        transition: all 0.25s ease;
        cursor: pointer;
    }

    .file-upload-wrapper:hover {
        border-color: #3d56c4;
        background: #f0f3ff;
    }

    .file-upload-wrapper input[type="file"] {
        opacity: 0;
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-upload-placeholder {
        font-size: 15px;
        color: #606b82;
        font-weight: 500;
        pointer-events: none;
    }

</style>
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header">
            <strong>Tambah Peminjaman</strong>
        </div>
        <div class="card-body form-section">
            <form action="{{ route('admin.loans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    {{-- Nomor Pinjaman --}}
                    <div class="col-md-6">
                        <label class="form-label">Nomor Peminjaman</label>
                        <input type="text" name="nomor_pinjaman" class="form-control" value="{{ $nomor_pinjaman }}"
                            readonly>
                    </div>

                    {{-- Nama Peminjam --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" class="form-control"
                            placeholder="Masukkan nama peminjam" required>
                    </div>

                    {{-- Instansi --}}
                    <div class="col-md-6">
                        <label class="form-label">Instansi</label>
                        <input type="text" name="instansi" class="form-control" placeholder="Masukkan instansi"
                            required>
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                    </div>

                    {{-- WhatsApp --}}
                    <div class="col-md-6">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>

                    {{-- Nama Barang --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="item_name" class="form-control" placeholder="Contoh: Kamera DSLR"
                            required>
                    </div>

                    {{-- Jumlah Barang --}}
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Barang</label>
                        <input type="number" name="item_quantity" class="form-control" min="1" required>
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Peminjaman</label>
                        <input type="date" name="borrow_date" class="form-control" required>
                    </div>

                    {{-- Tanggal Kembali --}}
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pengembalian</label>
                        <input type="date" name="return_date" class="form-control" required>
                    </div>

                    {{-- Keperluan --}}
                    <div class="col-12">
                        <label class="form-label">Keperluan</label>
                        <textarea name="keperluan" class="form-control" rows="3"
                            placeholder="Jelaskan tujuan peminjaman..." required></textarea>
                    </div>

                    {{-- Dokumen Upload --}}
                    <div class="col-12">
                        <label class="form-label">Upload Dokumen (PDF / JPG / PNG)</label>

                        <div class="file-upload-wrapper">
                            <input type="file" name="dokumen" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="file-upload-placeholder">
                                Klik untuk memilih file atau seret ke sini
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
