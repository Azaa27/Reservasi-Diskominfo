<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Validasi Reservasi Diskominfo Ciamis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .card-header {
            background-color: #334eac;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .card-header h5 {
            color: #fff;
            margin: 0;
        }

        .btn-back {
            background-color: #334eac;
            color: #fff;
        }

        .btn-back:hover {
            background-color: #2b448a;
        }

        .table tr:not(:last-child) {
            border-bottom: 1px solid #dee2e6;
        }

        .table th,
        .table td {
            padding: 8px 0;
            vertical-align: middle;
        }

        .table th {
            color: #334eac;
            font-weight: 600;
        }

        .alert i {
            margin-right: 8px;
        }

    </style>
</head>

<body class="py-5">
    <div class="container">
        <div class="card mx-auto" style="max-width: 650px;">
            <div class="card-header">
                <h5>Detail Reservasi</h5>
            </div>
            <div class="card-body">
                {{-- Alerts --}}
                @foreach (['success', 'error', 'info'] as $msg)
                @if(session($msg))
                <div class="alert alert-{{ $msg === 'error' ? 'danger' : $msg }}">
                    <i class="bi bi-info-circle-fill"></i> {{ session($msg) }}
                </div>
                @endif
                @endforeach

                @isset($reservation)
                <div class="mb-4">
                    <table class="table table-borderless mb-4">
                        <tr>
                            <th>Nama Tamu</th>
                            <td>:</td>
                            <td>{{ $reservation->name }}</td>
                        </tr>
                        <tr>
                            <th>Instansi</th>
                            <td>:</td>
                            <td>{{ $reservation->instansi }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Kunjungan</th>
                            <td>:</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Waktu Kunjungan</th>
                            <td>:</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->time_confirmed)->format('H:i') }} WIB</td>
                        </tr>
                        <tr>
                            <th>Keperluan</th>
                            <td>:</td>
                            <td>{{ $reservation->purpose }}</td>
                        </tr>
                        <tr>
                            <th>Tujuan Bertemu</th>
                            <td>:</td>
                            <td>{{ $reservation->to_meet }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Tombol Check-in / Check-out --}}
                @php
                $today = \Carbon\Carbon::today()->toDateString();
                $visitDate = \Carbon\Carbon::parse($reservation->date_confirmed)->toDateString();
                @endphp

                @if(!$reservation->checked_in)
                @if($today === $visitDate)
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-circle-fill"></i> Tamu belum melakukan check-in.
                </div>
                <form method="POST" action="{{ route('reservation.validation.checkin', $reservation->ticket_number) }}">
                    @csrf
                    <button type="submit" class="btn btn-success mt-3">Check-in</button>
                    <a href="{{ url('admin/buku-tamu') }}" class="btn btn-back mt-3 ms-2">Kembali</a>
                </form>
                @else
                <div class="alert alert-danger">
                    <i class="bi bi-calendar-x-fill"></i>
                    Check-in hanya bisa dilakukan pada tanggal kunjungan:
                    <strong>{{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}</strong>
                </div>
                <a href="{{ url('admin/buku-tamu') }}" class="btn btn-back mt-3">Kembali</a>
                @endif
                @elseif($reservation->checked_in && !$reservation->checked_out)
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> Tamu sudah melakukan check-in.
                </div>
                <form method="POST"
                    action="{{ route('reservation.validation.checkout', $reservation->ticket_number) }}">
                    @csrf
                    <button type="submit" class="btn btn-danger mt-3">Check-out</button>
                    <a href="{{ url('admin/buku-tamu') }}" class="btn btn-back mt-3 ms-2">Kembali</a>
                </form>
                @elseif($reservation->checked_out)
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i>
                    Tamu sudah check-out pada
                    {{ \Carbon\Carbon::parse($reservation->checked_out_at)->format('d/m/Y H:i') }}.
                </div>
                <a href="{{ url('admin/buku-tamu') }}" class="btn btn-back mt-3">Kembali</a>
                @endif
                @else
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> Data reservasi tidak ditemukan.
                </div>
                <a href="{{ url('admin/buku-tamu') }}" class="btn btn-back mt-3">Kembali</a>
                @endisset
            </div>
        </div>
    </div>
</body>

</html>
