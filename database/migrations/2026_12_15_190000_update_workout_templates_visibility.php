<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workout_templates', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->unsignedBigInteger('created_by')->nullable()->change();
            $table->enum('visibility', ['public', 'private'])->default('public')->after('created_by');
        });

        Schema::table('workout_templates', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('workout_template_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_template_id')->constrained('workout_templates')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['workout_template_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_template_user');

        Schema::table('workout_templates', function (Blueprint $table) {
            $table->dropColumn('visibility');
        });
    }
};
