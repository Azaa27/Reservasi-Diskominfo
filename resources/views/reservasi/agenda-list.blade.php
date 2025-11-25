@push('styles')
<style>
    /* Agenda Mendatang Modern Responsive */
    .agenda-list-modern {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px 0 rgba(37, 99, 235, 0.08);
        padding: 1.5rem 1.5rem 1.2rem 1.5rem;
        margin-bottom: 2rem;
        width: 100%;
        max-width: 1280px;
        min-width: 0;
        min-height: 0;
        margin-left: auto;
        margin-right: auto;
        box-sizing: border-box;
    }

    .agenda-list-modern-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1f2937;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        margin-bottom: 0.7rem;
    }

    .agenda-list-modern-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        border-bottom: 1px solid #f1f3f9;
        padding: 0.6rem 0 0.6rem 0;
        position: relative;
    }

    .agenda-list-modern-item::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 1px;
        background: #f1f3f9;
        z-index: 1;
    }

    .agenda-list-modern-item:last-child::after {
        display: none;
    }

    .agenda-list-modern-item:last-child {
        border-bottom: none;
    }

    .agenda-list-modern-date {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 100%;
    }

    .agenda-list-modern-day {
        color: #2563EB;
        font-weight: 700;
        font-size: 1.25rem;
        line-height: 1;
    }

    .agenda-list-modern-month {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 500;
    }

    .agenda-list-modern-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .agenda-dot-blue {
        background: #2563EB;
    }

    .agenda-dot-red {
        background: #E11D48;
    }

    .agenda-dot-green {
        background: #059669;
    }

    .agenda-dot-purple {
        background: #A855F7;
    }

    .agenda-dot-orange {
        background: #F59E42;
    }

    .agenda-list-modern-time {
        color: #22223B;
        font-size: 0.92rem;
        font-weight: 600;
    }

    .agenda-list-modern-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .agenda-list-modern-location {
        font-size: 0.9rem;
        color: #6b7280;
    }

    @media (max-width: 1200px) {
        .agenda-list-modern {
            max-width: 98vw;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    @media (max-width: 900px) {
        .agenda-list-modern {
            max-width: 100vw;
            padding-left: 0.7rem;
            padding-right: 0.7rem;
        }

        .agenda-list-modern-title {
            font-size: 1.1rem;
        }

        .agenda-list-modern-item {
            gap: 0.7rem;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .agenda-list-modern-date {
            min-width: 28px;
        }

        .agenda-list-modern-day {
            font-size: 1.05rem;
        }

        .agenda-list-modern-month {
            font-size: 0.7rem;
        }

        .agenda-list-modern-location {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 600px) {
        .agenda-list-modern {
            padding: 0.5rem 0.1rem 0.5rem 0.1rem;
            border-radius: 8px;
            max-width: 99vw;
            min-width: 0;
            overflow-x: auto;
        }

        .agenda-list-modern-title {
            font-size: 1.15rem;
        }

        .agenda-list-modern-item {
            gap: 1rem;
            padding-left: 0.1rem;
            padding-right: 0.1rem;
            flex-direction: row;
            align-items: flex-start;
            min-height: 44px;
            font-size: 1rem;
        }

        .agenda-list-modern-date {
            min-width: 34px;
            flex-direction: column;
            margin-bottom: 0;
            margin-right: 0;
            justify-content: center;
            align-items: center;
            gap: 0;
        }

        .agenda-list-modern-day {
            font-size: 1.25rem;
        }

        .agenda-list-modern-month {
            font-size: 0.8rem;
        }

        .agenda-list-modern-dot {
            width: 9px;
            height: 9px;
            margin-right: 5px;
        }

        .agenda-list-modern-time {
            font-size: 0.92rem;
        }

        .agenda-list-modern-title {
            margin-bottom: 2px;
            font-size: 1.05rem;
        }

        .agenda-list-modern-location {
            font-size: 0.9rem;
        }
    }

</style>
@endpush

<div class="agenda-list-modern">
    <div class="agenda-list-modern-title"
        style="font-size:1.35rem; margin-bottom:1.1rem; padding-left:0.5rem; padding-right:1rem;">Agenda Mendatang</div>
    <div style="padding-right:0.2rem;">
        @forelse($agendas as $agenda)
        <div class="agenda-list-modern-item" style="padding:0.7rem 0 0.7rem 0; min-height:54px; align-items:center;">
            <div class="agenda-list-modern-date">
                <span class="agenda-list-modern-day">{{ Carbon\Carbon::parse($agenda->start_date)->format('d') }}</span>
                <span
                    class="agenda-list-modern-month">{{ Carbon\Carbon::parse($agenda->start_date)->format('M') }}</span>
            </div>
            <div class="flex-1">
                <div class="mb-1">
                    <span class="agenda-list-modern-dot {{ 
              $agenda->bidang == 'Sekretariat' ? 'agenda-dot-blue' :
              ($agenda->bidang == 'Informasi' ? 'agenda-dot-green' :
              ($agenda->bidang == 'Komunikasi' ? 'agenda-dot-orange' :
              ($agenda->bidang == 'Statistik' ? 'agenda-dot-red' :
              ($agenda->bidang == 'Persandian' ? 'agenda-dot-purple' : 'agenda-dot-blue'))))
            }}"></span>
                    <span class="agenda-list-modern-time">
                        {{ Carbon\Carbon::parse($agenda->start_date)->format('H:i') }}
                        @if($agenda->end_date)
                        - {{ Carbon\Carbon::parse($agenda->end_date)->format('H:i') }}
                        @endif
                    </span>
                </div>
                <div class="agenda-list-modern-title">{{ $agenda->title }}</div>
                <div class="agenda-list-modern-location">
                    {{ $agenda->location ?? $agenda->lokasi ?? 'Lokasi tidak ditentukan' }}</div>
            </div>
        </div>
        @empty
        <div class="text-center py-8">
            <p class="text-gray-500">Belum ada agenda yang terjadwal</p>
        </div>
        @endforelse
    </div>
</div>
