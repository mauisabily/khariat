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
        Schema::table('fees', function (Blueprint $table) {
            $table->unsignedTinyInteger('month')->nullable()->after('year');
            $table->index(['member_id', 'year', 'month']);
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->enum('type', ['annual', 'registration', 'special', 'monthly'])->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('fees', function (Blueprint $table) {
            $table->dropIndex(['member_id', 'year', 'month']);
            $table->dropColumn('month');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->enum('type', ['annual', 'registration', 'special'])->after('amount');
        });
    }
};
