@component('mail::message')
# Reservasi Disetujui 🎉

Halo **{{ $reservation->name }}**,

Reservasi Anda telah **disetujui**.

**Detail Reservasi:**

- 📆 Tanggal: {{ \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y') }}
- ⏰ Jam: {{ \Carbon\Carbon::parse($reservation->time_confirmed)->format('H:i') }}
- 👨‍💼 Silahkan Menemui: {{ $reservation->to_meet }}
- 📝 Keperluan: {{ $reservation->purpose }}

@component('mail::button', ['url' => asset('storage/' . $reservation->ticket_pdf)])
Lihat Tiket Reservasi
@endcomponent   

Terima kasih,
**Diskominfo Kabupaten Ciamis**
@endcomponent
