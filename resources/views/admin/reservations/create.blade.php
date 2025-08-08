@extends('admin.layouts.app')

@section('title', 'Create New Reservation')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Create New Reservation</h1>
    <a href="{{ route('admin.reservations.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reservations
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Reservation Information</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.reservations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="instansi">Instansi</label>
                        <input type="text" class="form-control @error('instansi') is-invalid @enderror"
                               id="instansi" name="instansi" value="{{ old('instansi') }}" required>
                        @error('instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="whatsapp_number">Nomor WhatsApp</label>
                        <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror"
                               id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required
                               placeholder="Contoh: 62812345678">
                        @error('whatsapp_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="purpose">Purpose</label>
                <textarea class="form-control @error('purpose') is-invalid @enderror"
                          id="purpose" name="purpose" rows="3" required>{{ old('purpose') }}</textarea>
                @error('purpose')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="surat_dinas">Surat Dinas</label>
                <input type="file" class="form-control-file @error('surat_dinas') is-invalid @enderror"
                       id="surat_dinas" name="surat_dinas" accept=".pdf,.jpg,.png">
                <small class="form-text text-muted">Upload file PDF, JPG, atau PNG (maksimal 2MB)</small>
                @error('surat_dinas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="to_meet">To Meet</label>
                <input type="text" class="form-control @error('to_meet') is-invalid @enderror"
                       id="to_meet" name="to_meet" value="{{ old('to_meet') }}" required>
                @error('to_meet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_confirmed">Date Confirmed</label>
                        <input type="date" class="form-control @error('date_confirmed') is-invalid @enderror"
                               id="date_confirmed" name="date_confirmed" value="{{ old('date_confirmed') }}" required>
                        @error('date_confirmed')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="time_confirmed">Time Confirmed</label>
                        <input type="time" class="form-control @error('time_confirmed') is-invalid @enderror"
                               id="time_confirmed" name="time_confirmed" value="{{ old('time_confirmed') }}" required>
                        @error('time_confirmed')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Create Reservation</button>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
