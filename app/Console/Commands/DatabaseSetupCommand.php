<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

#[Signature('db:setup {--fresh : Drop all tables and recreate them}')]
#[Description('Setup database for DramaShort application')]
class DatabaseSetupCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🗄️  Setting up DramaShort Database...');
        $this->newLine();

        // Check current database configuration
        $this->displayDatabaseInfo();

        // Create SQLite file if it doesn't exist
        if (config('database.default') === 'sqlite') {
            $this->setupSqliteDatabase();
        }

        // Run migrations
        $this->runMigrations();

        // Test connection
        $this->testDatabaseConnection();

        $this->newLine();
        $this->info('✅ Database setup completed successfully!');
    }

    private function displayDatabaseInfo()
    {
        $default = config('database.default');
        $config = config("database.connections.{$default}");

        $this->line('<fg=cyan>Current Database Configuration:</>');

        $rows = [
            ['Connection', $default],
            ['Driver', $config['driver'] ?? 'N/A'],
        ];

        if ($default === 'sqlite') {
            $dbPath = $config['database'] ?? '';
            $fullPath = database_path(basename($dbPath));
            $rows[] = ['Database File', $dbPath];
            $rows[] = ['Full Path', $fullPath];
            $rows[] = ['File Exists', file_exists($fullPath) ? 'Yes' : 'No'];
        } else {
            $rows[] = ['Host', $config['host'] ?? 'N/A'];
            $rows[] = ['Port', $config['port'] ?? 'N/A'];
            $rows[] = ['Database', $config['database'] ?? 'N/A'];
            $rows[] = ['Username', $config['username'] ?? 'N/A'];
        }

        $this->table(['Setting', 'Value'], $rows);
        $this->newLine();
    }

    private function setupSqliteDatabase()
    {
        $dbPath = config('database.connections.sqlite.database');

        if (!$dbPath) {
            $this->error('SQLite database path not configured!');
            return;
        }

        $fullPath = $dbPath;
        if (!str_starts_with($dbPath, '/')) {
            $fullPath = base_path($dbPath);
        }

        $dir = dirname($fullPath);

        // Create directory if it doesn't exist
        if (!is_dir($dir)) {
            $this->line("Creating directory: {$dir}");
            mkdir($dir, 0755, true);
        }

        // Create database file if it doesn't exist
        if (!file_exists($fullPath)) {
            $this->line("Creating SQLite database file: {$fullPath}");
            touch($fullPath);
            chmod($fullPath, 0664);
        } else {
            $this->line("SQLite database file already exists: {$fullPath}");
        }
    }

    private function runMigrations()
    {
        $this->line('<fg=cyan>Running Database Migrations:</>');

        if ($this->option('fresh')) {
            $this->line('Running fresh migrations (dropping all tables)...');
            $this->call('migrate:fresh');
        } else {
            $this->line('Running migrations...');
            $this->call('migrate');
        }
    }

    private function testDatabaseConnection()
    {
        $this->line('<fg=cyan>Testing Database Connection:</>');

        try {
            DB::connection()->getPdo();
            $this->line('<fg=green>✅ Database connection successful!</>');

            // Get table count
            $tableCount = 0;
            if (config('database.default') === 'sqlite') {
                $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
                $tableCount = count($tables);
            } else {
                // For MySQL/PostgreSQL, you'd need different queries
                $tableCount = 'N/A';
            }

            $this->line("Tables created: {$tableCount}");

        } catch (Exception $e) {
            $this->line('<fg=red>❌ Database connection failed!</>');
            $this->error("Error: {$e->getMessage()}");

            $this->newLine();
            $this->line('<fg=yellow>Troubleshooting suggestions:</>');
            $this->line('1. Check your .env database configuration');
            $this->line('2. Ensure database server is running (for MySQL/PostgreSQL)');
            $this->line('3. Verify database file permissions (for SQLite)');
            $this->line('4. Run: php artisan config:clear');
        }
    }
}
