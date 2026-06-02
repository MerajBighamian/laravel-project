<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearAllCaches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all caches (config, route, view, application)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Clearing all caches...');
        $this->newLine();
        
        // Clear config cache
        $this->call('config:clear');
        $this->line('✅ Config cache cleared');
        
        // Clear application cache
        $this->call('cache:clear');
        $this->line('✅ Application cache cleared');
        
        // Clear route cache
        $this->call('route:clear');
        $this->line('✅ Route cache cleared');
        
        // Clear view cache
        $this->call('view:clear');
        $this->line('✅ View cache cleared');
        
        $this->newLine();
        $this->info('🎉 All caches cleared successfully!');
        $this->warn('Remember to run: php artisan config:cache in production');
        
        return Command::SUCCESS;
    }
}
