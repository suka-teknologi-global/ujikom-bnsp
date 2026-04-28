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
        Schema::create('nomor_sertifikat_counter', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO INCREMENT
            $table->year('tahun')->nullable();
            $table->unsignedBigInteger('instansis_id')->nullable();
            $table->integer('first_number')->default(1);
            $table->integer('current_number')->default(0);
            $table->integer('last_number')->default(0);
            $table->timestamps();
            $table->foreign('instansis_id')
                ->references('id')
                ->on('instansis')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_sertifikat_counter');
    }
};
