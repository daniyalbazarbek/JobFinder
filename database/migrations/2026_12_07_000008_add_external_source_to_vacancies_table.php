<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->change();
            $table->string('source')->default('manual')->after('company_id')->index();
            $table->string('external_id')->nullable()->after('source');
            $table->string('external_url')->nullable()->after('external_id');
            $table->string('external_company_name')->nullable()->after('external_url');
            $table->string('external_company_logo')->nullable()->after('external_company_name');
            $table->timestamp('source_published_at')->nullable()->after('external_company_logo');
            $table->timestamp('imported_at')->nullable()->after('source_published_at');
            $table->boolean('is_external')->default(false)->after('imported_at')->index();
            $table->json('raw_payload')->nullable()->after('is_external');

            $table->unique(['source', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::table('vacancies', function (Blueprint $table) {
            $table->dropUnique(['source', 'external_id']);
            $table->dropIndex(['is_external']);
            $table->dropIndex(['source']);
            $table->dropColumn([
                'source',
                'external_id',
                'external_url',
                'external_company_name',
                'external_company_logo',
                'source_published_at',
                'imported_at',
                'is_external',
                'raw_payload',
            ]);
        });

        Schema::table('vacancies', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable(false)->change();
        });
    }
};
