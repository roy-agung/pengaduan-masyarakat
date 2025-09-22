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
        Schema::disableForeignKeyConstraints();

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('user_email')->nullable()->change();
            $table->string('province');
            $table->string('regency');
            $table->string('subdistrict');
            $table->string('village');
            $table->enum('type',["kejahatan,sosial,pembangunan"]);
            $table->json('voting')->nullable();
            $table->string('image');
            $table->text('description');
            $table->boolean('statement');
            $table->timestamps();
        });
        // Schema::create('reports', function (Blueprint $table) {
        //     $table->id();
        //     $table->bigInteger('user_id')->unsigned()->references('id')->on('users');
        //     $table->string('user_email')->references('email')->on('users');
        //     $table->text('description');
        //     $table->string('province');
        //     $table->string('regency');
        //     $table->string('subdistrict');
        //     $table->string('village');
        //     $table->json('voting')->nullable();
        //     $table->integer('viewers')->default(0);
        //     $table->string('image');
        //     $table->boolean('statement');
        //     $table->timestamps();
        // });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
