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
        Schema::create('user_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_filename');
            $table->string('stored_filename')->unique();
            $table->string('file_path', 500);
            $table->string('file_type')->nullable();
            $table->bigInteger('file_size');
            $table->string('file_category', 100)->nullable();
            $table->boolean('is_public')->default(false);
            $table->text('description')->nullable();
            $table->string('uploaded_via', 100)->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('file_category');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_files');
    }
};
