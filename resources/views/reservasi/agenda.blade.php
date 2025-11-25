@extends('layouts.app')
@push('styles')
<style>
    #calendar,
    .fc {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        background: #fff;
        border-radius: 20px;
    }

    .fc .fc-col-header-cell {
        background: #fff;
        border: none;
        border-bottom: 1.5px solid #e5e7eb;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        font-weight: 600;
        color: #6b7280;
        font-size: 1.18rem;
        padding: 18px 0 14px 0;
        letter-spacing: 0.01em;
        text-align: center;
    }

    .fc .fc-daygrid-day {
        background: #fff;
        border: 1.5px solid #e5e7eb;
        border-top: none;
        border-left: none;
        min-height: 110px;
        height: 110px;
        padding: 0;
        vertical-align: top;
        position: relative;
        transition: none;
    }

    .fc .fc-daygrid-day:last-child {
        border-right: 1.5px solid #e5e7eb;
    }

    .fc .fc-daygrid-day.fc-day-other {
        background: #fafbfc;
        color: #cbd5e1;
    }

    .fc .fc-daygrid-day-number {
        font-size: 0.98rem;
        font-weight: 500;
        color: #6b7280;
        margin: 0;
        padding: 12px 0 0 16px;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        background: none;
        z-index: 2;
        position: relative;
    }

    .fc .fc-day-today {
        background: #f1f5fd !important;
        border-radius: 0;
        box-shadow: none;
        border: 1.5px solid #2563eb !important;
    }

    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        color: #2563eb;
        font-weight: 700;
    }

    .fc .fc-daygrid-event {
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 0.97rem;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        font-weight: 500;
        margin: 0 0 0 0;
        padding: 0 0 0 0;
        line-height: 1.5;
        min-height: unset;
        border-radius: 0;
    }

    .fc .fc-daygrid-event-dot {
        display: none;
    }

    .fc-event-blue {
        color: #2563eb !important;
    }

    .fc-event-green {
        color: #059669 !important;
    }

    .fc-event-red {
        color: #e11d48 !important;
    }

    .fc-event-yellow {
        color: #f59e42 !important;
    }

    .fc-event-purple {
        color: #a855f7 !important;
    }

    .fc .fc-daygrid-day:hover,
    .fc .fc-daygrid-day.fc-day-today:hover {
        background: #f1f5fd !important;
        box-shadow: none !important;
    }

    @media (max-width: 900px) {
        .fc .fc-daygrid-day {
            min-height: 80px;
            height: 80px;
        }
    }

    @media (max-width: 640px) {
        .fc .fc-daygrid-day {
            min-height: 56px;
            height: 56px;
        }

        .fc .fc-col-header-cell {
            font-size: 1rem;
            padding: 10px 0 8px 0;
        }

        .fc .fc-daygrid-day-number {
            font-size: 0.92rem;
            padding: 7px 0 0 8px;
        }
    }

    #calendar .fc {
        border-radius: 0 !important;
    }

    .fc .fc-daygrid-day:focus {
        outline: none;
        box-shadow: none;
    }

    .fc .fc-scrollgrid,
    .fc .fc-daygrid-day-bg,
    .fc .fc-daygrid-day-frame,
    .fc .fc-daygrid-day-top,
    .fc .fc-daygrid-day-bottom {
        border-radius: 0 !important;
        background: none !important;
        box-shadow: none !important;
    }

    .fc .fc-daygrid-day.fc-day-past,
    .fc .fc-daygrid-day.fc-day-other {
        color: #cbd5e1;
    }

    .fc .fc-daygrid-day.fc-day-future {
        color: #22223B;
    }

    .fc .fc-daygrid-day.fc-day-selected {
        background: #e8f0fe;
    }

    .fc .fc-daygrid-day.fc-day-sat,
    .fc .fc-daygrid-day.fc-day-sun {
        background: #fff;
    }

    .fc .fc-daygrid-day.fc-day-other .fc-daygrid-day-number {
        color: #cbd5e1;
    }

    .fc .fc-toolbar-title:empty:before {
        content: 'Bulan Ini';
    }

</style>
@endpush
@section('content')
@include('reservasi.agenda-calendar')
<div class="w-full flex flex-col md:flex-row md:items-start gap-8 md:gap-12 mb-10"
    style="max-width: 1150px; margin: 0 auto;">
    <div style="flex: 3 1 0%; min-width:0;">
        @include('reservasi.agenda-list')
    </div>
    <div style="flex: 2 1 0%; min-width:260px; max-width:370px;">
        @include('reservasi.informasi')
    </div>
</div>
@endsection
