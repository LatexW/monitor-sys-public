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
        Schema::create('idle_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('session_id');
            $table->smallInteger('warning_level'); // 1, 2, 3
            $table->timestamp('idle_started_at');
            $table->timestamp('warning_sent_at')->nullable();
            $table->timestamp('logged_out_at')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('resumed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('session_id');
            $table->index('idle_started_at');
            $table->index('warning_level');
            $table->index(['user_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('idle_sessions');
    }
};
