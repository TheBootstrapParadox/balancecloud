<?php

namespace App\Console\Commands;

use App\Services\DatabaseSanitizationService;
use Illuminate\Console\Command;

class SanitizeDbCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:sanitize {skip? : Username to skip}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "[DEV ONLY] Sanitizes user data and transaction names. BLOCKED in production.";

    /**
     * The sanitization service
     *
     * @var DatabaseSanitizationService
     */
    protected $sanitizationService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(DatabaseSanitizationService $sanitizationService)
    {
        parent::__construct();
        $this->sanitizationService = $sanitizationService;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // Prevent execution in production environment
        if (app()->environment('production')) {
            $this->error('This command cannot be executed in production environment for security reasons.');
            $this->error('Current environment: ' . app()->environment());
            return 1;
        }

        // Additional safety check for common production indicators
        $hostname = gethostname();
        $productionKeywords = ['prod', 'production', 'live', 'www'];

        foreach ($productionKeywords as $keyword) {
            if (stripos($hostname, $keyword) !== false) {
                $this->error("This command cannot be executed on a server with hostname containing '{$keyword}'.");
                $this->error("Current hostname: {$hostname}");
                return 1;
            }
        }

        // Check if we're in a known development environment
        $allowedEnvironments = ['local', 'development', 'dev', 'testing', 'qa', 'staging'];
        if (!in_array(app()->environment(), $allowedEnvironments)) {
            $this->warn('Warning: Running in environment: ' . app()->environment());
            if (!$this->confirm('This environment is not explicitly marked as safe. Continue anyway?', false)) {
                $this->info('Command aborted for safety.');
                return 1;
            }
        }

        $this->info('Environment check passed: ' . app()->environment());

        $skip = $this->argument('skip');
        if (!$skip && $this->confirm("No username to skip. Continue?") === false) {
            return;
        }

        $this->sanitizationService->sanitizeAll($this, $skip);
    }
}
