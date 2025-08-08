@extends('admin.layouts.app')

@section('title', 'Detail Reservation')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Reservation</h6>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">No. Tiket</dt>
                        <dd class="col-sm-9">{{ $reservation->ticket_number }}</dd>
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $reservation->name }}</dd>
                        <dt class="col-sm-3">Keperluan</dt>
                        <dd class="col-sm-9">{{ $reservation->purpose }}</dd>
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @if($reservation->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($reservation->status == 'approved')
                                <span class="badge badge-success">Approved</span>
                            @else
                                <span class="badge badge-danger">Rejected</span>
                            @endif
                        </dd>
                        <dt class="col-sm-3">Tanggal Konfirmasi</dt>
                        <dd class="col-sm-9">{{ $reservation->date_confirmed ? \Carbon\Carbon::parse($reservation->date_confirmed)->format('d/m/Y') : '-' }}</dd>
                        <dt class="col-sm-3">Waktu Konfirmasi</dt>
                        <dd class="col-sm-9">{{ $reservation->time_confirmed ?? '-' }}</dd>
                    </dl>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
