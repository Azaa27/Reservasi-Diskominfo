@extends('admin.layouts.app')

@section('title', 'Edit Agenda')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Agenda</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.agendas.update', $agenda->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="title">Judul</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ old('title', $agenda->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="bidang">Bidang</label>
                            <input type="text" class="form-control" id="bidang" name="bidang"
                                value="{{ old('bidang', $agenda->bidang) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="start_date">Jam Mulai</label>
                            <input type="time" class="form-control" id="start_date" name="start_date"
                                value="{{ old('start_date', $agenda->start_date ? $agenda->start_date->format('H:i') : '') }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="end_date">Jam Selesai</label>
                            <input type="time" class="form-control" id="end_date" name="end_date"
                                value="{{ old('end_date', $agenda->end_date ? $agenda->end_date->format('H:i') : '') }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi"
                                value="{{ old('lokasi', $agenda->lokasi) }}">
                        </div>
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi"
                                rows="3">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.agendas.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
