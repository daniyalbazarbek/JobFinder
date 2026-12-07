<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->string('opportunity_type')->default('job')->after('title')->index();
            $table->unsignedTinyInteger('duration_months')->nullable()->after('opportunity_type');
            $table->integer('stipend')->nullable()->after('duration_months');
            $table->date('application_deadline')->nullable()->after('stipend');
            $table->unsignedTinyInteger('required_study_year')->nullable()->after('application_deadline');
            $table->string('required_study_program')->nullable()->after('required_study_year');
            $table->unsignedTinyInteger('seats')->nullable()->after('required_study_program');
            $table->boolean('is_remote')->default(false)->after('seats');
            $table->string('language')->nullable()->after('is_remote');
        });

        DB::table('vacancies')
            ->where('employment_type', 'internship')
            ->update(['opportunity_type' => 'internship']);

        Schema::table('vacancies', function (Blueprint $table) {
            $table->index(['is_active', 'opportunity_type', 'created_at'], 'vacancies_catalog_index');
        });
    }

    public function down(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->dropIndex('vacancies_catalog_index');
            $table->dropColumn([
                'opportunity_type',
                'duration_months',
                'stipend',
                'application_deadline',
                'required_study_year',
                'required_study_program',
                'seats',
                'is_remote',
                'language',
            ]);
        });
    }
};
