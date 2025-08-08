<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WhatsappSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'wa_number',
        'agenda_id',
        'last_interaction',
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }
}
