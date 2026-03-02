<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('reminder_categories')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_date');
            $table->string('recurrence_type')->default('none');
            $table->unsignedSmallInteger('recurrence_interval')->nullable();
            $table->unsignedSmallInteger('notify_before_days')->default(1);
            $table->unsignedSmallInteger('second_notify_before_days')->nullable();
            $table->string('notification_channel')->default('email');
            $table->string('timezone')->default('Europe/Bucharest');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
