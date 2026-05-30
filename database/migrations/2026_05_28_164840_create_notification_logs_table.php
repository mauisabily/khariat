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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained();
            $table->enum('type', ['payment_reminder', 'due_date', 'receipt', 'registration', 'general']);
            $table->string('title');
            $table->text('message');
            $table->enum('channel', ['email', 'sms', 'system']);
            $table->datetime('sent_at');
            $table->datetime('read_at')->nullable();
            $table->enum('status', ['sent', 'failed', 'read']);
            $table->text('error_log')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
