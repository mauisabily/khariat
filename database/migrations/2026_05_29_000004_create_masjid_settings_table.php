<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')->constrained()->onDelete('cascade');
            $table->decimal('collection_amount', 10, 2)->default(0);
            $table->enum('collection_frequency', ['monthly', 'quarterly', 'yearly'])->default('monthly');
            $table->timestamps();

            $table->unique('masjid_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_settings');
    }
};
