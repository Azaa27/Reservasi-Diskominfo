<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
        'bidang',
        'no_whatsapp',
    ];

    public function agendas()
{
    return $this->belongsToMany(Agenda::class);
}
}
