@extends('admin.layouts.app')

@section('title', 'Reservations')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Reservations</h1>
    <a href="{{ route('admin.reservations.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> New Reservation
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
    </div>
@endif

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Reservations</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover admin-table" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="display: none;">Status Order</th>
                        <th>No Tiket</th>
                        <th>Nama Tamu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Date Confirmed</th>
                        <th>Time Confirmed</th>
                        <th>Surat</th>
                        <th>Actions</th>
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
                        <td>{{ $reservation->date_confirmed ? \Carbon\Carbon::parse($reservation->date_confirmed)->format('d/m/Y') : '-' }}
                        </td>
                        <td>{{ $reservation->time_confirmed ?? '-' }}</td>
                        <td>
                            @if($reservation->surat_dinas)
                                <a href="{{ asset('storage/' . $reservation->surat_dinas) }}" target="_blank">Lihat Surat</a>
                            @else
                                Tidak ada file
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <!-- Edit -->
                                <a href="{{ route('admin.reservations.edit', $reservation->id) }}"
                                class="btn btn-warning btn-sm" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Approve (jika status pending) -->
                                @if($reservation->status == 'pending')
                                    <button type="button" class="btn btn-success btn-sm ml-2 btn-approve-send"
                                        data-toggle="modal" data-target="#approveSendModal"
                                        data-id="{{ $reservation->id }}"
                                        data-ticket="{{ $reservation->ticket_number }}"
                                        data-name="{{ $reservation->name }}"
                                        data-toggle="tooltip" title="Approve">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                @endif

                                <!-- Lihat Tiket -->
                                @if($reservation->status == 'approved')
                                    <a href="{{ route('reservasi.lihat-tiket', $reservation->id) }}"
                                    target="_blank"
                                    class="btn btn-primary btn-sm px-2 py-1 ml-2"
                                    data-toggle="tooltip" title="Lihat Tiket">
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


<!-- Modal Approve & Kirim Tiket -->
<div class="modal fade" id="approveSendModal" tabindex="-1" role="dialog" aria-labelledby="approveSendModalLabel" aria-hidden="true">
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
            <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" required>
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

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // Inisialisasi DataTables
    const table = $('#dataTable').DataTable({
        destroy: true,
        order: [
            [0, 'asc'], // kolom status tersembunyi
            [5, 'desc'] // tanggal dibuat
        ],
        columnDefs: [{
            targets: 0,
            visible: false // kolom status disembunyikan
        }],
        pageLength: 25,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan MENU data per halaman",
            info: "Menampilkan START sampai END dari TOTAL data",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    // Event handler tombol Approve
    $('#dataTable').on('click', '.btn-approve-send', function () {
        let id = $(this).data('id');
        $('#approveSendForm').attr('action', '/admin/reservations/' + id + '/approve-send');
    });

    // Validasi jam selesai tidak boleh kurang dari jam kunjungan
    $('#jam_kunjungan').on('change', function () {
        let jamKunjungan = $(this).val();
        $('#jam_selesai').attr('min', jamKunjungan);
    });

    // Inisialisasi tooltip
    $('[data-toggle="tooltip"]').tooltip();
});

$(document).ready(function () {
    // Alert sukses otomatis hilang setelah 3 detik
    setTimeout(function () {
        $('#success-alert').fadeOut('slow', function () {
            $(this).remove();
        });
    }, 3000);
});
</script>
@endpush