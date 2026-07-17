<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class DatabaseMigrationController extends Controller
{
    /**
     * Display the migration panel to the user.
     */
    public function showPanel(Request $request): View
    {
        $token = $request->query('token');
        $expectedToken = config('app.migration_key');

        $authorized = ! empty($expectedToken) && ($token === $expectedToken);

        return view('migration', [
            'authorized' => $authorized,
            'token' => $token,
        ]);
    }

    /**
     * Run the database migration and seeding.
     */
    public function runMigration(Request $request): RedirectResponse
    {
        $token = $request->input('token');
        $expectedToken = config('app.migration_key');

        if (empty($expectedToken) || $token !== $expectedToken) {
            return redirect()->route('db.migrate-seed.panel')
                ->with('error', 'unauthorized')
                ->with('message', 'Unauthorized: Invalid token.');
        }

        try {
            $exitCode = Artisan::call('migrate', [
                '--force' => true,
                '--seed' => true,
            ]);

            $output = Artisan::output();

            if ($exitCode === 0) {
                return redirect()->route('db.migrate-seed.panel', ['token' => $token])
                    ->with('status', 'success')
                    ->with('output', $output);
            }

            return redirect()->route('db.migrate-seed.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('message', 'Artisan command exited with code '.$exitCode)
                ->with('output', $output);
        } catch (\Exception $e) {
            return redirect()->route('db.migrate-seed.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('message', 'An error occurred while executing the migration.')
                ->with('error_details', $e->getMessage()."\n".$e->getTraceAsString());
        }
    }
}
