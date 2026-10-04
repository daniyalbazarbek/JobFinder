<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->integer('experience_years')->default(0);
            $table->string('education')->nullable();
            $table->json('skills')->nullable();
            $table->integer('expected_salary')->nullable();
            $table->string('currency')->default('KZT');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
