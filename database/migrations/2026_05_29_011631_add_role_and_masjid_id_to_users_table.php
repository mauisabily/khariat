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
            $table->enum('role', ['superadmin', 'admin'])->default('admin')->after('password');
            $table->foreignId('masjid_id')->nullable()->after('role')->constrained()->onDelete('cascade');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['masjid_id']);
            $table->dropColumn(['role', 'masjid_id']);
            $table->dropSoftDeletes();
        });
    }
};
