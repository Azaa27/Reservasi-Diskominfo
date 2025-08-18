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

</style>
@endpush

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Reservations</h1>
    <a href="{{ route('admin.reservations.create') }}"
        class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> New Reservation
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
    {{ session('success') }}
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Reservations</h6>
    </div>
    <div class="card-body">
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
                        <th>Surat Dinas</th>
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
                            <div class="d-flex justify-content-center align-items-center">
                                <a href="{{ route('admin.reservations.edit', $reservation->id) }}"
                                    class="btn btn-warning btn-sm mx-1" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                @if($reservation->status == 'pending')
                                <button type="button" class="btn btn-success btn-sm mx-1 btn-approve-send"
                                    data-toggle="modal" data-target="#approveSendModal" data-id="{{ $reservation->id }}"
                                    data-ticket="{{ $reservation->ticket_number }}" data-name="{{ $reservation->name }}"
                                    data-toggle="tooltip" title="Approve">
                                    <i class="fas fa-paper-plane"></i>
                                </button>

                                <button type="button" class="btn btn-danger btn-sm mx-1 btn-reject" data-toggle="modal"
                                    data-target="#rejectModal" data-id="{{ $reservation->id }}" data-toggle="tooltip"
                                    title="Reject">
                                    <i class="fas fa-ban"></i>

                                </button>
                                @endif

                                @if(in_array($reservation->status, ['approved', 'rejected']))
                                <a href="{{ route('reservasi.lihat-tiket', $reservation->id) }}" target="_blank"
                                    class="btn btn-primary btn-sm px-2 py-1 mx-1" data-toggle="tooltip"
                                    title="Lihat Tiket">
                                    <i class="fas fa-ticket-alt fa-xs" style="font-size:15px;"></i>
                                </a>
                                @endif

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="approveSendModal" tabindex="-1" role="dialog" aria-labelledby="approveSendModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveSendModalLabel">Approve & Kirim Tiket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="approveSendForm" method="POST" action="#">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>Are you sure you would like to do this?</strong>
                    </div>
                    <div class="form-group">
                        <label for="menghadap">Menghadap Siapa</label>
                        <input type="text" class="form-control" id="menghadap" name="menghadap" required>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Initialize DataTables
        const table = $('#dataTable').DataTable({
            destroy: true,
            order: [
                [0, 'asc'], // hidden status column
                [5, 'desc'] // created date
            ],
            columnDefs: [{
                targets: 0,
                visible: false // status column is hidden
            }],
            pageLength: 25,
            language: {
                search: "Cari :",
                searchPlaceholder: "Cari nama / keperluan", // placeholder input pencarian
                lengthMenu: "Tampilkan MENU data per halaman",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        // Event handler for Approve button
        $('#dataTable').on('click', '.btn-approve-send', function () {
            let id = $(this).data('id');
            $('#approveSendForm').attr('action', '/admin/reservations/' + id + '/approve-send');
        });

        // Event handler for Reject button
        $('#dataTable').on('click', '.btn-reject', function () {
            let id = $(this).data('id');
            $('#rejectForm').attr('action', '/admin/reservations/' + id + '/reject');
        });

        // Validation for end time not to be less than start time
        $('#jam_kunjungan').on('change', function () {
            let jamKunjungan = $(this).val();
            $('#jam_selesai').attr('min', jamKunjungan);
        });

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });

    $(document).ready(function () {
        // Auto-hide success alert after 3 seconds
        setTimeout(function () {
            $('#success-alert').fadeOut('slow', function () {
                $(this).remove();
            });
        }, 3000);
    });

</script>
@endpush
