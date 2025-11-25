<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->string('barang')->nullable()->after('instansi');
            $table->integer('jumlah')->nullable()->after('barang');
            $table->date('tanggal_pinjam')->nullable()->after('jumlah');
            $table->date('tanggal_kembali')->nullable()->after('tanggal_pinjam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->dropColumn(['barang', 'jumlah', 'tanggal_pinjam', 'tanggal_kembali']);
        });
    }
};
    