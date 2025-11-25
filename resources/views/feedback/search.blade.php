<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cari Tamu - Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* feedback.css */

        /* General */
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* Heading */
        h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        /* Card tamu */
        .card {
            border-radius: 12px;
            border: none;
        }

        .card-title {
            color: #334aec;
            text-align: center;
            font-size: 2rem;
        }

        .list-group-item {
            display: flex;
            /* kiri-kanan */
            align-items: center;
        }

        .list-group-item strong {
            min-width: 210px;
            /* atur lebar label agar sejajar */
            display: inline-block;
        }


        /* Alert */
        .alert {
            border-radius: 8px;
            font-weight: 500;
        }

        #success-alert {
            animation: fadeInDown 0.6s ease-in-out;
        }

        /* Animasi notifikasi */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Feedback textarea */
        textarea.form-control {
            border-radius: 8px;
            resize: none;
            font-size: 0.95rem;
        }

        /* Star rating */
        .star-rating {
            direction: rtl;
            /* supaya bintang terisi dari kiri ke kanan */
            display: inline-flex;
            gap: 5px;
            font-size: 2rem;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            cursor: pointer;
            color: #ccc;
            transition: color 0.2s ease-in-out, transform 0.2s;
        }

        .star-rating input:checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #ffca28;
            transform: scale(1.1);
        }

        /* Tombol */
        .btn {
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
        }

        .btn-success {
            background-color: #334aec;
            border: none;
        }

        .btn-success:hover {
            background-color: #334aec;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #6c757d;
        }

    </style>
</head>

<body class="bg-light">
    <div class="container py-5">

        {{-- Notifikasi --}}
        @if(session('success'))
        <div class="alert alert-success shadow-sm text-center" id="success-alert">
            {{ session('success') }}
        </div>

        {{-- Script redirect otomatis --}}
        <script>
            setTimeout(function () {
                window.location.href = "{{ url('/') }}";
            }, 3000); // 3 detik

        </script>
        @endif

        @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
        @endif

        {{-- Hasil pencarian dari BUKU TAMU (guests) --}}
        @isset($guest)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Data Tamu (Buku Tamu)</h5>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Nama</strong> : {{ $guest->nama }}</li>
                    <li class="list-group-item"><strong>Email</strong> : {{ $guest->email ?? '-' }}</li>
                    <li class="list-group-item"><strong>No HP</strong> : {{ $guest->no_hp ?? '-' }}</li>
                    <li class="list-group-item"><strong>Instansi</strong> : {{ $guest->instansi ?? '-' }}</li>
                    <li class="list-group-item">
                        <strong>Status Kehadiran Terakhir</strong>
                        @php
                        $log = $guest->latestAttendanceLog;
                        @endphp
                        @if($log && $log->waktu_checkin && $log->waktu_checkout)
                        <span class="badge text-bg-success">Selesai (Check-out)</span>
                        @elseif($log && $log->waktu_checkin && !$log->waktu_checkout)
                        <span class="badge text-bg-warning">Sedang Berkunjung (Belum Check-out)</span>
                        @else
                        <span class="badge text-bg-secondary">Belum Pernah Check-in</span>
                        @endif
                    </li>
                </ul>

                {{-- Feedback form: hanya jika sudah check-in & check-out (opsional) --}}
                @if(!empty($canGiveFeedback) && $canGiveFeedback)
                <h5 class="mt-3">Isi Feedback</h5>
                <form action="{{ route('feedback.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="guest_id" value="{{ $guest->id }}">
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id ?? '' }}">

                    <div class="mb-3">
                        <textarea name="feedback_text" id="feedback_text" rows="3" class="form-control"
                            required></textarea>
                    </div>

                    <div class="mb-3 text-center">
                        <label class="form-label d-block mb-2" style="font-size: 1.2rem; font-weight: bold;">
                            Rating
                        </label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" required />
                            <label for="star5" title="Sangat Baik">★</label>
                            <input type="radio" id="star4" name="rating" value="4" />
                            <label for="star4" title="Baik">★</label>
                            <input type="radio" id="star3" name="rating" value="3" />
                            <label for="star3" title="Cukup">★</label>
                            <input type="radio" id="star2" name="rating" value="2" />
                            <label for="star2" title="Buruk">★</label>
                            <input type="radio" id="star1" name="rating" value="1" />
                            <label for="star1" title="Sangat Buruk">★</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Kirim Feedback</button>
                    <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>

                </form>
                @else
                <div class="alert alert-info mt-3">
                    Feedback dapat diisi setelah tamu memiliki riwayat <strong>check-in dan check-out</strong> pada hari
                    kunjungan.
                </div>
                @endif
            </div>
        </div>
        @endisset
    </div>
</body>

</html>
