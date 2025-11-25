@extends('admin.layouts.app')

@section('title', 'Agenda Tamu')

@section('content')

<style>
    .bg-blue {
        background-color: #334eac !important;
        color: #fff !important;
    }
    .btn-blue {
        background-color: #334eac;
        color: #fff;
        border: none;
    }
    .btn-blue:hover {
        background-color: #334eac;
        color: #fff;
    }
    .border-blue {
        border-color: #334eac !important;
    }
    .text-blue {
        color: #334eac !important;
    }
    .card-header.bg-blue h6 {
        color: #fff;
    }
    .pagination .page-item.active .page-link {
        background-color: #334eac;
        border-color: #334eac;
        color: #fff;
    }
    .pagination .page-link {
        color: #334eac;
        border: 1px solid #334eac;
    }
    .pagination .page-link:hover {
        background-color: #334eac;
        color: #fff;
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background: #334eac;">
        <h6 class="m-0 font-weight-bold" style="color: #fff;">Data Agenda Tamu</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover admin-table" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Tanggal Kunjungan</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Keperluan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->date_confirmed }}</td>
                            <td>{{ $reservation->name }}</td>
                            <td>{{ $reservation->instansi }}</td>
                            <td>{{ $reservation->purpose }}</td>
                            <td class="text-center">
                                @if(in_array($reservation->status, ['approved', 'rejected']))
                                    <a href="{{ route('reservasi.lihat-tiket', $reservation->id) }}" target="_blank"
                                       class="btn btn-primary btn-sm px-2 py-1 mx-1" data-toggle="tooltip" title="Lihat Tiket">
                                        <i class="fas fa-ticket-alt fa-xs" style="font-size:15px;"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada agenda mendatang</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>
@endpush