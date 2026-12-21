<?php

namespace App\Console\Commands;

use App\Models\JobListing;
use Illuminate\Console\Command;

class CloseExpiredJobs extends Command
{
    protected $signature = 'jobs:close-expired';

    protected $description = 'Automatically close jobs after their closing date';

    public function handle(): int
    {
        $count = JobListing::query()
            ->whereIn('status', ['draft', 'published'])
            ->whereNotNull('closes_at')
            ->where('closes_at', '<', now())
            ->update(['status' => 'closed']);

        $this->info("Closed {$count} expired job(s).");

        return self::SUCCESS;
    }
}