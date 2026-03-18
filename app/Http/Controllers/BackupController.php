<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    /**
     * Display backup management page.
     */
    public function index()
    {
        $backups = $this->getBackupFiles();
        
        return view('backup.index', compact('backups'));
    }

    /**
     * Create a new backup.
     */
    public function create()
    {
        try {
            Artisan::call('backup:database');
            $output = Artisan::output();
            
            return redirect()->route('backup.index')
                ->with('success', 'Backup created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('backup.index')
                ->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a backup file.
     */
    public function download($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'Backup file not found');
        }

        return response()->download($path);
    }

    /**
     * Delete a backup file.
     */
    public function destroy($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        
        if (file_exists($path)) {
            unlink($path);
            return redirect()->route('backup.index')
                ->with('success', 'Backup deleted successfully');
        }

        return redirect()->route('backup.index')
            ->with('error', 'Backup file not found');
    }

    /**
     * Get list of backup files.
     */
    private function getBackupFiles()
    {
        $files = glob(storage_path('app/backups/backup-*.sql'));
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'name' => basename($file),
                'size' => filesize($file),
                'formatted_size' => $this->formatBytes(filesize($file)),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'age' => $this->getAge(filemtime($file)),
            ];
        }

        // Sort by date descending
        usort($backups, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return $backups;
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

    private function getAge($timestamp)
    {
        $diff = now()->timestamp - $timestamp;
        
        if ($diff < 3600) {
            return floor($diff / 60) . ' minutes ago';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' hours ago';
        } else {
            return floor($diff / 86400) . ' days ago';
        }
    }
}
