<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function downloadBackup()
    {
        try {
           $dbHost = env('DB_HOST', '127.0.0.1');
        $dbPort = env('DB_PORT', 3306);
        $dbName = env('DB_DATABASE');
        $dbUser = env('DB_USERNAME');
        $dbPass = env('DB_PASSWORD');

        $fileName = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
        $filePath = storage_path('app/' . $fileName);

        // Full path to mysqldump
        $mysqldumpPath = 'D:\\wamp64\\bin\\mysql\\mysql8.0.33\\bin\\mysqldump.exe'; // Replace with your local path

        // Command to export database
       $command = "\"$mysqldumpPath\" --user={$dbUser} --password=\"{$dbPass}\" --host={$dbHost} --port={$dbPort} {$dbName} > \"{$filePath}\" 2>&1";

        $output = [];
        $returnVar = null;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return response()->json([
                'error' => 'Backup failed',
                'output' => $output,
                'return_code' => $returnVar
            ]);
        }

        return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
