<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Reservasi</title>
    <style>
        @page {
            margin: 0cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f6f6;
            padding: 0;
            margin: 0;
        }

        .ticket {
            width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            position: relative;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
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
            margin-top: 10px;
            text-transform: uppercase;
            color: #003366;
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
            if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            echo '<img src="data:image/png;base64,' . $logoData . '" class="logo" alt="Logo">';
            } else {
            echo '<div
                style="height:70px; text-align:center; line-height:70px; background:#f5f5f5; margin-bottom:10px; border:1px solid #ddd;">
                Logo Diskominfo</div>';
            }
            @endphp
            <div class="title">Tiket Reservasi Kunjungan</div>
            <div class="subtitle">Dinas Komunikasi dan Informatika Kabupaten Ciamis</div>
        </div>

        <div class="section">
            <div class="info"><span class="label">Nama Tamu</span> <span class="colon">:</span> {{ $reservation->name }}
            </div>
            <div class="info"><span class="label">Instansi</span> <span class="colon">:</span>
                {{ $reservation->instansi }}</div>
            <div class="info"><span class="label">Email</span> <span class="colon">:</span> {{ $reservation->email }}
            </div>
            <div class="info"><span class="label">Tanggal Kunjungan</span> <span class="colon">:</span>
                {{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}</div>
            <div class="info"><span class="label">Jam Kunjungan</span> <span class="colon">:</span>
                {{ \Carbon\Carbon::parse($reservation->time_confirmed)->format('H:i') }}
                @if($reservation->jam_selesai)
                - {{ \Carbon\Carbon::parse($reservation->jam_selesai)->format('H:i') }}
                @endif
            </div>
            <div class="info"><span class="label">Menghadap</span> <span class="colon">:</span>
                {{ $reservation->to_meet }}</div>
            <div class="info"><span class="label">Keperluan</span> <span class="colon">:</span>
                {{ $reservation->purpose }}</div>
            <div class="info">
                <span class="label">Status</span>
                <span class="colon">:</span>
                @if($reservation->status == 'pending')
                <span style="color: orange; font-weight: bold;">Pending</span>
                @elseif($reservation->status == 'approved')
                <span style="color: green; font-weight: bold;">Approved</span>
                @elseif($reservation->status == 'rejected')
                <span style="color: red; font-weight: bold;">Rejected</span>
                @else
                <span>{{ ucfirst($reservation->status) }}</span>
                @endif
            </div>
        </div>

        @if($reservation->status !== 'rejected')
        <div class="qr">
            <p><strong>Scan QR Code saat kunjungan:</strong></p>
            @php
            try {
            // Method 1: Generate QR Code menggunakan SVG (tidak perlu imagick)
            $qrCodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(150)
            ->errorCorrection('M')
            ->margin(1)
            ->generate(route('reservation.validation.show', ['ticket_number' => $reservation->ticket_number]));

            // Convert SVG to base64 untuk embedding
            $qrCodeBase64 = base64_encode($qrCodeSvg);
            echo '<img src="data:image/svg+xml;base64,' . $qrCodeBase64 . '"
                style="width:150px; height:150px; border: 1px solid #ddd;">';

            } catch (\Exception $e) {
            try {
            // Method 2: Fallback menggunakan simple barcode dengan GD
            if (extension_loaded('gd')) {
            $text = $reservation->ticket_number;
            $width = 300;
            $height = 80;

            $image = imagecreate($width, $height);
            $white = imagecolorallocate($image, 255, 255, 255);
            $black = imagecolorallocate($image, 0, 0, 0);
            $gray = imagecolorallocate($image, 128, 128, 128);

            imagefill($image, 0, 0, $white);

            // Draw barcode bars dengan pattern yang lebih realistic
            $barWidth = 3;
            $x = 20;
            $pattern = str_split(md5($text)); // Generate pattern dari ticket number

            foreach ($pattern as $i => $char) {
            $height_bar = (ord($char) % 2 == 0) ? 50 : 40;
            if (hexdec($char) % 2 == 0) {
            imagefilledrectangle($image, $x, 15, $x + $barWidth, 15 + $height_bar, $black);
            }
            $x += $barWidth + 2;
            if ($x > $width - 30) break;
            }

            // Add border
            imagerectangle($image, 0, 0, $width-1, $height-1, $gray);

            // Add text below barcode
            $font_size = 3;
            $text_x = ($width - strlen($text) * imagefontwidth($font_size)) / 2;
            imagestring($image, $font_size, $text_x, $height - 20, $text, $black);

            ob_start();
            imagepng($image);
            $barcodeData = ob_get_contents();
            ob_end_clean();
            imagedestroy($image);

            $barcodeImage = base64_encode($barcodeData);
            echo '<img src="data:image/png;base64,' . $barcodeImage . '"
                style="width:300px; height:80px; border: 1px solid #ddd;">';

            } else {
            throw new \Exception('No image generation available');
            }

            } catch (\Exception $e2) {
            // Method 3: Simple text-based QR placeholder
            echo '<div
                style="border:2px solid #333; padding:15px; text-align:center; background:#fff; width:150px; margin:0 auto;">
                ';
                echo '<div style="width:100px; height:100px; background:#000; margin:0 auto 15px; position:relative;">';
                    echo '<div
                        style="position:absolute; top:10px; left:10px; width:10px; height:10px; background:#fff;"></div>
                    ';
                    echo '<div
                        style="position:absolute; top:10px; right:10px; width:10px; height:10px; background:#fff;">
                    </div>';
                    echo '<div
                        style="position:absolute; bottom:10px; left:10px; width:10px; height:10px; background:#fff;">
                    </div>';
                    echo '</div>';
                echo '<div style="font-weight:bold; font-size:12px; word-break:break-all;">' .
                    $reservation->ticket_number . '</div>';
                echo '</div>';

            \Illuminate\Support\Facades\Log::warning('QR/Barcode generation failed, using CSS pattern: ' .
            $e->getMessage() . ' | ' . $e2->getMessage());
            }
            }
            @endphp
            <p style="margin-top:15px; text-align:center;"><strong>Kode Tiket:
                    {{ $reservation->ticket_number }}</strong></p>
        </div>
        @endif

        <div class="footer">
            Dicetak otomatis oleh sistem reservasi Diskominfo Ciamis – {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>

</html>
