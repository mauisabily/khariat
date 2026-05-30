<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('masjid_settings', function (Blueprint $table) {
            $table->boolean('dep_spouse')->default(true)->after('collection_frequency');
            $table->boolean('dep_child')->default(true)->after('dep_spouse');
            $table->integer('dep_child_max_age')->default(18)->after('dep_child');
            $table->boolean('dep_child_unmarried_only')->default(true)->after('dep_child_max_age');
            $table->boolean('dep_parent')->default(false)->after('dep_child_unmarried_only');
            $table->boolean('dep_sibling')->default(false)->after('dep_parent');
        });
    }

    public function down(): void
    {
        Schema::table('masjid_settings', function (Blueprint $table) {
            $table->dropColumn(['dep_spouse', 'dep_child', 'dep_child_max_age', 'dep_child_unmarried_only', 'dep_parent', 'dep_sibling']);
        });
    }
};
