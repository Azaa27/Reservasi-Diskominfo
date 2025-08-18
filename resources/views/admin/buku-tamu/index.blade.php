@extends('admin.layouts.app')

@section('title', 'Buku Tamu')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box" style="margin-bottom: 1%;">
                <h4 class="page-title">Buku Tamu</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Buku Tamu</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Tamu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['total_tamu'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Check-in</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['total_checkin'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sign-in-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tamu Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['tamu_aktif'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tamu Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['tamu_hari_ini'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-sliders-h mr-1"></i> Filter & Export Data
                    </h6>

                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.buku-tamu') }}" id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="tanggal_dari">Tanggal Dari</label>
                                    <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari"
                                        value="{{ request('tanggal_dari') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="tanggal_sampai">Tanggal Sampai</label>
                                    <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai"
                                        value="{{ request('tanggal_sampai') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">Semua Status</option>
                                        <option value="checkin" {{ request('status') == 'checkin' ? 'selected' : '' }}>
                                            Check-in</option>
                                        <option value="checkout"
                                            {{ request('status') == 'checkout' ? 'selected' : '' }}>Check-out</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="instansi">Instansi</label>
                                    <input type="text" class="form-control" id="instansi" name="instansi"
                                        value="{{ request('instansi') }}" placeholder="Cari instansi...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="{{ request('nama') }}" placeholder="Cari nama...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary btn-sm mr-1">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        <a href="{{ route('admin.buku-tamu') }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Date Filters -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Filter Cepat:</label>
                                    <div class="btn-group" role="group" style="gap: 1rem; padding: 0px 10px;">
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="setDateFilter('today')" style="border-radius: 10px;">Hari
                                            Ini</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="setDateFilter('yesterday')"
                                            style="border-radius: 10px;">Kemarin</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="setDateFilter('week')" style="border-radius: 10px;">Minggu
                                            Ini</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="setDateFilter('month')" style="border-radius: 10px;">Bulan
                                            Ini</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick="setDateFilter('lastMonth')" style="border-radius: 10px;">Bulan
                                            Lalu</button>
                                        <button type="button" class="btn btn-outline-warning btn-sm"
                                            onclick="clearFilters()" style="border-radius: 10px;">Reset Semua</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Export Buttons -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-export-label"><i class="fas fa-download"></i> Export
                                        Data:</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <!-- <a href="{{ route('admin.buku-tamu.export') }}?{{ http_build_query(request()->all()) }}"
                                            class="btn btn-success btn-sm d-flex align-items-center gap-1"
                                            data-toggle="tooltip" 
                                            title="Export ke format CSV untuk penggunaan umum">
                                            <i class="fas fa-file-csv"></i> CSV
                                        </a>
                                        <a href="{{ route('admin.buku-tamu.export-excel') }}?{{ http_build_query(request()->all()) }}"
                                            class="btn btn-primary btn-sm d-flex align-items-center gap-1"
                                            data-toggle="tooltip" 
                                            title="Export ke Excel">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </a> -->
                                        <a href="{{ route('admin.buku-tamu.export-pdf') }}?{{ http_build_query(request()->all()) }}"
                                            class="btn btn-danger btn-sm d-flex align-items-center gap-1"
                                            data-toggle="tooltip" 
                                            title="Export ke PDF untuk cetak">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                    <small class="form-text text-muted mt-2">
                                        Export akan menggunakan filter yang sedang aktif. Total data yang akan diexport:
                                        <strong>{{ count($bukuTamu) }}</strong> pengunjung.
                                    </small>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Filters Info -->
    @if(request()->hasAny(['tanggal_dari', 'tanggal_sampai', 'status', 'instansi', 'nama']))
    <div class="row mt-3">
        <div class="col-12">
            <div class="alert alert-info">
                <strong>Filter Aktif:</strong>
                @if(request('tanggal_dari') && request('tanggal_sampai'))
                Periode: {{ \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') }} -
                {{ \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') }}
                @elseif(request('tanggal_dari'))
                Dari: {{ \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') }}
                @elseif(request('tanggal_sampai'))
                Sampai: {{ \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') }}
                @endif
                @if(request('status'))
                | Status: {{ ucfirst(request('status')) }}
                @endif
                @if(request('instansi'))
                | Instansi: "{{ request('instansi') }}"
                @endif
                @if(request('nama'))
                | Nama: "{{ request('nama') }}"
                @endif
                <a href="{{ route('admin.buku-tamu') }}" class="btn btn-sm btn-outline-secondary ml-2">Hapus Filter</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Data Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Pengunjung ({{ $bukuTamu->total() }} data)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover admin-table" id="bukuTamuTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bukuTamu as $index => $tamu)
                                <tr>
                                    <td>{{ $bukuTamu->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $tamu->nama }}</strong>
                                        @if($tamu->barcode)
                                        <br><small class="text-muted">{{ $tamu->barcode }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $tamu->email }}</td>
                                    <td>{{ $tamu->no_hp }}</td>
                                    <td>
                                        @if($tamu->status_attendance == 'pulang')
                                        <span class="badge badge-info">Selesai</span>
                                        @elseif($tamu->status_attendance == 'hadir')
                                        <span class="badge badge-success">Check-in</span>
                                        @elseif($tamu->waktu_checkin && empty($tamu->status_attendance))
                                        <span class="badge badge-warning">Status Kosong</span>
                                        @else
                                        <span class="badge badge-secondary">Belum Check-in</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.buku-tamu.detail', $tamu->id) }}"
                                            class="btn btn-sm btn-info btn-detail" title="Lihat Detail"
                                            data-guest-id="{{ $tamu->id }}" data-guest-name="{{ $tamu->nama }}"
                                            style="z-index: 999; position: relative;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center">Tidak ada data tamu</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3 mb-4">
                        <div class="pagination-container">
                            {{ $bukuTamu->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Pagination Container */
    .pagination-container {
        background: white;
        border-radius: 0.5rem;
        padding: 0.75rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
    }

    /* Remove large navigation arrows */
    .pagination-arrow,
    .big-arrow,
    .fa-5x,
    .fa-angle,
    .fa-chevron,
    .fa-arrow,
    .fa-long-arrow,
    .fa-step,
    .fa-caret {
        display: none !important;
    }

    /* Custom pagination styling for this page */
    .pagination-container .pagination {
        margin: 0;
        gap: 0.25rem;
    }

    .pagination-container .page-item {
        margin: 0;
    }

    .pagination-container .page-link {
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
        min-width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .pagination-container .page-link:hover {
        background-color: #4f46e5;
        color: white;
        border-color: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3);
    }

    .pagination-container .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3);
    }

    .pagination-container .page-item.disabled .page-link {
        color: #cbd5e1;
        background-color: transparent;
        border-color: #e2e8f0;
    }

    /* Table styling improvements */
    .table {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        overflow: hidden;
        background: white;
    }

    .table th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        padding: 0.75rem;
        font-size: 0.9rem;
        text-align: center;
        vertical-align: middle;
    }

    .table td {
        border: 1px solid #e2e8f0;
        padding: 0.75rem;
        vertical-align: middle;
        text-align: center;
        background: white;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(248, 250, 252, 0.5);
    }

    .table-striped tbody tr:nth-of-type(odd) td {
        background-color: rgba(248, 250, 252, 0.5);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.05);
    }

    .table-hover tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.05);
    }

    /* Pastikan tombol detail bisa diklik */
    .btn-detail {
        position: relative !important;
        z-index: 999 !important;
        pointer-events: auto !important;
        cursor: pointer !important;
    }

    .btn-detail:hover {
        background-color: #138496 !important;
        border-color: #117a8b !important;
        transform: scale(1.05);
    }

    /* Pastikan tabel cell tidak menghalangi */
    .table td:last-child {
        position: relative;
        z-index: 1;
    }

    /* Pastikan tidak ada overlay yang menghalangi */
    .table-responsive {
        position: relative;
        z-index: 1;
    }

    .form-export-label {
        font-weight: 600;
        margin-bottom: 6px;
        display: inline-block;
    }

    .d-flex.gap-2 {
        gap: 0.5rem;
    }

    .btn-sm i {
        font-size: 14px;
    }

    /* Atur tombol export agar ukuran dan posisi rapi */
    .form-group .d-flex.flex-wrap.gap-2 a.btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 90px;
        height: 38px;
        font-size: 14px;
        font-weight: 600;
        padding: 0.375rem 0.75rem;
        gap: 6px;
        border-radius: 0.4rem;
        text-transform: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    /* Warna khusus masing-masing tombol */
    a.btn-success.btn-sm i {
        color: white;
    }

    a.btn-primary.btn-sm i {
        color: white;
    }

    a.btn-danger.btn-sm i {
        color: white;
    }

    /* Jarak antar tombol export */
    .form-group .d-flex.flex-wrap.gap-2 {
        gap: 0.75rem !important;
    }

    /* Spasi atas dari teks penjelasan */
    .form-group small.form-text {
        margin-top: 0.75rem;
        display: block;
    }


    @media (max-width: 768px) {
        .form-export-label {
            display: block;
        }

        .d-flex.flex-wrap.gap-2 {
            flex-direction: column;
        }
    }

</style>
@endsection

@push('scripts')
<script>
(function () {
    // Single definition untuk setDateFilter (mengganti duplikat)
    window.setDateFilter = function (period) {
        const tanggalDari = document.getElementById('tanggal_dari');
        const tanggalSampai = document.getElementById('tanggal_sampai');
        const today = new Date();

        let startDate, endDate;
        switch (period) {
            case 'today':
                startDate = new Date(today); endDate = new Date(today); break;
            case 'yesterday':
                startDate = new Date(today); startDate.setDate(today.getDate() - 1); endDate = new Date(startDate); break;
            case 'week':
                // start of week (Sunday). Jika mau senin: use (today.getDay() || 7) - 1
                startDate = new Date(today); startDate.setDate(today.getDate() - today.getDay()); endDate = new Date(today); break;
            case 'month':
                startDate = new Date(today.getFullYear(), today.getMonth(), 1); endDate = new Date(today); break;
            case 'lastMonth':
                startDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                endDate = new Date(today.getFullYear(), today.getMonth(), 0); break;
            default:
                return;
        }

        // format YYYY-MM-DD
        const toInput = d => d.toISOString().split('T')[0];
        if (tanggalDari) tanggalDari.value = toInput(startDate);
        if (tanggalSampai) tanggalSampai.value = toInput(endDate);

        // submit form
        const form = document.getElementById('filterForm');
        if (form) form.submit();
    };

    document.addEventListener('DOMContentLoaded', function () {
        // Auto-submit when both dates chosen
        const tanggalDari = document.getElementById('tanggal_dari');
        const tanggalSampai = document.getElementById('tanggal_sampai');
        const filterForm = document.getElementById('filterForm');

        if (tanggalDari && tanggalSampai && filterForm) {
            tanggalDari.addEventListener('change', () => {
                if (tanggalDari.value && tanggalSampai.value) filterForm.submit();
            });
            tanggalSampai.addEventListener('change', () => {
                if (tanggalDari.value && tanggalSampai.value) filterForm.submit();
            });
        }

        // EVENT DELEGATION untuk tombol detail — lebih robust untuk tabel yang paging/refresh
        const bukuTamuTable = document.getElementById('bukuTamuTable');
        if (bukuTamuTable) {
            bukuTamuTable.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-detail');
                if (!btn) return; // bukan klik pada tombol detail

                // Jika tombol sedang loading, cegah multi-click
                if (btn.dataset.loading === '1') {
                    e.preventDefault();
                    return;
                }

                // Show spinner untuk feedback UX
                btn.dataset.loading = '1';
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                // Jika tombol ingin melakukan AJAX (mis. buka modal), kamu bisa tandai dengan data-ajax="true"
                if (btn.dataset.ajax === 'true') {
                    e.preventDefault();
                    fetch(btn.href, { credentials: 'same-origin' })
                        .then(resp => resp.text())
                        .then(html => {
                            // contoh: masukkan ke modal (kamu perlu menyesuaikan modal id)
                            const modalBody = document.querySelector('#guestDetailModal .modal-body');
                            if (modalBody) modalBody.innerHTML = html;
                            // show modal (jika pakai bootstrap)
                            if (typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
                                $('#guestDetailModal').modal('show');
                            } else {
                                // fallback: buka new tab
                                const w = window.open(); w.document.write(html);
                            }
                        })
                        .catch(err => {
                            console.error('Error fetch detail:', err);
                            alert('Gagal memuat detail tamu.');
                        })
                        .finally(() => {
                            btn.innerHTML = originalHTML;
                            delete btn.dataset.loading;
                        });
                } else {
                    // Biarkan browser melakukan navigasi normal ke href.
                    // Jika kamu ingin memastikan spinner sempat tampil sebelum navigasi (opsional),
                    // uncomment block di bawah dan gunakan location.href:
                    //
                    // e.preventDefault();
                    // setTimeout(() => { window.location.href = btn.href; }, 120);
                    //
                    // Untuk sekarang kita tidak preventDefault agar perilaku link tetap standar.
                    setTimeout(() => {
                        // backup: jika setelah 3s halaman belum pindah, restore tombol
                        if (btn.dataset.loading === '1') {
                            btn.innerHTML = originalHTML;
                            delete btn.dataset.loading;
                        }
                    }, 3000);
                }
            });
        }

        // Spinner kecil untuk tombol export di form supaya user tahu sedang bekerja
        document.querySelectorAll('.form-group .d-flex.flex-wrap.gap-2 a.btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                // restore setelah 3s (biasanya page akan navigate / download)
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 3000);
            });
        });

        // Statistik auto-refresh (sama logic seperti sebelumnya, tapi bungkus aman)
        function refreshStatistik() {
            fetch('{{ route("admin.buku-tamu.statistik") }}', { credentials: 'same-origin' })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const stats = data.data;
                        const setText = (selector, value) => {
                            const el = document.querySelector(selector);
                            if (el) el.textContent = value;
                        };
                        setText('.card.border-left-primary .h5', stats.total_tamu ?? '');
                        setText('.card.border-left-success .h5', stats.total_checkin ?? '');
                        setText('.card.border-left-warning .h5', stats.tamu_aktif ?? '');
                        setText('.card.border-left-info .h5', stats.tamu_hari_ini ?? '');
                    }
                })
                .catch(err => console.error('Error updating statistics:', err));
        }

        // schedule refresh
        setInterval(refreshStatistik, 30000);
        setTimeout(refreshStatistik, 5000);
    });
})();
</script>
@endpush