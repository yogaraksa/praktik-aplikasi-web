<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->default('rescheduled');   // rescheduled | cancelled
            $table->date('original_date');                         // tanggal jadwal rutin yang digantikan
            $table->date('new_date')->nullable();                  // tanggal kuliah pengganti
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->foreignId('room_id')->nullable()->constrained()->restrictOnDelete();
            $table->text('reason');
            $table->timestamps();

            $table->unique(['course_id', 'original_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_overrides');
    }
};
