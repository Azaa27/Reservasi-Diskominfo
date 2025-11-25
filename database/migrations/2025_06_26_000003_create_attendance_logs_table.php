<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->onDelete('cascade');
            $table->dateTime('waktu_checkin');
            $table->dateTime('waktu_checkout')->nullable();
            $table->string('foto_wajah')->nullable(); // path file foto saat check-in
            $table->enum('status', ['hadir', 'pulang'])->default('hadir');
            $table->timestamps();

            $table->index('waktu_checkin');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};