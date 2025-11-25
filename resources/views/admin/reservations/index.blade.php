@extends('admin.layouts.app')

@section('title', 'Reservations')

@section('content')

@push('styles')
<style>
    .btn-lihat-surat {
        background-color: #17a2b8;
        /* turquoise blue */
        color: white;
        border-radius: 5px;
        padding: 6px 15px;
        font-size: 15px;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-lihat-surat:hover {
        background-color: #138496;
        /* darker on hover */
        color: white;
        text-decoration: none;
    }

    /* Modal backdrop */
    .modal-backdrop.show {
        background: rgba(0, 0, 0, 0.4);
    }

    /* Modal content */
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        animation: slideDown 0.3s ease;
    }

    /* Animasi muncul modal */
    @keyframes slideDown {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Modal header */
    .modal-header {
        background: #334eac;
        color: #fff;
        border-bottom: none;
        padding: 15px 20px;
    }

    .modal-header .modal-title {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .modal-header .close {
        color: #fff;
        opacity: 0.9;
        transition: 0.3s;
    }

    .modal-header .close:hover {
        opacity: 1;
    }

    /* Modal body */
    .modal-body {
        padding: 20px;
        font-size: 0.95rem;
        color: #333;
    }

    /* Modal footer */
    .modal-footer {
        border-top: none;
        padding: 15px 20px;
        background: #f9f9f9;
    }

    /* Tombol di modal */
    .modal-footer .btn {
        border-radius: 8px;
        padding: 6px 16px;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .modal-footer .btn-success {
        background: #334eac;
        border: none;
    }

    .modal-footer .btn-danger {
        background: #dc3545;
        border: none;
    }

    .modal-footer .btn-danger:hover {
        background: #c82333;
    }

    .modal-footer .btn-secondary {
        background: #6c757d;
        border: none;
    }

    .modal-footer .btn-secondary:hover {
        background: #5a6268;
    }

    /* =============================
   TABEL MODERN MINIMALIST
============================= */

    .admin-table {
        border-collapse: separate !important;
        border-spacing: 0 8px !important;
        /* jarak antar baris */
    }

    .admin-table thead th {
        background: #f0f2f7;
        color: #334eac;
        font-weight: 700;
        border: none !important;
        padding: 14px 18px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .admin-table tbody tr {
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: 0.2s ease;
    }

    .admin-table tbody td {
        border: none !important;
        padding: 15px 18px;
        vertical-align: middle;
        font-size: 14px;
        color: #333;
    }

    /* Membuat rounded pada baris */
    .admin-table tbody tr td:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .admin-table tbody tr td:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    /* Badge modern */
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-warning {
        background: #ffe49c;
        color: #8a6d00;
    }

    .badge-success {
        background: #c8f5d2;
        color: #0b7a36;
    }

    .badge-danger {
        background: #ffd0d0;
        color: #9b1d1d;
    }

    /* Dropdown button */
    .btn-primary.btn-sm {
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
    }

    /* Dropdown menu */
    .dropdown-menu {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .dropdown-item {
        padding: 10px 15px;
        font-size: 14px;
    }

    .dropdown-item:hover {
        background: #eef1ff;
        color: #334eac;
    }

    /* Search box datatable */
    .dataTables_filter input {
        border-radius: 10px;
        padding: 6px 14px;
        border: 1px solid #d4d7e2;
        transition: .3s;
    }

    .dataTables_filter input:focus {
        border-color: #334eac;
        outline: none;
        box-shadow: 0 0 0 2px rgba(51, 78, 172, 0.2);
    }

    /* Pagination */
    .dataTables_paginate .pagination {
        gap: 5px;
    }

    .page-item .page-link {
        border-radius: 8px !important;
        border: none;
        padding: 6px 12px;
        font-size: 13px;
        color: #334eac;
    }

    .page-item.active .page-link {
        background: #334eac !important;
        color: white !important;
        box-shadow: 0 0 10px rgba(51, 78, 172, 0.3);
    }

</style>
@endpush

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
    {{ session('success') }}
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: #334eac;">
        {{-- Grup tombol kiri --}}
        <div class="d-flex gap-2">
            <button id="btnKunjungan" class="btn btn-sm btn-primary shadow-sm mx-1 active-tab"
                style="background: #334eac; color: white; font-weight:600; border: 2px solid white;">
                <i class="fas fa-users"></i> Pengajuan Kunjungan
            </button>

            <button id="btnPeminjaman" class="btn btn-sm btn-primary shadow-sm mx-1"
                style="background: #334eac; color: white; font-weight:600; border: 2px solid white;">
                <i class="fas fa-archive"></i> Pengajuan Peminjaman
            </button>
        </div>

        {{-- Tombol kanan --}}
        <div>
            {{-- Tombol tambah reservasi --}}
            <a href="{{ route('admin.reservations.create') }}" id="btnTambahReservasi"
                class="btn btn-sm btn-primary shadow-sm mx-1" style="background: #fff; color:#334eac; font-weight:600;">
                <i class="fas fa-plus fa-sm" style="color: #334eac"></i> Reservasi Baru
            </a>

            {{-- Tombol tambah pinjaman, default hidden --}}
            <a href="{{ route('admin.loans.create') }}" id="btnTambahPeminjaman"
                class="btn btn-sm btn-primary shadow-sm mx-1"
                style="background: #fff; color:#334eac; font-weight:600; display:none;">
                <i class="fas fa-plus fa-sm" style="color: #334eac"></i> Peminjaman Baru
            </a>
        </div>
    </div>

    <div class="card-body">
        {{-- Tabel Reservasi --}}
        <div id="tableKunjungan">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover admin-table" id="dataTable" width="100%"
                    cellspacing="0">
                    <thead>
                        <tr>
                            <th style="display: none;">Status Order</th>
                            <th>No Tiket</th>
                            <th>Nama Tamu</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Surat Permohonan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                        <tr>
                            <td style="display: none;">
                                @if($reservation->status == 'pending') 0
                                @elseif($reservation->status == 'approved') 1
                                @else 2 @endif
                            </td>
                            <td>{{ $reservation->ticket_number }}</td>
                            <td>{{ $reservation->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($reservation->purpose, 50) }}</td>
                            <td>
                                @if($reservation->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                                @elseif($reservation->status == 'approved')
                                <span class="badge badge-success">Approved</span>
                                @else
                                <span class="badge badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $reservation->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($reservation->surat_dinas)
                                <a href="{{ asset('storage/' . $reservation->surat_dinas) }}" target="_blank"
                                    class="btn-lihat-surat">
                                    <i class="fas fa-file-alt"></i>
                                </a>
                                @else
                                Tidak ada file
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        style="background:#334eac;" data-boundary="body"> Aksi
                                    </button>

                                    <div class="dropdown-menu dropdown-menu-right">

                                        <!-- Detail -->
                                        <a class="dropdown-item btn-detail-reservation" data-toggle="modal"
                                            data-target="#detailReservationModal" data-id="{{ $reservation->id }}"
                                            data-ticket="{{ $reservation->ticket_number }}"
                                            data-name="{{ $reservation->name }}"
                                            data-purpose="{{ $reservation->purpose }}"
                                            data-email="{{ $reservation->email }}"
                                            data-whatsapp_number="{{ $reservation->whatsapp_number }}"
                                            data-status="{{ $reservation->status }}"
                                            data-created="{{ $reservation->created_at->format('d/m/Y H:i') }}"
                                            data-surat="{{ $reservation->surat_dinas }}"
                                            data-menghadap="{{ $reservation->menghadap }}"
                                            data-tanggal="{{ $reservation->tanggal_kunjungan }}"
                                            data-jam="{{ $reservation->jam_kunjungan }}"
                                            data-selesai="{{ $reservation->jam_selesai }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.reservations.edit', $reservation->id) }}"
                                            class="dropdown-item">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <!-- Approved -->
                                        @if($reservation->status == 'pending')
                                        <a class="dropdown-item btn-approve-send" data-toggle="modal"
                                            data-target="#approveSendModal" data-id="{{ $reservation->id }}"
                                            data-ticket="{{ $reservation->ticket_number }}"
                                            data-name="{{ $reservation->name }}">
                                            <i class="fas fa-paper-plane"></i> Approve
                                        </a>

                                        <!-- Reject -->
                                        <a class="dropdown-item btn-reject" data-toggle="modal"
                                            data-target="#rejectModal" data-id="{{ $reservation->id }}">
                                            <i class="fas fa-ban"></i> Reject
                                        </a>
                                        @endif

                                        @if(in_array($reservation->status, ['approved','rejected']))
                                        <a href="{{ route('reservasi.lihat-tiket', $reservation->id) }}" target="_blank"
                                            class="dropdown-item">
                                            <i class="fas fa-ticket-alt"></i> Lihat Tiket
                                        </a>
                                        @endif

                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Peminjaman --}}
        @include('admin.partials.table_peminjaman')
    </div>
</div>

<!-- Modal Approved Reservasi -->
<div class="modal fade" id="approveSendModal" tabindex="-1" role="dialog" aria-labelledby="approveSendModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveSendModalLabel">Approve Tiket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="approveSendForm" method="POST" action="#">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="menghadap">Bertemu Siapa</label>
                        <input type="text" class="form-control" id="menghadap" name="menghadap" required
                            autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                        <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="jam_kunjungan">Jam Kunjungan</label>
                        <input type="time" class="form-control" id="jam_kunjungan" name="jam_kunjungan" required>
                    </div>
                    <div class="form-group">
                        <label for="jam_selesai">Sampai Jam Berapa</label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required min="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Approved</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rejected Reservasi -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Reservation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejectForm" method="POST" action="#">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <strong>Are you sure you want to reject this reservation?</strong>
                    <input type="hidden" name="status" value="rejected">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        style="background: #334eac;">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Reservasi -->
<div class="modal fade" id="detailReservationModal" tabindex="-1" role="dialog"
    aria-labelledby="detailReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header" style="background:#334eac; color:white;">
                <h5 class="modal-title" id="detailReservationModalLabel">Detail Reservasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>No Tiket</th>
                        <td id="res-ticket"></td>
                    </tr>
                    <tr>
                        <th>Nama Tamu</th>
                        <td id="res-name"></td>
                    </tr>
                    <tr>
                        <th>Keperluan</th>
                        <td id="res-purpose"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="res-email"></td>
                    </tr>
                    <tr>
                        <th>No. Whatsapp</th>
                        <td id="res-whatsapp_number"></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td id="res-status"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td id="res-created"></td>
                    </tr>
                    <tr>
                        <th>Surat Permohonan</th>
                        <td id="res-surat"></td>
                    </tr>

                    <tr>
                        <th>Bertemu</th>
                        <td id="res-menghadap"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Kunjungan</th>
                        <td id="res-tanggal"></td>
                    </tr>
                    <tr>
                        <th>Jam Kunjungan</th>
                        <td id="res-jam"></td>
                    </tr>
                    <tr>
                        <th>Sampai Jam</th>
                        <td id="res-selesai"></td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" style="background:#334eac;"
                    data-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>

<!-- Modal Detail Pinjaman -->
<div class="modal fade" id="detailLoanModal" tabindex="-1" role="dialog" aria-labelledby="detailLoanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#334eac; color:white;">
                <h5 class="modal-title" id="detailLoanModalLabel">Detail Peminjaman</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>No Tiket</th>
                        <td id="detail-ticket"></td>
                    </tr>
                    <tr>
                        <th>Nama Peminjam</th>
                        <td id="detail-nama"></td>
                    </tr>
                    <tr>
                        <th>Instansi</th>
                        <td id="detail-instansi"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="detail-email"></td>
                    </tr>
                    <tr>
                        <th>Whatsapp</th>
                        <td id="detail-whatsapp"></td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td id="detail-item_name"></td>
                    </tr>
                    <tr>
                        <th>Jumlah Barang</th>
                        <td id="detail-item_quantity"></td>
                    </tr>
                    <tr>
                        <th>Keperluan</th>
                        <td id="detail-keperluan"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td id="detail-pinjam"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali</th>
                        <td id="detail-kembali"></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td id="detail-status"></td>
                    </tr>
                    <tr>
                        <th>Dokumen</th>
                        <td id="detail-dokumen"></td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" style="background:#334eac;"
                    data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        /* ================================
           INITIALIZE DATATABLES
        ================================= */
        $('#dataTable').DataTable({
            destroy: true,
            order: [
                [0, 'asc'], // status untuk sorting (hidden)
                [5, 'desc'] // tanggal dibuat
            ],
            columnDefs: [{
                targets: 0,
                visible: false
            }],
            pageLength: 10,
            language: {
                search: "Cari :",
                searchPlaceholder: "Cari nama / keperluan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        $('#dataTableLoans').DataTable({
            destroy: true,
            order: [
                [0, 'asc']
            ],
            pageLength: 10,
            language: {
                search: "Cari :",
                searchPlaceholder: "Cari nama / barang",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });


        /* ================================
           AUTO-HIDE SUCCESS ALERT
        ================================= */
        setTimeout(() => {
            $('#success-alert').fadeOut('slow', function () {
                $(this).remove();
            });
        }, 3000);


        /* ================================
           APPROVE & REJECT ACTION HANDLER
        ================================= */
        $('#dataTable').on('click', '.btn-approve-send', function () {
            let id = $(this).data('id');
            $('#approveSendForm').attr('action', `/admin/reservations/${id}/approve-send`);
        });

        $('#dataTable').on('click', '.btn-reject', function () {
            let id = $(this).data('id');
            $('#rejectForm').attr('action', `/admin/reservations/${id}/reject`);
        });


        /* ================================
           TIME VALIDATION
        ================================= */
        $('#jam_kunjungan').on('change', function () {
            $('#jam_selesai').attr('min', $(this).val());
        });


        /* ================================
           TOOLTIPS
        ================================= */
        $('[data-toggle="tooltip"]').tooltip();


        /* ================================
           DETAIL RESERVASI MODAL
        ================================= */
        $('#dataTable').on('click', '.btn-detail-reservation', function () {

            $('#res-ticket').text($(this).data('ticket'));
            $('#res-name').text($(this).data('name'));
            $('#res-purpose').text($(this).data('purpose'));
            $('#res-email').text($(this).data('email'));
            $('#res-whatsapp_number').text($(this).data('whatsapp_number'));
            $('#res-created').text($(this).data('created'));

            let status = $(this).data('status');
            let label =
                status === 'pending' ? '<span class="badge badge-warning">Pending</span>' :
                status === 'approved' ? '<span class="badge badge-success">Approved</span>' :
                '<span class="badge badge-danger">Rejected</span>';
            $('#res-status').html(label);

            let file = $(this).data('surat');
            $('#res-surat').html(
                file ?
                `<a href="/storage/${file}" target="_blank" class="btn btn-primary btn-sm">Lihat Surat</a>` :
                "Tidak ada file"
            );

            // Gunakan fallback string dengan ||
            $('#res-menghadap').text($(this).data('menghadap') || "-");
            $('#res-tanggal').text($(this).data('tanggal') || "-");
            $('#res-jam').text($(this).data('jam') || "-");
            $('#res-selesai').text($(this).data('selesai') || "-");
        });


        /* ================================
           DETAIL PEMINJAMAN MODAL
        ================================= */
        $('#dataTableLoans').on('click', '.btn-detail-loan', function () {

            $('#detail-ticket').text($(this).data('ticket'));
            $('#detail-nama').text($(this).data('nama'));
            $('#detail-instansi').text($(this).data('instansi'));
            $('#detail-email').text($(this).data('email'));
            $('#detail-whatsapp').text($(this).data('whatsapp'));
            $('#detail-item_name').text($(this).data('item_name'));
            $('#detail-item_quantity').text($(this).data('item_quantity'));
            $('#detail-keperluan').text($(this).data('keperluan'));
            $('#detail-pinjam').text($(this).data('pinjam') || "-");
            $('#detail-kembali').text($(this).data('kembali') || "-");

            let status = $(this).data('status');
            let label =
                status === 'pending' ? '<span class="badge badge-warning">Pending</span>' :
                status === 'approved' ? '<span class="badge badge-success">Approved</span>' :
                '<span class="badge badge-danger">Rejected</span>';
            $('#detail-status').html(label);

            let dokumen = $(this).data('dokumen');
            $('#detail-dokumen').html(
                dokumen ?
                `<a href="/storage/${dokumen}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>` :
                "Tidak ada dokumen"
            );
        });


        /* ================================
           TAB SWITCH (Kunjungan <-> Peminjaman)
        ================================= */
        function showTab(tab) {
            if (tab === 'kunjungan') {
                $('#tableKunjungan').show();
                $('#tablePeminjaman').hide();
                $('#btnKunjungan').addClass('active-tab');
                $('#btnPeminjaman').removeClass('active-tab');
                $('#btnTambahReservasi').show();
                $('#btnTambahPeminjaman').hide();
            } else {
                $('#tableKunjungan').hide();
                $('#tablePeminjaman').show();
                $('#btnKunjungan').removeClass('active-tab');
                $('#btnPeminjaman').addClass('active-tab');
                $('#btnTambahReservasi').hide();
                $('#btnTambahPeminjaman').show();
            }
        }

        let activeTab = localStorage.getItem('activeTab') || 'kunjungan';
        showTab(activeTab);

        $('#btnKunjungan').click(() => {
            showTab('kunjungan');
            localStorage.setItem('activeTab', 'kunjungan');
        });

        $('#btnPeminjaman').click(() => {
            showTab('peminjaman');
            localStorage.setItem('activeTab', 'peminjaman');
        });

    });

</script>

<style>
    .active-tab {
        background-color: white !important;
        color: #334eac !important;
    }

</style>
@endpush
