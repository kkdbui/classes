<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AppSetupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrations, seed the database, and clear optimized caches.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Running migrations...');
        $this->call('migrate');

        $this->info('Seeding database...');
        $this->call('db:seed');

        $this->info('Clearing optimized caches...');
        $this->call('optimize:clear');

        $this->info('Done.');

        return self::SUCCESS;
    }
}
