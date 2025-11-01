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
        Schema::create('penalties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reason');
            $table->integer('penalty_count')->default(1);
            $table->foreignId('idle_session_id')->nullable()->constrained()->onDelete('set null');
            $table->date('penalty_date');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('penalty_date');
            $table->index(['user_id', 'penalty_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penalties');
    }
};
