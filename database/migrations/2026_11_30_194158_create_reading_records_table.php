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
        Schema::create('reading_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generus_id')->constrained('generus')->cascadeOnDelete();
            $table->date('recorded_on');
            $table->string('material');
            $table->string('page_or_verse', 100);
            $table->string('result', 20);
            $table->string('teacher_name');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['generus_id', 'recorded_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reading_records');
    }
};
