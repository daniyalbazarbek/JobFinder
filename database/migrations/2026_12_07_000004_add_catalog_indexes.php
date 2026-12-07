<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->index(['is_active', 'created_at']);
            $table->index('location');
        });

        Schema::table('resumes', function (Blueprint $table) {
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'created_at']);
            $table->dropIndex(['location']);
        });

        Schema::table('resumes', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });
    }
};
