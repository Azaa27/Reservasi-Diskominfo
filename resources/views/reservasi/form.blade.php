<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Formulir Reservasi Diskominfo Ciamis</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f3f6fa;
            font-family: 'Montserrat', Arial, sans-serif;
        }

        .reservation-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(44, 62, 80, 0.08);
            padding: 40px 32px 32px 32px;
        }

        .reservation-title {
            font-weight: 700;
            color: #2940d3;
            text-align: center;
            font-size: 2rem;
            margin-bottom: 0.25rem;
        }

        .reservation-subtitle {
            color: #6c757d;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .form-label {
            font-weight: 500;
            color: #2d3a4a;
            margin-bottom: 0.45rem;
            display: block;
        }

        .form-control,
        .form-control:disabled {
            border-radius: 8px;
            border: 1.5px solid #e3e6ed;
            background: #f7f9fc;
            font-size: 1rem;
            color: #2d3a4a;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
        }

        .form-control:focus {
            border-color: #2940d3;
            box-shadow: 0 0 0 2px #e3e6ed;
        }

        .row-cols-2 {
            display: flex;
            gap: 1.2rem;
            margin-bottom: 1.1rem;
        }

        .row-cols-2>div {
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
        }

        .row-cols-2>div:not(:last-child) {
            margin-right: 0;
        }

        .reservation-container form>div:not(.row-cols-2):not([style]) {
            margin-bottom: 1.1rem;
        }

        .btn-kembali,
        .btn-reservasi {
            width: 100%;
            font-weight: 700;
            border-radius: 8px;
            padding: 0.9rem 0;
            font-size: 1.1rem;
            text-align: center;
            display: inline-block;
            cursor: pointer;
            transition: background 0.3s;
            border: none;
            text-decoration: none;
            margin-top: 12px;
            /* untuk beri jarak antar tombol */
        }

        .btn-kembali {
            background-color: #334eac;
            color: white;
        }

        .btn-reservasi {
            background-color: #334eac;
            color: white;
        }

        .custom-file-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
            background: #f7f9fc;
            border: 1.5px dashed #e3e6ed;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            cursor: pointer;
            justify-content: center;
        }

        .custom-file-label input[type="file"] {
            display: none;
        }

        .alert {
            border-radius: 8px;
        }

        /* Success Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease-in-out;
        }

        .success-modal {
            background: #fff;
            border-radius: 16px;
            padding: 40px 32px;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s ease-in-out;
        }

        .success-icon {
            margin-bottom: 20px;
        }

        .success-modal h3 {
            color: #2940d3;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .success-modal p {
            color: #6c757d;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .success-modal p strong {
            color: #2940d3;
            font-weight: 600;
        }

        .btn-close-modal {
            background: #22c55e;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }

        .btn-close-modal:hover {
            background: #16a34a;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive styles */
        @media (max-width: 600px) {
            .reservation-container {
                max-width: 98vw;
                padding: 18px 6vw 18px 6vw;
            }

            /* .reservation-title { font-size: 1.3rem; }  Hapus perubahan ukuran judul */
            .row-cols-2 {
                flex-direction: column;
                gap: 0.7rem;
            }

            .btn-reservasi {
                font-size: 1rem;
                padding: 0.8rem 0;
            }

            .success-modal {
                padding: 24px 20px;
                max-width: 95%;
            }

            .success-modal h3 {
                font-size: 1.3rem;
            }

            .success-modal p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 400px) {
            .reservation-container {
                padding: 10px 2vw 10px 2vw;
            }

            /* .reservation-title { font-size: 1.05rem; }  Hapus perubahan ukuran judul */
            .success-modal {
                padding: 20px 16px;
            }

            .success-modal h3 {
                font-size: 1.2rem;
            }
        }

    </style>
</head>

<body>
    <div class="reservation-container">
        <div class="sidebar-brand-icon" style="text-align: center; margin-bottom: 5%;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-width: 40%; height: auto;">
        </div>
        <div class="reservation-title">Formulir Reservasi</div>
        <div class="reservation-subtitle">Silakan lengkapi data untuk melakukan reservasi</div>
        @if(session('success'))
        <!-- Success Modal Overlay -->
        <div id="success-modal-overlay" class="modal-overlay">
            <div class="success-modal">
                <div class="success-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" fill="#22c55e" />
                        <path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <h3>Reservasi Berhasil!</h3>
                <p>Pengajuan reservasi Anda telah berhasil dikirim dengan kode
                    <strong style="font-size: 1.5rem;">{{ session('ticket_number') }}</strong>.
                </p>
                <p><strong style="color: red;">*SIMPAN KODE TERSEBUT UNTUK PENCARIAN TIKET ANDA !</strong></p>
                <p>Silahkan cek secara berkala pada aplikasi melalui pencarian tiket untuk mengetahui apakah sudah
                    di<strong style="color: #22c55e;"> setujui</strong> atau <strong style="color: red;">tidak.</strong></p>
                <button id="success-modal-close" class="btn-close-modal">
                    Tutup
                </button>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalOverlay = document.getElementById('success-modal-overlay');
                var closeBtn = document.getElementById('success-modal-close');

                if (modalOverlay) {
                    // Show modal
                    modalOverlay.style.display = 'flex';

                    // Close modal on button click
                    closeBtn.addEventListener('click', function () {
                        modalOverlay.style.display = 'none';
                    });

                    // Close modal on overlay click
                    modalOverlay.addEventListener('click', function (e) {
                        if (e.target === modalOverlay) {
                            modalOverlay.style.display = 'none';
                        }
                    });

                    // Auto-close after 8 seconds
                    // setTimeout(function () {
                    //     if (modalOverlay.style.display !== 'none') {
                    //         modalOverlay.style.display = 'none';
                    //     }
                    // }, 8000);
                }
            });

        </script>
        @endif
        @if(session('errors') && session('errors')->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach (session('errors')->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{ route('reservasi.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row-cols-2">
                <div>
                    <label for="ticket_number" class="form-label">No Tiket (Otomatis)</label>
                    <input type="text" class="form-control" id="ticket_number" name="ticket_number" required
                        value="{{ old('ticket_number') }}" disabled>
                </div>
                <div>
                    <label for="name" class="form-label">Nama Lengkap<b style="color: red;">*</b></label>
                    <input type="text" class="form-control" id="name" name="name" required
                        placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                </div>
            </div>
            <div class="row-cols-2">
                <div>
                    <label for="instansi" class="form-label">Instansi<b style="color: red;">*</b></label>
                    <input type="text" class="form-control" id="instansi" name="instansi"
                        placeholder="Masukkan nama instansi" value="{{ old('instansi') }}">
                </div>
                <div>
                    <label for="email" class="form-label">Alamat Email<b style="color: red;">*</b></label>
                    <input type="email" class="form-control" id="email" name="email" required
                        placeholder="contoh@email.com" value="{{ old('email') }}">
                </div>
            </div>
            <div class="row-cols-2">
                <div>
                    <label for="whatsapp_number" class="form-label">No. WhatsApp<b style="color: red;">*</b></label>
                    <input type="text" class="form-control" id="whatsapp_number" name="whatsapp_number" required
                        placeholder="62xxxxxxxxxxx" value="{{ old('whatsapp_number') }}">
                </div>
            </div>
            <div style="display: flex; flex-direction: column; margin-bottom: 1.1rem;">
                <label for="purpose" class="form-label" style="margin-bottom: 0.4rem;">Keperluan<b style="color: red;">*</b></label>
                <textarea class="form-control" id="purpose" name="purpose" rows="3" required
                    placeholder="Jelaskan keperluan reservasi anda"
                    style="min-height: 90px; resize: vertical; background: #f7f9fc; border-radius: 8px; border: 1.5px solid #e3e6ed; font-size: 1rem; color: #2d3a4a; padding: 0.75rem 1rem; box-sizing: border-box;"></textarea>
            </div>
            <div style="margin-top:1.1rem;">
                <label for="surat_dinas" class="form-label">Tambahkan PDF (Surat Permohonan)</label>
                <label class="custom-file-label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
                        <path fill="#6c757d"
                            d="M12 16.5a.75.75 0 0 1-.75-.75V5.81l-3.22 3.22a.75.75 0 1 1-1.06-1.06l4.5-4.5a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 1 1-1.06 1.06L12.75 5.81v9.94a.75.75 0 0 1-.75.75Z" />
                        <path fill="#6c757d"
                            d="M19.25 21H4.75A2.25 2.25 0 0 1 2.5 18.75v-6a.75.75 0 0 1 1.5 0v6c0 .41.34.75.75.75h14.5a.75.75 0 0 0 .75-.75v-6a.75.75 0 0 1 1.5 0v6A2.25 2.25 0 0 1 19.25 21Z" />
                    </svg>
                    <span id="file-label-text">Pilih file PDF</span>
                    <input type="file" id="surat_dinas" name="surat_dinas" accept="application/pdf"
                        onchange="document.getElementById('file-label-text').textContent = this.files[0] ? this.files[0].name : 'Pilih file PDF';">
                </label>
            </div>

            <div class="btn" style="display: flex; gap: 1rem; margin-top: 1rem;">
                <a href="{{ url('http://localhost:8000/') }}" class="btn-kembali">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                        style="vertical-align:middle; margin-right:8px;">
                        <path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v6h6" />
                        <path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6.5 12a6.5 6.5 0 1 1 6.5 6.5" />
                    </svg>
                    Kembali
                </a>

                <button type="submit" class="btn-reservasi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                        style="vertical-align:middle; margin-right:8px;">
                        <path fill="#fff" d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z" />
                    </svg>
                    Kirim
                </button>
            </div>
        </form>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function generateTicketNumber() {
                    const prefix = 'RSV-';
                    const randomPart = Math.floor(100000 + Math.random() * 900000) + '-' + Math.floor(100 + Math
                        .random() * 900);
                    return prefix + randomPart;
                }
                const ticketInput = document.getElementById('ticket_number');
                ticketInput.value = generateTicketNumber();
            });

        </script>
    </div>
</body>

</html>
