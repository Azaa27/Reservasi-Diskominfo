<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    // Tambahkan ini supaya Laravel tahu pakai tabel 'pinjaman'
    protected $table = 'pinjaman';

    // Kolom yang bisa diisi (sesuaikan dengan tabel)
    protected $fillable = [
        'nomor_pinjaman',
        'nama_peminjam',
        'instansi',
        'email',
        'whatsapp',
        'item_name',
        'item_quantity',
        'borrow_date',
        'return_date',
        'keperluan',
        'dokumen',
        'status',
    ];
}
