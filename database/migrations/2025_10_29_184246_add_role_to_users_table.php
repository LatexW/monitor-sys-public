<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->after('password');
            $table->string('profile_image')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('profile_image');
            $table->timestamp('last_activity_at')->nullable()->after('is_active');
            
            $table->index('role');
            $table->index('last_activity_at');
        });
        
        // Add check constraint for role on databases that support it (skip SQLite)
        $driver = DB::getDriverName();
        if ($driver !== 'sqlite') {
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('user', 'admin'))");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop check constraint if supported (skip on SQLite)
            if (DB::getDriverName() !== 'sqlite') {
                DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            }
            $table->dropIndex(['role']);
            $table->dropIndex(['last_activity_at']);
            $table->dropColumn(['role', 'profile_image', 'is_active', 'last_activity_at']);
        });
    }
};
