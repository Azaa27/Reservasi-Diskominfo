<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    protected $fillable = [
        'name', 'instansi', 'email', 'whatsapp_number', 'purpose',
        'surat_dinas', 'to_meet', 'date_confirmed',
        'time_confirmed', 'jam_selesai', 'status', 'ticket_number'
    ];  

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'reservation_id');
    }

    public function latestAttendanceLog()
    {
        return $this->hasOne(AttendanceLog::class, 'reservation_id')->latestOfMany();
    }

    public function getCheckedInAttribute()
    {
        return $this->latestAttendanceLog?->waktu_checkin !== null;
    }

    public function getCheckedOutAttribute()
    {
        return $this->latestAttendanceLog?->waktu_checkout !== null;
    }

    public function getCheckedInAtAttribute()
    {
        return $this->latestAttendanceLog?->waktu_checkin;
    }

    public function getCheckedOutAtAttribute()
    {
        return $this->latestAttendanceLog?->waktu_checkout;
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function agenda()
    {
        return $this->hasOne(Agenda::class);
    }
}
