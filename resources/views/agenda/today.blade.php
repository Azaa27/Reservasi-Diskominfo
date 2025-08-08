@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="text-center mb-6">
        <h1 class="text-3xl font-bold text-indigo-700">Agenda Hari Ini</h1>
        <div id="clock" class="mt-2 text-xl text-gray-600 animate-pulse"></div>
    </div>

    @if($events->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 text-yellow-700 text-center rounded">
            Tidak ada agenda untuk hari ini.
        </div>
    @else
        <ul class="space-y-4">
            @foreach ($events as $event)
                <li class="p-5 bg-white border border-gray-200 rounded-xl shadow hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-800">
                            📌 {{ $event->title }}
                        </h2>
                        <span class="text-sm text-gray-500">
                            🕒 {{ \Carbon\Carbon::parse($event->start_date)->format('H:i') }}
                        </span>
                    </div>
                    @if($event->description)
                        <p class="mt-2 text-sm text-gray-600">{{ $event->description }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // JAM REAL-TIME
    function updateClock() {
        const now = new Date();
        const clock = document.getElementById('clock');
        if (clock) {
            clock.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // NOTIFIKASI & VOICE
    document.addEventListener('DOMContentLoaded', () => {
        if (Notification.permission !== "granted") {
            Notification.requestPermission();
        }
    });

    const events = @json($events);
    const remindedAgendaIds = new Set();

    function speak(text) {
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 1;
            window.speechSynthesis.speak(utterance);
        }
    }

    function notify(title, body) {
        if (Notification.permission === "granted") {
            new Notification(title, { body });
        }
    }

    function checkReminders() {
    const now = new Date();

    events.forEach(event => {
        const eventTime = new Date(event.start_date);
        const diffMinutes = (eventTime - now) / 1000 / 60;

        // Reminder 30 menit sebelumnya
        if (diffMinutes > 0 && diffMinutes <= 30 && !remindedAgendaIds.has(event.id)) {
            const timeString = eventTime.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const message = `Pengingat. Agenda ${event.title} akan dimulai pukul ${timeString}`;
            speak(message);
            notify("Pengingat Agenda", message);
            remindedAgendaIds.add(event.id);
        }
    });
}

    setInterval(checkReminders, 60000);
    checkReminders();
</script>
@endsection
