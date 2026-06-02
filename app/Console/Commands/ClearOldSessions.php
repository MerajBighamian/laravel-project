<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearOldSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sessions:clear-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear old and expired sessions from database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = \DB::table('sessions')
            ->where('last_activity', '<', now()->subHours(2)->timestamp)
            ->delete();
        
        $this->info("Cleared {$count} old sessions.");
        
        return Command::SUCCESS;
    }
}
