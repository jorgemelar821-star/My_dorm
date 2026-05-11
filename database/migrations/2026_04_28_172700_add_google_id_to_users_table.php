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
        Schema::table('users', function (Blueprint $table) {
            // Add google_id column (nullable, unique)
            $table->string('google_id')->nullable()->unique()->after('email');

            // Add is_verified column (for Google verified emails)
            $table->boolean('is_verified')->default(false)->after('google_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove the columns
            $table->dropColumn(['google_id', 'is_verified']);
        });
    }
};
