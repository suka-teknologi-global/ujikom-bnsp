<?php

use App\Models\User;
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
        Schema::table('list_siswa_ujikoms', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['asesor_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('asesor_id')->references('id')->on('list_asesor_ujikoms')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('list_siswa_ujikoms', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['asesor_id']);
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->nullOnUpdate();
            $table->foreign('asesor_id')->references('id')->on('list_asesor_ujikoms')->nullOnDelete()->nullOnUpdate();
        });
    }
};
