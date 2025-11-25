@extends('admin.layouts.app')

@section('title', 'Create New Reservation')

@section('content')

<style>
    /* Container utama */
    .surat-dina {
        margin-top: 20px;
    }

    /* Label */
    .surat-dina label {
        font-weight: 600;
        color: #334eac;
        display: block;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    /* Custom upload box */
    .surat-dina input[type="file"] {
        display: none;
        /* sembunyikan default file input */
    }

    .surat-dina .upload-box {
        border: 2px dashed #334eac;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        background: linear-gradient(135deg, #f8f9ff, #eef2ff);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .surat-dina .upload-box:hover {
        background: #e4e9ff;
        border-color: #223b88;
        transform: scale(1.02);
    }

    /* Ikon upload */
    .surat-dina .upload-box::before {
        content: "";
        display: none;
    }

    /* Tambahkan styling khusus ikon */
    .surat-dina .upload-icon {
        width: 30px;
        height: 30px;
        margin: 0 auto 10px auto;
        display: block;
    }


    /* Text hint */
    .surat-dina .upload-text {
        font-size: 0.95rem;
        color: #555;
    }

    .surat-dina small {
        display: block;
        margin-top: 8px;
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* File name preview */
    .surat-dina .file-name {
        margin-top: 12px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #334eac;
    }

    /* Error state */
    .surat-dina .is-invalid+.upload-box {
        border-color: #e3342f !important;
        background: #fff5f5 !important;
    }

    .surat-dina .invalid-feedback {
        color: #e3342f;
        font-size: 0.85rem;
        margin-top: 5px;
    }
</style>

<!-- Page Heading -->
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background: #334eac">
        <h6 class="m-0 font-weight-bold" style="color: #fff;">Formulir Reservasi</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.reservations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" value="{{ old('name') }}" required autocomplete="off">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="instansi">Instansi</label>
                        <input type="text" class="form-control @error('instansi') is-invalid @enderror" id="instansi"
                            name="instansi" value="{{ old('instansi') }}" required autocomplete="off">
                        @error('instansi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}" required autocomplete="off">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="whatsapp_number">Nomor WhatsApp</label>
                        <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror"
                            id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required
                            placeholder="Contoh: 62812345678" autocomplete="off">
                        @error('whatsapp_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="purpose">Keperluan</label>
                <textarea class="form-control @error('purpose') is-invalid @enderror" id="purpose" name="purpose"
                    rows="3" required>{{ old('purpose') }}</textarea>
                @error('purpose')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group surat-dina">
                <label for="surat_dinas">Surat Permohonan</label>
                <input type="file" id="surat_dinas" name="surat_dinas" accept=".pdf,.jpg,.png"
                    class="@error('surat_dinas') is-invalid @enderror" onchange="showFileName(event)">

                <div class="upload-box" onclick="document.getElementById('surat_dinas').click()">

                    <!-- Ikon Upload Modern (SVG) -->
                    <svg class="upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                    </svg>

                    <div class="upload-text">Klik atau seret file ke sini untuk upload</div>
                    <div class="file-name" id="file-name"></div>
                </div>
                <small>Upload file PDF, JPG, atau PNG (maksimal 2MB)</small>
                @error('surat_dinas')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-group">
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary" style="background: #334eac">
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary" style="background: #334eac">
                    Buat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<script>
    function showFileName(event) {
        const fileInput = event.target;
        const fileName = fileInput.files[0] ? fileInput.files[0].name : "";
        document.getElementById("file-name").textContent = fileName;
    }

</script>