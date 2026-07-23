<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class StorageLinkController extends Controller
{
    /**
     * Display the storage link panel to the user.
     */
    public function showPanel(Request $request): View
    {
        $token = $request->query('token');
        $expectedToken = config('app.migration_key');

        $authorized = ! empty($expectedToken) && ($token === $expectedToken);

        return view('storage-link', [
            'authorized' => $authorized,
            'token' => $token,
        ]);
    }

    /**
     * Run the storage:link artisan command.
     */
    public function runLink(Request $request): RedirectResponse
    {
        $token = $request->input('token');
        $expectedToken = config('app.migration_key');

        if (empty($expectedToken) || $token !== $expectedToken) {
            return redirect()->route('storage.link.panel')
                ->with('error', 'unauthorized')
                ->with('message', 'Unauthorized: Invalid token.');
        }

        try {
            $exitCode = Artisan::call('storage:link');

            $output = Artisan::output();

            if ($exitCode === 0) {
                return redirect()->route('storage.link.panel', ['token' => $token])
                    ->with('status', 'success')
                    ->with('output', $output);
            }

            return redirect()->route('storage.link.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('message', 'Artisan command exited with code '.$exitCode)
                ->with('output', $output);
        } catch (\Exception $e) {
            return redirect()->route('storage.link.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('message', 'An error occurred while creating storage link.')
                ->with('error_details', $e->getMessage()."\n".$e->getTraceAsString());
        }
    }
}

