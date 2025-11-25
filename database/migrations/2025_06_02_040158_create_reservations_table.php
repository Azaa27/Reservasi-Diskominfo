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
        Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('instansi')->nullable();
        $table->string('email');
        $table->text('purpose');
        $table->string('surat_dinas'); // path file
        $table->string('to_meet')->nullable(); // admin input
        $table->date('date_confirmed')->nullable();
        $table->time('time_confirmed')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected', 'gagal'])->default('pending');
        $table->string('ticket_pdf')->nullable(); // path file PDF
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
