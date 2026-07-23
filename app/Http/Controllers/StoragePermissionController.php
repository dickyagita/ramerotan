<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

class StoragePermissionController extends Controller
{
    /**
     * Display the storage permission panel to the user.
     */
    public function showPanel(Request $request): View
    {
        $token = $request->query('token');
        $expectedToken = config('app.migration_key');

        $authorized = ! empty($expectedToken) && ($token === $expectedToken);

        return view('storage-permission', [
            'authorized' => $authorized,
            'token' => $token,
        ]);
    }

    /**
     * Run permissions fix (chmod 755 for directories, 644 for files).
     */
    public function runPermission(Request $request): RedirectResponse
    {
        $token = $request->input('token');
        $expectedToken = config('app.migration_key');

        if (empty($expectedToken) || $token !== $expectedToken) {
            return redirect()->route('storage.permission.panel')
                ->with('error', 'unauthorized')
                ->with('message', 'Unauthorized: Invalid token.');
        }

        try {
            $logs = [];
            $targetPaths = array_unique([
                public_path('storage'),
                storage_path('app/public'),
                storage_path('app'),
                storage_path(),
            ]);

            $dirCount = 0;
            $fileCount = 0;

            foreach ($targetPaths as $targetPath) {
                if (! file_exists($targetPath)) {
                    $logs[] = "Skipped (not found): {$targetPath}";

                    continue;
                }

                @chmod($targetPath, 0755);
                $dirCount++;
                $logs[] = "chmod 0755 -> {$targetPath}";

                try {
                    $iterator = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($targetPath, RecursiveDirectoryIterator::SKIP_DOTS),
                        RecursiveIteratorIterator::SELF_FIRST
                    );

                    foreach ($iterator as $item) {
                        if ($item->isDir()) {
                            if (@chmod($item->getPathname(), 0755)) {
                                $dirCount++;
                            }
                        } elseif ($item->isFile()) {
                            if (@chmod($item->getPathname(), 0644)) {
                                $fileCount++;
                            }
                        }
                    }
                } catch (Throwable $iterException) {
                    $logs[] = "Warning on iterating {$targetPath}: ".$iterException->getMessage();
                }
            }

            $summary = "Permissions fix completed! Processed {$dirCount} directories (0755) and {$fileCount} files (0644).";
            $logs[] = $summary;

            return redirect()->route('storage.permission.panel', ['token' => $token])
                ->with('status', 'success')
                ->with('output', implode("\n", $logs));
        } catch (Throwable $e) {
            return redirect()->route('storage.permission.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('message', 'An error occurred while fixing storage permissions.')
                ->with('error_details', $e->getMessage()."\n".$e->getTraceAsString());
        }
    }
}
