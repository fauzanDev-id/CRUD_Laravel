<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupProject extends Command
{
    protected $signature = 'project:setup';
    protected $description = 'Setup database dan seed initial data';

    public function handle()
    {
        $this->info('Setting up CRUD UAS System...');
        
        $this->call('migrate:fresh');
        $this->call('db:seed');
        
        $this->info('');
        $this->info('✓ Setup complete!');
        $this->info('');
        $this->info('Test Accounts:');
        $this->info('  Admin: admin@example.com / password123');
        $this->info('  User:  user@example.com / password123');
        $this->info('');
        $this->info('Run: php artisan serve');
        $this->info('Visit: http://127.0.0.1:8000');
    }
}
