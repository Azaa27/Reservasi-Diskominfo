<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number', 'nama', 'email', 'no_hp', 'instansi', 'keperluan', 'tanggal', 'jam', 'barcode', 'foto_wajah'
    ];

    // Auto-generate ticket_number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guest) {
            if (empty($guest->ticket_number)) {
                $guest->ticket_number = 'TKT-' . strtoupper(Str::random(8));
            }
        });
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'guest_id');
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function latestAttendanceLog()
    {
        return $this->hasOne(AttendanceLog::class, 'guest_id')->latestOfMany();
    }
}
