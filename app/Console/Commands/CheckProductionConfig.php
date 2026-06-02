<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckProductionConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'config:check-production';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check production configuration for common issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking production configuration...');
        $this->newLine();
        
        $issues = [];
        
        // Check APP_URL
        $appUrl = config('app.url');
        $this->info("APP_URL: {$appUrl}");
        if (!str_starts_with($appUrl, 'https://')) {
            $issues[] = '❌ APP_URL should start with https:// in production';
        } else {
            $this->line('✅ APP_URL is correct');
        }
        
        // Check SESSION_SECURE_COOKIE
        $sessionSecure = config('session.secure');
        $this->info("SESSION_SECURE_COOKIE: " . ($sessionSecure ? 'true' : 'false'));
        if (!$sessionSecure && config('app.env') === 'production') {
            $issues[] = '❌ SESSION_SECURE_COOKIE should be true in production';
        } else {
            $this->line('✅ SESSION_SECURE_COOKIE is correct');
        }
        
        // Check SESSION_SAME_SITE
        $sameSite = config('session.same_site');
        $this->info("SESSION_SAME_SITE: {$sameSite}");
        if ($sameSite !== 'none') {
            $issues[] = '⚠️  SESSION_SAME_SITE should be "none" for HTTPS with proxies';
        } else {
            $this->line('✅ SESSION_SAME_SITE is correct');
        }
        
        // Check SESSION_DRIVER
        $sessionDriver = config('session.driver');
        $this->info("SESSION_DRIVER: {$sessionDriver}");
        $this->line('✅ SESSION_DRIVER is set');
        
        $this->newLine();
        
        if (empty($issues)) {
            $this->info('🎉 All checks passed! Configuration looks good.');
        } else {
            $this->error('Found issues:');
            foreach ($issues as $issue) {
                $this->line($issue);
            }
            $this->newLine();
            $this->warn('Please fix these issues in your .env file or Liara environment variables.');
        }
        
        return empty($issues) ? Command::SUCCESS : Command::FAILURE;
    }
}
