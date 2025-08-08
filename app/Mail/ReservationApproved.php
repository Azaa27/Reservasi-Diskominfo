<?php

namespace App\Mail;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
{
    // Generate PDF dari view
    $pdf = Pdf::loadView('pdf.tiket', ['reservation' => $this->reservation]);

    // Simpan PDF ke storage
    $pdfPath = storage_path('app/public/tiket/tiket-' . $this->reservation->id . '.pdf');
    $pdf->save($pdfPath);

    // Simpan path PDF ke DB (opsional)
    $this->reservation->ticket_pdf = 'tiket/tiket-' . $this->reservation->id . '.pdf';
    $this->reservation->save();

    // Kirim email dengan subject, pengirim, & PDF terlampir
    return $this->from('admin-reservasi@ciamiskab.go.id', 'Reservasi Diskominfo Ciamis')
        ->subject('Tiket Reservasi Diskominfo Ciamis')
        ->markdown('emails.reservation-approved')
        ->attach($pdfPath, [
            'as' => 'Tiket-Reservasi.pdf',
            'mime' => 'application/pdf',
        ]);
}
}
