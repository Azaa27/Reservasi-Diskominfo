<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'name', 'instansi', 'email', 'whatsapp_number', 'purpose',
        'surat_dinas', 'to_meet', 'date_confirmed', 'time_confirmed',
        'jam_selesai', 'status', 'ticket_number'
    ];

    public function tamu($id)
    {
        $reservation = Reservation::findOrFail($id);

        return view('admin.reservations.tiket', compact('reservation'));
    }
}
