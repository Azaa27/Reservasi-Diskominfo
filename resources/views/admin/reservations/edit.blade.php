@extends('admin.layouts.app')

@section('title', 'Edit Reservation')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Reservation</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="ticket_number">No. Tiket</label>
                            <input type="text" class="form-control" id="ticket_number" name="ticket_number" value="{{ old('ticket_number', $reservation->ticket_number) }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $reservation->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="instansi">Instansi</label>
                            <input type="text" class="form-control @error('instansi') is-invalid @enderror" id="instansi" name="instansi" value="{{ old('instansi', $reservation->instansi) }}" required>
                            @error('instansi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $reservation->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="whatsapp_number">WhatsApp</label>
                            <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $reservation->whatsapp_number) }}" required>
                            @error('whatsapp_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="purpose">Keperluan</label>
                            <textarea class="form-control @error('purpose') is-invalid @enderror" id="purpose" name="purpose" rows="3" required>{{ old('purpose', $reservation->purpose) }}</textarea>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="to_meet">Menghadap</label>
                            <input type="text" class="form-control @error('to_meet') is-invalid @enderror" id="to_meet" name="to_meet" value="{{ old('to_meet', $reservation->to_meet) }}" required>
                            @error('to_meet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="date_confirmed">Tanggal Konfirmasi</label>
                                <input type="date" class="form-control @error('date_confirmed') is-invalid @enderror" id="date_confirmed" name="date_confirmed" value="{{ old('date_confirmed', optional($reservation->date_confirmed)->format('Y-m-d')) }}" required>
                                @error('date_confirmed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="time_confirmed">Jam Mulai</label>
                                <input type="time" class="form-control @error('time_confirmed') is-invalid @enderror" id="time_confirmed" name="time_confirmed" value="{{ old('time_confirmed', $reservation->time_confirmed) }}" required>
                                @error('time_confirmed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="jam_selesai">Jam Selesai</label>
                                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', $reservation->jam_selesai) }}">
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $reservation->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $reservation->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $reservation->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary" style="background: #334eac;">Batal</a>
                        <button type="submit" class="btn btn-primary" style="background: #334eac;">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection