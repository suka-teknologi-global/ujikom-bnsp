<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove the foreign key first because MySQL may be using the old unique index
        // to support it. The replacement unique index will support the key again.
        Schema::table('presensi_attempts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('presensi_attempts', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'uji_kompetensi_id']);
            $table->unsignedSmallInteger('attempt_number')->default(1)->after('uji_kompetensi_id');
            $table->timestamp('requested_at')->nullable()->after('submitted_at');
            $table->foreignId('approved_by')->nullable()->after('requested_at')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');
            $table->unique(['user_id', 'uji_kompetensi_id', 'attempt_number'], 'presensi_attempts_user_uji_attempt_unique');
            $table->index(['status', 'requested_at']);
        });

        Schema::table('presensi_attempts', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('presensi_attempts', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropForeign(['user_id']);
            $table->dropUnique('presensi_attempts_user_uji_attempt_unique');
            $table->dropIndex(['status', 'requested_at']);
            $table->dropColumn(['attempt_number', 'requested_at', 'approved_by', 'approved_at', 'rejection_reason']);
            $table->index('user_id', 'presensi_attempts_user_id_index');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
