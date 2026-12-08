<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->string('university')->nullable()->after('education');
            $table->string('faculty')->nullable()->after('university');
            $table->string('study_program')->nullable()->after('faculty');
            $table->unsignedTinyInteger('study_year')->nullable()->after('study_program');
            $table->unsignedSmallInteger('graduation_year')->nullable()->after('study_year');
            $table->decimal('gpa', 3, 2)->nullable()->after('graduation_year');
            $table->json('academic_interests')->nullable()->after('gpa');
            $table->json('languages')->nullable()->after('academic_interests');
            $table->string('availability')->nullable()->after('languages');
            $table->boolean('open_to_offers')->default(false)->after('availability')->index();
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropIndex(['open_to_offers']);
            $table->dropColumn([
                'university',
                'faculty',
                'study_program',
                'study_year',
                'graduation_year',
                'gpa',
                'academic_interests',
                'languages',
                'availability',
                'open_to_offers',
            ]);
        });
    }
};
