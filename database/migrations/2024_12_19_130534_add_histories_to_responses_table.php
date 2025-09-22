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
    Schema::table('responses', function (Blueprint $table) {
        $table->json('histories')->nullable()->after('response_status'); // Tambahkan kolom JSON
    });
}

public function down(): void
{
    Schema::table('responses', function (Blueprint $table) {
        $table->dropColumn('histories');
    });
}
};
