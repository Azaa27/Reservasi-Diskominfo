<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Peminjaman</title>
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
            width: 180px;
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
            <div class="title">Tiket Peminjaman</div>
            <div class="subtitle">Dinas Komunikasi dan Informatika Kabupaten Ciamis</div>
        </div>

        <div class="section">
            <div class="info"><span class="label">Nama Peminjam</span> : {{ $loan->nama_peminjam }}</div>
            <div class="info"><span class="label">Instansi</span> : {{ $loan->instansi ?? '-' }}</div>
            <div class="info"><span class="label">Email</span> : {{ $loan->email }}</div>
            <div class="info"><span class="label">WhatsApp</span> : {{ $loan->whatsapp }}</div>
            <div class="info"><span class="label">Barang Dipinjam</span> : {{ $loan->item_name }}</div>
            <div class="info"><span class="label">Jumlah</span> : {{ $loan->item_quantity }}</div>
            <div class="info"><span class="label">Tanggal Pinjam</span> :
                {{ \Carbon\Carbon::parse($loan->borrow_date)->translatedFormat('d F Y') }}
            </div>
            <div class="info"><span class="label">Tanggal Kembali</span> :
                {{ \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d F Y') }}
            </div>
            <div class="info"><span class="label">Keperluan</span> : {{ $loan->keperluan }}</div>
            <div class="info"><span class="label">Status</span> :
                @if($loan->status == 'pending')
                    <span class="status-pending">Pending</span>
                @elseif($loan->status == 'approved')
                    <span class="status-approved">Approved</span>
                @elseif($loan->status == 'rejected')
                    <span class="status-rejected">Rejected</span>
                @endif
            </div>
        </div>

        <div class="qr">
            <p><strong>No. Peminjaman:</strong> {{ $loan->nomor_pinjaman }}</p>
            @php
                try {
                    $qrCodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                        ->size(150)
                        ->errorCorrection('M')
                        ->margin(1)
                        ->generate($loan->nomor_pinjaman);

                    $qrCodeBase64 = base64_encode($qrCodeSvg);
                    echo '<img src="data:image/svg+xml;base64,' . $qrCodeBase64 . '" style="width:150px; height:150px; border: 1px solid #ddd;">';
                } catch (\Exception $e) {
                    echo '<div style="border:2px solid #333; padding:15px; text-align:center; background:#fff; width:150px; margin:0 auto;">
                            <div style="font-weight:bold; font-size:12px;">' . $loan->nomor_pinjaman . '</div>
                          </div>';
                }
            @endphp
        </div>

        <div class="footer">
            Dicetak otomatis oleh sistem peminjaman Diskominfo Ciamis – {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
