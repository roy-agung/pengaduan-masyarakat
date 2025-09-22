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
    Schema::table('reports', function (Blueprint $table) {
        if (!Schema::hasColumn('reports', 'date')) {
            $table->date('date')->nullable(); // Tambahkan hanya jika kolom belum ada
        }
    });
}

public function down()
{
    Schema::table('reports', function (Blueprint $table) {
        if (Schema::hasColumn('reports', 'date')) {
            $table->dropColumn('date'); // Hapus hanya jika kolom ada
        }
    });
}
};
