<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->string('item_name')->after('whatsapp');
            $table->integer('item_quantity')->after('item_name');
            $table->date('borrow_date')->nullable()->after('item_quantity'); // ✅ bisa kosong
            $table->date('return_date')->nullable()->after('borrow_date');   // ✅ bisa kosong
        });
    }

   public function down()
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->dropColumn(['item_name', 'item_quantity', 'borrow_date', 'return_date']);
        });
    }
};
