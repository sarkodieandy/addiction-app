<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('term')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->decimal('target_average', 5, 2)->nullable();
            $table->decimal('target_attendance', 5, 2)->nullable();
            $table->string('target_grade')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_goals');
    }
};
