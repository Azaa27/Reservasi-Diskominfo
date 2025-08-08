<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama', 'email', 'no_hp', 'instansi', 'keperluan', 'tanggal', 'jam', 'barcode', 'foto_wajah'
    ];
    public function feedbacks() { return $this->hasMany(Feedback::class); }
    public function attendanceLogs() { return $this->hasMany(AttendanceLog::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
}
