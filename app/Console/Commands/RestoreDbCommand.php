<?php

namespace App\Console\Commands;

use App\Services\DatabaseSanitizationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class RestoreDbCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:restore-db {file? : Path to .gz SQL backup file} {--sanitize=true : Whether to sanitize data (true|false)} {--skip= : Username to skip during sanitization}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "[DEV ONLY] Extracts a .gz SQL file and repopulates the database. Optionally sanitizes data. BLOCKED in production.";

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

        // Additional database safety check
        $databaseName = config('database.connections.' . config('database.default') . '.database');
        $dangerousDatabaseNames = ['production', 'prod', 'live', 'main'];

        foreach ($dangerousDatabaseNames as $dangerousName) {
            if (stripos($databaseName, $dangerousName) !== false) {
                $this->error("Refusing to run on database containing '{$dangerousName}' in name: {$databaseName}");
                return 1;
            }
        }

        $this->info("Database safety check passed: {$databaseName}");

        // Get the file path
        $filePath = $this->argument('file');

        if (!$filePath) {
            $filePath = $this->ask('Please provide the path to the .gz SQL backup file');
        }

        if (!$filePath) {
            $this->error('File path is required.');
            return 1;
        }

        // Validate file exists and is .gz
        if (!file_exists($filePath)) {
            $this->error("File does not exist: {$filePath}");
            return 1;
        }

        if (!str_ends_with(strtolower($filePath), '.gz')) {
            $this->error('File must be a .gz archive.');
            return 1;
        }

        // Get sanitize option and validate it
        $sanitizeOption = $this->option('sanitize');
        $shouldSanitize = true; // default

        if ($sanitizeOption !== null && $sanitizeOption !== 'true') {
            if (is_string($sanitizeOption)) {
                $sanitizeOption = strtolower($sanitizeOption);
                if ($sanitizeOption === 'false' || $sanitizeOption === '0') {
                    $shouldSanitize = false;
                } elseif ($sanitizeOption !== 'true' && $sanitizeOption !== '1') {
                    $this->error('Invalid sanitize option. Use true or false.');
                    return 1;
                }
            } else {
                $shouldSanitize = (bool) $sanitizeOption;
            }
        }

        $actionText = $shouldSanitize ? 'database restore and sanitization' : 'database restore';
        $this->info("Starting {$actionText} process...");

        try {
            // Step 1: Extract the .gz file
            $this->info('Extracting .gz file...');
            $sqlFilePath = $this->extractGzFile($filePath);

            // Step 2: Confirm before proceeding
            if (!$this->confirm('This will completely replace the current database. Are you sure you want to continue?')) {
                $this->info('Operation cancelled.');
                // Clean up extracted file
                if (file_exists($sqlFilePath)) {
                    unlink($sqlFilePath);
                }
                return 0;
            }

            // Step 3: Restore the database
            $this->info('Restoring database...');
            $this->restoreDatabase($sqlFilePath);

            // Step 4: Conditionally sanitize the data
            if ($shouldSanitize) {
                $this->info('Sanitizing sensitive data...');
                $skip = $this->option('skip');
                if (!$skip) {
                    $skip = $this->ask('Enter a username to skip during sanitization (optional)');
                }
                $this->sanitizationService->sanitizeAll($this, $skip);
            } else {
                $this->info('Skipping data sanitization as requested.');
            }

            // Step 5: Clean up extracted SQL file
            if (file_exists($sqlFilePath)) {
                unlink($sqlFilePath);
                $this->info('Cleaned up temporary SQL file.');
            }

            $successMessage = $shouldSanitize ? 'Database restore and sanitization completed successfully!' : 'Database restore completed successfully!';
            $this->info($successMessage);
            return 0;

        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());

            // Clean up on error
            if (isset($sqlFilePath) && file_exists($sqlFilePath)) {
                unlink($sqlFilePath);
            }

            return 1;
        }
    }

    /**
     * Extract the .gz file and return the path to the extracted SQL file
     *
     * @param string $gzFilePath
     * @return string
     */
    private function extractGzFile($gzFilePath)
    {
        $sqlFilePath = str_replace('.gz', '', $gzFilePath);

        // If the extracted file already exists, remove it first
        if (file_exists($sqlFilePath)) {
            unlink($sqlFilePath);
        }

        // Extract the .gz file
        $gzFile = gzopen($gzFilePath, 'rb');
        if (!$gzFile) {
            throw new \Exception("Could not open .gz file: {$gzFilePath}");
        }

        $sqlFile = fopen($sqlFilePath, 'wb');
        if (!$sqlFile) {
            gzclose($gzFile);
            throw new \Exception("Could not create extracted file: {$sqlFilePath}");
        }

        while (!gzeof($gzFile)) {
            $chunk = gzread($gzFile, 8192);
            fwrite($sqlFile, $chunk);
        }

        gzclose($gzFile);
        fclose($sqlFile);

        if (!file_exists($sqlFilePath)) {
            throw new \Exception("Failed to extract SQL file from .gz archive");
        }

        $this->info("Extracted SQL file: {$sqlFilePath}");
        return $sqlFilePath;
    }

    /**
     * Restore the database from the SQL file
     *
     * @param string $sqlFilePath
     * @return void
     */
    private function restoreDatabase($sqlFilePath)
    {
        $dbHost = Config::get('database.connections.mysql.host');
        $dbPort = Config::get('database.connections.mysql.port');
        $dbName = Config::get('database.connections.mysql.database');
        $dbUser = Config::get('database.connections.mysql.username');
        $dbPass = Config::get('database.connections.mysql.password');

        // Construct the mysql command
        if ($dbPass) {
            $command = sprintf(
                'MYSQL_PWD=%s mysql -h %s -P %s -u %s %s < %s',
                escapeshellarg($dbPass),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                escapeshellarg($dbName),
                escapeshellarg($sqlFilePath)
            );
        } else {
            $command = sprintf(
                'mysql -h %s -P %s -u %s %s < %s',
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                escapeshellarg($dbName),
                escapeshellarg($sqlFilePath)
            );
        }

        // Execute the command
        $output = [];
        $returnCode = 0;
        exec($command . ' 2>&1', $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("MySQL restore failed with return code {$returnCode}. Output: " . implode("\n", $output));
        }

        $this->info('Database restored successfully.');
    }
}
