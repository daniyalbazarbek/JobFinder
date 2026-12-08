<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Console\Command;

class CleanDemoCatalog extends Command
{
    protected $signature = 'demo:cleanup {--apply : Archive the exact known test vacancies; default is preview only}';

    protected $description = 'Preview known test listings and duplicate company names without deleting users or applications';

    public function handle(): int
    {
        $vacancies = Vacancy::query()->where('is_active', true)->where(function ($query) {
            $query->whereIn('title', ['Апр', 'Kadyr', 'Pro scroller', 'Заринаға тиісе беру'])
                ->orWhereHas('company', fn ($company) => $company->where('name', '2611test2@gmail.com'));
        })->with('company')->get();
        $this->table(['ID', 'Vacancy', 'Company'], $vacancies->map(fn ($vacancy) => [
            $vacancy->id, $vacancy->title, $vacancy->company?->name,
        ])->all());

        $duplicates = Company::query()->select('name')->groupBy('name')->havingRaw('COUNT(*) > 1')->pluck('name');
        foreach ($duplicates as $name) {
            $this->warn("Duplicate company name (not merged): {$name}");
            $this->table(['ID', 'Name', 'Owner ID'], Company::query()->where('name', $name)->get()->map(fn ($company) => [
                $company->id, $company->name, $company->user_id,
            ])->all());
        }
        if ($this->option('apply')) {
            Vacancy::query()->whereIn('id', $vacancies->modelKeys())->update(['is_active' => false]);
            $this->info("Archived {$vacancies->count()} listings. Users, companies and applications were preserved.");
        } else {
            $this->info('Preview only. Use --apply to archive the listings above. Duplicate companies require manual review.');
        }

        return self::SUCCESS;
    }
}
