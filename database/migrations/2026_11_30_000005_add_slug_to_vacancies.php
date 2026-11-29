<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });
        DB::table('vacancies')->orderBy('id')->chunkById(200, function ($vacancies) {
            foreach ($vacancies as $vacancy) {
                DB::table('vacancies')->where('id', $vacancy->id)->update([
                    'slug' => (Str::slug(Str::limit($vacancy->title, 160, '')) ?: 'job').'-'.$vacancy->id,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('vacancies', fn (Blueprint $table) => $table->dropColumn('slug'));
    }
};
