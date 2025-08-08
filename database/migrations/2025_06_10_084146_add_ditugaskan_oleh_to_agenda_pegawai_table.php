<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('agenda_pegawai', function (Blueprint $table) {
        $table->unsignedBigInteger('ditugaskan_oleh')->nullable()->after('pegawai_id');
    });
}

public function down()
{
    Schema::table('agenda_pegawai', function (Blueprint $table) {
        $table->dropColumn('ditugaskan_oleh');
    });
}
};
