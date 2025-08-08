@extends('admin.layouts.app')

@section('title', 'Detail Agenda')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Agenda</h6>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Judul</dt>
                        <dd class="col-sm-9">{{ $agenda->title }}</dd>
                        <dt class="col-sm-3">Tanggal</dt>
                        <dd class="col-sm-9">{{ $agenda->date }}</dd>
                        <dt class="col-sm-3">Waktu</dt>
                        <dd class="col-sm-9">{{ $agenda->time }}</dd>
                        <dt class="col-sm-3">Tempat</dt>
                        <dd class="col-sm-9">{{ $agenda->location }}</dd>
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $agenda->description }}</dd>
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @if($agenda->status == 'active')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </dd>
                    </dl>
                    <a href="{{ route('admin.agendas.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
