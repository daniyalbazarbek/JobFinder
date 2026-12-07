<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Merge duplicate companies before enforcing one company per employer.
        DB::table('companies')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('user_id')
            ->each(function (int $userId): void {
                $companyIds = DB::table('companies')
                    ->where('user_id', $userId)
                    ->orderBy('id')
                    ->pluck('id');

                $keepId = $companyIds->first();
                $duplicateIds = $companyIds->slice(1);

                if ($duplicateIds->isEmpty()) {
                    return;
                }

                DB::table('vacancies')
                    ->whereIn('company_id', $duplicateIds)
                    ->update(['company_id' => $keepId]);

                DB::table('companies')->whereIn('id', $duplicateIds)->delete();
            });

        Schema::table('companies', function (Blueprint $table) {
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
};
