<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Reservasi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f6f6;
            margin: 0;
            padding: 0;
        }

        .ticket {
            width: 700px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            height: 70px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #003366;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .subtitle {
            font-size: 14px;
            color: #666;
        }

        .section {
            margin-top: 30px;
        }

        .info {
            margin-bottom: 8px;
        }

        .label {
            display: inline-block;
            font-weight: bold;
            width: 160px;
            color: #444;
        }

        .qr {
            text-align: center;
            margin-top: 40px;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 11px;
            color: #aaa;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-approved {
            color: green;
            font-weight: bold;
        }

        .status-rejected {
            color: red;
            font-weight: bold;
        }

    </style>
</head>

<body>
    <div class="ticket">
        <div class="header">
            @php
            $logoPath = public_path('images/logo.png');
            if(file_exists($logoPath)){
            $logoData = base64_encode(file_get_contents($logoPath));
            echo '<img src="data:image/png;base64,' . $logoData . '" class="logo">';
            } else {
            echo '<div
                style="height:70px; line-height:70px; background:#f5f5f5; border:1px solid #ddd; margin-bottom:10px; text-align:center;">
                Logo Diskominfo</div>';
            }
            @endphp
            <div class="title">Tiket Reservasi Kunjungan</div>
            <div class="subtitle">Dinas Komunikasi dan Informatika Kabupaten Ciamis</div>
        </div>

        <div class="section">
            <div class="info"><span class="label">Nama Tamu</span><span class="colon">:</span> {{ $reservation->name }}
            </div>
            <div class="info"><span class="label">Instansi</span><span class="colon">:</span>
                {{ $reservation->instansi }}</div>
            <div class="info"><span class="label">Email</span><span class="colon">:</span> {{ $reservation->email }}
            </div>
            <div class="info"><span class="label">Keperluan</span><span class="colon">:</span>
                {{ $reservation->purpose }}</div>

            @if($reservation->status == 'approved')
            <div class="info"><span class="label">Tanggal Kunjungan</span><span class="colon">:</span>
                {{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}</div>
            <div class="info"><span class="label">Jam Kunjungan</span><span class="colon">:</span>
                {{ \Carbon\Carbon::parse($reservation->time_confirmed)->format('H:i') }}
                @if($reservation->jam_selesai) - {{ \Carbon\Carbon::parse($reservation->jam_selesai)->format('H:i') }}
                @endif
            </div>
            <div class="info"><span class="label">Menghadap</span><span class="colon">:</span>
                {{ $reservation->to_meet }}</div>
            <div class="info"><span class="label">Status</span><span class="colon">:</span> <span
                    class="status-approved">Approved</span></div>

            <div class="qr">
                <p><strong>Scan QR Code saat kunjungan:</strong></p>
                @php
                try {
                $qrSvg =
                \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(150)->generate(route('reservation.validation.show',
                ['ticket_number'=>$reservation->ticket_number]));
                echo '<img src="data:image/svg+xml;base64,' . base64_encode($qrSvg) . '"
                    style="width:150px; height:150px; border:1px solid #ddd;">';
                } catch(\Exception $e) {
                echo '<p style="color:red;">QR gagal dibuat</p>';
                }
                @endphp
                <p><strong>Kode Tiket: {{ $reservation->ticket_number }}</strong></p>
            </div>

            @elseif($reservation->status == 'pending')
            <div class="info"><span class="label">Tanggal Kunjungan</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Jam Kunjungan</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Menghadap</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Status</span><span class="colon">:</span> <span
                    class="status-pending">Pending</span></div>

            @elseif($reservation->status == 'rejected')
            <div class="info"><span class="label">Tanggal Kunjungan</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Jam Kunjungan</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Menghadap</span><span class="colon">:</span> - </div>
            <div class="info"><span class="label">Status</span><span class="colon">:</span> <span
                    class="status-rejected">Rejected</span></div>
            <div class="alert text-center fw-bold fs-5" style="color:red;">Maaf, reservasi Anda telah ditolak.</div>
            @endif
        </div>

        <div class="footer">
            Dicetak otomatis oleh sistem reservasi Diskominfo Ciamis – {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>

</html>
