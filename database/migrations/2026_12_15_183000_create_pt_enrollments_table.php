<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pt_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pt_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['active', 'cancelled'])->default('active');
            $table->text('note')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['pt_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pt_enrollments');
    }
};
