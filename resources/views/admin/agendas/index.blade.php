@extends('admin.layouts.app')

@section('title', 'Agendas')

@section('content')

<style>
    .bg-purple {
        background-color: #6f42c1 !important; /* Bootstrap's purple */
        color: #fff !important;
    }

    .btn-purple {
        background-color: #6f42c1;
        color: #fff;
        border: none;
    }

    .btn-purple:hover {
        background-color: #5a32a3;
        color: #fff;
    }

    .border-purple {
        border-color: #6f42c1 !important;
    }

    .text-purple {
        color: #6f42c1 !important;
    }

    .card-header.bg-purple h6 {
        color: #fff;
    }

    /* Tombol Pagination Aktif */
    .pagination .page-item.active .page-link {
        background-color: #6f42c1; /* Ungu Bootstrap */
        border-color: #6f42c1;
        color: #fff;
    }

    /* Tombol Pagination Biasa */
    .pagination .page-link {
        color: #6f42c1;
        border: 1px solid #6f42c1;
    }

    .pagination .page-link:hover {
        background-color: #6f42c1;
        color: #fff;
    }
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Agendas</h1>
    <a href="{{ route('admin.agendas.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-purple shadow-sm">
    <i class="fas fa-plus fa-sm text-white-50"></i> New Agenda
</a>

</div>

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
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-purple">Data Agendas</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover admin-table" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Agenda</th>
                        <th>Bidang</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agendas as $agenda)
                    <tr>
                        <td>{{ $agenda->title }}</td>
                        <td>{{ $agenda->bidang }}</td>
                        <td>{{ $agenda->start_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $agenda->end_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $agenda->lokasi ?? '-' }}</td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm btn-detail-agenda"
                                data-toggle="modal" data-target="#agendaDetailModal"
                                data-title="{{ $agenda->title }}"
                                data-bidang="{{ $agenda->bidang }}"
                                data-start="{{ $agenda->start_date->format('d/m/Y H:i') }}"
                                data-end="{{ $agenda->end_date->format('d/m/Y H:i') }}"
                                data-deskripsi="{{ $agenda->deskripsi ?? '-' }}"
                                data-lokasi="{{ $agenda->lokasi ?? '-' }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ route('admin.agendas.edit', $agenda->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.agendas.destroy', $agenda->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this agenda?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Agenda -->
<div class="modal fade" id="agendaDetailModal" tabindex="-1" role="dialog" aria-labelledby="agendaDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="agendaDetailModalLabel">Detail Agenda</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <dl class="row">
          <dt class="col-sm-4">Judul</dt>
          <dd class="col-sm-8" id="modalAgendaTitle"></dd>
          <dt class="col-sm-4">Bidang</dt>
          <dd class="col-sm-8" id="modalAgendaBidang"></dd>
          <dt class="col-sm-4">Mulai</dt>
          <dd class="col-sm-8" id="modalAgendaStart"></dd>
          <dt class="col-sm-4">Selesai</dt>
          <dd class="col-sm-8" id="modalAgendaEnd"></dd>
          <dt class="col-sm-4">Lokasi</dt>
          <dd class="col-sm-8" id="modalAgendaLokasi"></dd>
          <dt class="col-sm-4">Deskripsi</dt>
          <dd class="col-sm-8" id="modalAgendaDeskripsi"></dd>
        </dl>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
        $('.btn-detail-agenda').on('click', function() {
            $('#modalAgendaTitle').text($(this).data('title'));
            $('#modalAgendaBidang').text($(this).data('bidang'));
            $('#modalAgendaStart').text($(this).data('start'));
            $('#modalAgendaEnd').text($(this).data('end'));
            $('#modalAgendaDeskripsi').text($(this).data('deskripsi'));
            $('#modalAgendaLokasi').text($(this).data('lokasi'));
        });
    });
</script>
@endpush
