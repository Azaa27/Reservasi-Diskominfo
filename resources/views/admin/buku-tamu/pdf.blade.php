<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Tamu - {{ $periode }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 9px;
            line-height: 1.3;
            color: #333;
            margin: 15px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4e73df;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 16px;
            color: #4e73df;
            margin-bottom: 3px;
            font-weight: bold;
        }
        
        .header h2 {
            font-size: 13px;
            color: #5a5c69;
            margin-bottom: 8px;
        }
        
        .header .info {
            font-size: 8px;
            color: #6e707e;
        }
        
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .summary-row {
            display: table-row;
        }
        
        .summary-cell {
            display: table-cell;
            width: 25%;
            padding: 6px;
            border: 1px solid #e3e6f0;
            background-color: #f8f9fc;
            text-align: center;
            font-size: 8px;
        }
        
        .summary-cell .label {
            color: #5a5c69;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .summary-cell .value {
            font-size: 11px;
            color: #4e73df;
            font-weight: bold;
        }
        
        .filters {
            margin-bottom: 15px;
            padding: 8px;
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 3px;
            font-size: 8px;
        }
        
        .filters h3 {
            font-size: 9px;
            color: #4e73df;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .filter-item {
            display: inline-block;
            margin-right: 10px;
        }
        
        .filter-label {
            font-weight: bold;
            color: #5a5c69;
        }
        
        .filter-value {
            color: #6e707e;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 7px;
        }
        
        .data-table th {
            background-color: #4e73df;
            color: white;
            padding: 4px 2px;
            text-align: center;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #4e73df;
            vertical-align: middle;
        }
        
        .data-table td {
            padding: 3px 2px;
            border: 1px solid #e3e6f0;
            font-size: 7px;
            vertical-align: top;
        }
        
        .data-table tr:nth-child(even) {
            background-color: #f8f9fc;
        }
        
        .status-badge {
            padding: 1px 3px;
            border-radius: 6px;
            font-size: 6px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-selesai {
            background-color: #1cc88a;
            color: white;
        }
        
        .status-checkin {
            background-color: #36b9cc;
            color: white;
        }
        
        .status-belum {
            background-color: #6c757d;
            color: white;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: center;
            font-size: 7px;
            color: #6e707e;
            border-top: 1px solid #e3e6f0;
            padding-top: 5px;
            background-color: white;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #6e707e;
            font-style: italic;
            font-size: 10px;
        }
        
        /* Landscape specific adjustments */
        .col-no { width: 3%; }
        .col-nama { width: 12%; }
        .col-email { width: 13%; }
        .col-hp { width: 8%; }
        .col-instansi { width: 12%; }
        .col-keperluan { width: 15%; }
        .col-tanggal { width: 6%; }
        .col-jam { width: 5%; }
        .col-checkin { width: 8%; }
        .col-checkout { width: 8%; }
        .col-status { width: 10%; }
        
        .break-word {
            word-wrap: break-word;
            word-break: break-all;
        }
        
        @media print {
            body {
                margin: 10px;
            }
            .footer {
                position: fixed;
                bottom: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN BUKU TAMU</h1>
        <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>
        <div class="info">
            <strong>Periode:</strong> {{ $periode }} | 
            <strong>Dicetak:</strong> {{ $tanggal_cetak }} |
            <strong>Total Data:</strong> {{ count($data) }} pengunjung
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <div class="label">Total Tamu</div>
                <div class="value">{{ number_format($statistik['total_tamu']) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Total Check-in</div>
                <div class="value">{{ number_format($statistik['total_checkin']) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Total Check-out</div>
                <div class="value">{{ number_format($statistik['total_checkout']) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Tamu Aktif</div>
                <div class="value">{{ number_format($statistik['tamu_aktif']) }}</div>
            </div>
        </div>
    </div>

    <!-- Applied Filters -->
    @if(!empty(array_filter($filters)))
    <div class="filters">
        <h3>Filter yang Diterapkan:</h3>
        @if(!empty($filters['tanggal_dari']))
            <span class="filter-item">
                <span class="filter-label">Tanggal Dari:</span> 
                <span class="filter-value">{{ \Carbon\Carbon::parse($filters['tanggal_dari'])->format('d/m/Y') }}</span>
            </span>
        @endif
        @if(!empty($filters['tanggal_sampai']))
            <span class="filter-item">
                <span class="filter-label">Tanggal Sampai:</span> 
                <span class="filter-value">{{ \Carbon\Carbon::parse($filters['tanggal_sampai'])->format('d/m/Y') }}</span>
            </span>
        @endif
        @if(!empty($filters['status']))
            <span class="filter-item">
                <span class="filter-label">Status:</span> 
                <span class="filter-value">{{ ucfirst($filters['status']) }}</span>
            </span>
        @endif
        @if(!empty($filters['instansi']))
            <span class="filter-item">
                <span class="filter-label">Instansi:</span> 
                <span class="filter-value">{{ $filters['instansi'] }}</span>
            </span>
        @endif
        @if(!empty($filters['nama']))
            <span class="filter-item">
                <span class="filter-label">Nama:</span> 
                <span class="filter-value">{{ $filters['nama'] }}</span>
            </span>
        @endif
    </div>
    @endif

    <!-- Data Table -->
    @if(count($data) > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-nama">Nama</th>
                    <th class="col-email">Email</th>
                    <th class="col-hp">No HP</th>
                    <th class="col-instansi">Instansi</th>
                    <th class="col-keperluan">Keperluan</th>
                    <th class="col-tanggal">Tgl</th>
                    <th class="col-jam">Jam</th>
                    <th class="col-checkin">Check-in</th>
                    <th class="col-checkout">Check-out</th>
                    <th class="col-status">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-left break-word">{{ $row->nama }}</td>
                    <td class="text-left break-word">{{ $row->email }}</td>
                    <td class="text-center">{{ $row->no_hp }}</td>
                    <td class="text-left break-word">{{ Str::limit($row->instansi, 20) }}</td>
                    <td class="text-left break-word">{{ Str::limit($row->keperluan, 25) }}</td>
                    <td class="text-center">{{ $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d/m') : '-' }}</td>
                    <td class="text-center">{{ $row->jam }}</td>
                    <td class="text-center">
                        {{ $row->waktu_checkin ? \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m H:i') : '-' }}
                    </td>
                    <td class="text-center">
                        {{ $row->waktu_checkout ? \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m H:i') : '-' }}
                    </td>
                    <td class="text-center">
                        @php
                            $status = $row->status_attendance;
                            $badgeClass = 'status-belum';
                            $statusText = 'Belum';
                            
                            if ($status === 'pulang') {
                                $badgeClass = 'status-selesai';
                                $statusText = 'Selesai';
                            } elseif ($status === 'hadir') {
                                $badgeClass = 'status-checkin';
                                $statusText = 'Aktif';
                            }
                        @endphp
                        <span class="status-badge {{ $badgeClass }}">{{ $statusText }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <p>Tidak ada data pengunjung yang sesuai dengan filter yang diterapkan.</p>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Laporan Buku Tamu - Dinas Komunikasi dan Informatika | Dicetak pada {{ $tanggal_cetak }} | Halaman {PAGE_NUM} dari {PAGE_COUNT}</p>
    </div>
</body>
</html>
