<!DOCTYPE html>
<html>
<head>
    <title>Test Buku Tamu</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; margin: 10px 0; }
        .stats { display: flex; gap: 20px; }
        .stat { background: #f0f0f0; padding: 10px; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Buku Tamu - Test Page</h1>
    
    <div class="card">
        <h2>Statistik</h2>
        <div class="stats">
            <div class="stat">
                <h3>{{ $statistik['total_tamu'] }}</h3>
                <p>Total Tamu</p>
            </div>
            <div class="stat">
                <h3>{{ $statistik['total_checkin'] }}</h3>
                <p>Total Check-in</p>
            </div>
            <div class="stat">
                <h3>{{ $statistik['tamu_aktif'] }}</h3>
                <p>Tamu Aktif</p>
            </div>
            <div class="stat">
                <h3>{{ number_format($statistik['rating_rata'], 1) }}</h3>
                <p>Rating Rata-rata</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Data Pengunjung ({{ $bukuTamu->count() }} data)</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Instansi</th>
                    <th>Keperluan</th>
                    <th>Check-in</th>
                    <th>Status</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuTamu as $index => $tamu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tamu->nama }}</td>
                    <td>{{ $tamu->email }}</td>
                    <td>{{ $tamu->instansi }}</td>
                    <td>{{ $tamu->keperluan }}</td>
                    <td>{{ $tamu->waktu_checkin ? date('d/m/Y H:i', strtotime($tamu->waktu_checkin)) : 'Belum Check-in' }}</td>
                    <td>{{ $tamu->status_attendance ?? 'Pending' }}</td>
                    <td>{{ $tamu->rating ?? 'Belum rating' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data tamu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card">
        <p><strong>Status:</strong> Halaman buku tamu berhasil dimuat!</p>
        <p><strong>Total Data:</strong> {{ $bukuTamu->count() }}</p>
        <p><strong>Timestamp:</strong> {{ date('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
