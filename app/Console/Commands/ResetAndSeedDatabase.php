<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetAndSeedDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:reset-seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset the database and seed it with test data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database reset and seed process...');

        try {
            // Drop all tables in correct order (dependent tables first)
            $this->info('Dropping all tables...');
            
            // Drop dependent tables first (those with foreign keys)
            Schema::dropIfExists('leave_travels');
            Schema::dropIfExists('leaves');
            Schema::dropIfExists('employees');
            Schema::dropIfExists('countries');
            
            // Drop other tables
            Schema::dropIfExists('users');
            Schema::dropIfExists('password_reset_tokens');
            Schema::dropIfExists('failed_jobs');
            Schema::dropIfExists('personal_access_tokens');
            Schema::dropIfExists('sessions');
            Schema::dropIfExists('cache');
            Schema::dropIfExists('cache_locks');
            Schema::dropIfExists('jobs');
            Schema::dropIfExists('batch_jobs');
            Schema::dropIfExists('job_batches');
            
            $this->info('All tables dropped successfully.');

            // Run migrations
            $this->info('Running migrations...');
            Artisan::call('migrate', ['--force' => true]);
            $this->info('Migrations completed successfully.');

            // Run seeders
            $this->info('Running seeders...');
            Artisan::call('db:seed', ['--class' => 'TestDataSeeder', '--force' => true]);
            $this->info('Seeders completed successfully.');

            // Clear all caches
            $this->info('Clearing caches...');
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            $this->info('Caches cleared successfully.');

            $this->info('Database reset and seed completed successfully!');
            $this->info('');
            $this->info('Test Accounts:');
            $this->info('MA: john.doe@university.edu / password123');
            $this->info('HOD: jane.smith@university.edu / password123');
            $this->info('Dean: bob.wilson@university.edu / password123');
            $this->info('VC: alice.brown@university.edu / password123');
            $this->info('Applicant: charlie.davis@university.edu / password123');

        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }

        return 0;
    }
}
