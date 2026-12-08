<?php

namespace App\Console\Commands;

use App\Services\Hh\HhRssVacancyImporter;
use Illuminate\Console\Command;

class ImportHhRssVacancies extends Command
{
    protected $signature = 'vacancies:import-hh-rss
                            {--limit= : Maximum number of vacancies to import}
                            {--prune : Archive imported vacancies that are no longer in the feed}';

    protected $description = 'Import public hh.kz vacancies from the RSS feed';

    public function handle(HhRssVacancyImporter $importer): int
    {
        if (! config('services.hh_rss.enabled')) {
            $this->warn('HH RSS import is disabled (HH_RSS_ENABLED=false).');

            return self::SUCCESS;
        }

        $limit = (int) ($this->option('limit') ?: config('services.hh_rss.limit', 200));
        $result = $importer->import($limit, (bool) $this->option('prune'));

        $this->info(sprintf(
            'HH RSS import finished: %d created, %d updated, %d skipped, %d archived.',
            $result['created'],
            $result['updated'],
            $result['skipped'],
            $result['archived'],
        ));

        return self::SUCCESS;
    }
}
