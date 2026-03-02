<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('reminder_categories')->cascadeOnDelete();
            $table->string('default_recurrence_type')->nullable();
            $table->unsignedSmallInteger('default_recurrence_interval')->nullable();
            $table->unsignedSmallInteger('default_notify_before_days')->nullable();
            $table->unsignedTinyInteger('default_due_month')->nullable();
            $table->unsignedTinyInteger('default_due_day')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_templates');
    }
};
