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
        Schema::table('masjid_settings', function (Blueprint $table) {
            $table->string('qr_code_path')->nullable()->after('collection_frequency');
            $table->string('bank_name')->nullable()->after('qr_code_path');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_account_name')->nullable()->after('bank_account_number');
            $table->string('bank_header_path')->nullable()->after('bank_account_name');
            $table->boolean('is_verified')->default(false)->after('bank_header_path');
            $table->text('rejection_reason')->nullable()->after('is_verified');
        });
    }

    public function down(): void
    {
        Schema::table('masjid_settings', function (Blueprint $table) {
            $table->dropColumn([
                'qr_code_path',
                'bank_name',
                'bank_account_number',
                'bank_account_name',
                'bank_header_path',
                'is_verified',
                'rejection_reason',
            ]);
        });
    }
};
