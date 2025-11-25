<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $table = 'attendance_logs';

    protected $fillable = [
        'guest_id',
        'reservation_id',
        'waktu_checkin',
        'waktu_checkout',
        'foto_wajah',
        'status'
    ];

    protected $casts = [
        'waktu_checkin' => 'datetime',
        'waktu_checkout' => 'datetime',
    ];

    /**
     * Relasi ke Guest
     */
    public function guest()
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    /**
     * Relasi ke Reservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * Scope untuk filter hanya yang sudah check-in
     */
    public function scopeCheckedIn($query)
    {
        return $query->whereNotNull('waktu_checkin');
    }

    /**
     * Scope untuk filter hanya yang sudah checkout
     */
    public function scopeCheckedOut($query)
    {
        return $query->whereNotNull('waktu_checkout');
    }

    /**
     * Apakah masih berada di lokasi (belum checkout)?
     */
    public function isPresent()
    {
        return $this->waktu_checkin && is_null($this->waktu_checkout);
    }
}
