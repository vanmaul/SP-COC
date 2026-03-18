<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--format=sql}';
    protected $description = 'Backup the database to storage folder';

    public function handle()
    {
        $format = $this->option('format');
        $filename = 'backup-' . now()->format('Y-m-d-His') . '.' . $format;
        $path = storage_path('app/backups/' . $filename);

        // Ensure backup directory exists
        if (!is_dir(storage_path('app/backups'))) {
            mkdir(storage_path('app/backups'), 0755, true);
        }

        $this->info('Starting database backup...');

        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        // Use mysqldump command
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($host),
            escapeshellarg($database),
            escapeshellarg($path)
        );

        exec($command, $output, $returnCode);

        if ($returnCode === 0 && file_exists($path)) {
            $this->info("✓ Backup created successfully: {$filename}");
            $this->info("Size: " . $this->formatBytes(filesize($path)));

            // Clean old backups based on retention days
            $this->cleanOldBackups();

            return 0;
        } else {
            $this->error('✗ Backup failed!');
            return 1;
        }
    }

    private function cleanOldBackups()
    {
        $retentionDays = \App\Models\Setting::get('backup_retention_days', 30);
        $files = glob(storage_path('app/backups/backup-*.sql'));

        $deleted = 0;
        foreach ($files as $file) {
            if (filemtime($file) < now()->subDays($retentionDays)->timestamp) {
                unlink($file);
                $deleted++;
            }
        }

        if ($deleted > 0) {
            $this->info("Cleaned {$deleted} old backup(s)");
        }
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
