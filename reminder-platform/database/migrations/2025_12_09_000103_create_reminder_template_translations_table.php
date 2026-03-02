<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_template_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('reminder_templates')->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['template_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_template_translations');
    }
};
