<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'bidang',
        'deskripsi',
        'lokasi',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

   public function pegawai()
{
    return $this->belongsToMany(Pegawai::class)
        ->withPivot('ditugaskan_oleh');

}
public function penugas()
{
    return $this->belongsTo(Pegawai::class, 'ditugaskan_oleh');
}

// Accessor untuk kompatibilitas field name
public function getDescriptionAttribute()
{
    return $this->attributes['description'] ?? $this->attributes['deskripsi'] ?? null;
}

public function getLocationAttribute()
{
    return $this->attributes['location'] ?? $this->attributes['lokasi'] ?? null;
}
public function reservation()
{
    return $this->belongsTo(Reservation::class);
}
}