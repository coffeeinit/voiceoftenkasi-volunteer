<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_id')->constrained()->cascadeOnDelete();
            $table->string('day_type', 10)->default('normal'); // 'normal' or 'event'
            $table->timestamp('check_in_at');
            $table->timestamp('check_out_at')->nullable();
            $table->string('source', 10)->default('manual'); // 'manual' or 'qr'
            $table->foreignId('logged_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();

            // Fast lookup of a volunteer's currently-open session (check_out_at is null).
            $table->index(['volunteer_id', 'check_out_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
