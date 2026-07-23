<?php

namespace App\Http\Controllers;

use BladeUI\Icons\Console\CacheCommand;
use BladeUI\Icons\Console\ClearCommand;
use Filament\Support\Commands\CacheComponentsCommand;
use Filament\Support\Commands\ClearCachedComponentsCommand;
use Filament\Support\Commands\OptimizeClearCommand;
use Filament\Support\Commands\OptimizeCommand;
use Illuminate\Console\Application as ArtisanConsole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class OptimizeClearController extends Controller
{
    /**
     * Display the optimize clear panel to the user.
     */
    public function showPanel(Request $request): View
    {
        $token = $request->query('token');
        $expectedToken = config('app.migration_key');

        $authorized = ! empty($expectedToken) && ($token === $expectedToken);

        return view('optimize-clear', [
            'authorized' => $authorized,
            'token' => $token,
        ]);
    }

    /**
     * Run both php artisan optimize:clear and filament:optimize-clear commands.
     */
    public function runOptimizeClear(Request $request): RedirectResponse
    {
        $token = $request->input('token');
        $expectedToken = config('app.migration_key');

        if (empty($expectedToken) || $token !== $expectedToken) {
            return redirect()->route('optimize.clear.panel')
                ->with('error', 'unauthorized')
                ->with('message', 'Unauthorized: Invalid token.');
        }

        $this->registerConsoleCommands();

        try {
            $exitCode1 = Artisan::call('optimize:clear');
            $output1 = Artisan::output();

            $exitCode2 = Artisan::call('filament:optimize-clear');
            $output2 = Artisan::output();

            $combinedOutput = "=== php artisan optimize:clear ===\n".$output1."\n=== php artisan filament:optimize-clear ===\n".$output2;

            if ($exitCode1 === 0 && $exitCode2 === 0) {
                return redirect()->route('optimize.clear.panel', ['token' => $token])
                    ->with('status', 'success')
                    ->with('command', 'php artisan optimize:clear & filament:optimize-clear')
                    ->with('output', $combinedOutput);
            }

            return redirect()->route('optimize.clear.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('command', 'php artisan optimize:clear & filament:optimize-clear')
                ->with('message', 'One or more artisan commands failed.')
                ->with('output', $combinedOutput);
        } catch (\Exception $e) {
            return redirect()->route('optimize.clear.panel', ['token' => $token])
                ->with('status', 'error')
                ->with('command', 'php artisan optimize:clear & filament:optimize-clear')
                ->with('message', 'An error occurred while clearing optimization & Filament caches.')
                ->with('error_details', $e->getMessage()."\n".$e->getTraceAsString());
        }
    }

    /**
     * Ensure console commands that are conditionally registered only when runningInConsole()
     * are available when Artisan::call() is executed during HTTP web requests.
     */
    protected function registerConsoleCommands(): void
    {
        ArtisanConsole::starting(function (ArtisanConsole $artisan) {
            $commands = [
                ClearCommand::class,
                CacheCommand::class,
                ClearCachedComponentsCommand::class,
                CacheComponentsCommand::class,
                OptimizeClearCommand::class,
                OptimizeCommand::class,
            ];

            foreach ($commands as $command) {
                if (class_exists($command)) {
                    $artisan->resolve($command);
                }
            }
        });
    }
}
