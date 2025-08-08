<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Validasi Reservasi Diskominfo Ciamis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="card mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detail Reservasi</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif

                <p><strong>Nama:</strong> {{ $reservation->name }}</p>
                <p><strong>Instansi:</strong> {{ $reservation->instansi }}</p>
                <p><strong>Tanggal Kunjungan:</strong> {{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}</p>
                <p><strong>Jam:</strong> {{ \Carbon\Carbon::parse($reservation->time_confirmed)->format('H:i') }}</p>
                <p><strong>Keperluan:</strong> {{ $reservation->purpose }}</p>
                <p><strong>Tujuan Bertemu:</strong> {{ $reservation->to_meet }}</p>

                @if(!$reservation->checked_in)
                    <form method="POST" action="{{ route('reservation.validation.checkin', $reservation->ticket_number) }}">
                        @csrf
                        <button type="submit" class="btn btn-success mt-3">Check-in</button>
                    </form>
                @else
                    <div class="alert alert-success mt-3">
                        Sudah melakukan check-in pada {{ \Carbon\Carbon::parse($reservation->checked_in_at)->format('d/m/Y H:i') }}.
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
