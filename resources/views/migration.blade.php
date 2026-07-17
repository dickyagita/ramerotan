<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database Migration & Seeding Tool</title>
    <!-- Modern font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN for guaranteed styling on free hosting servers -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"Fira Code"', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex flex-col justify-between font-sans antialiased selection:bg-teal-500 selection:text-slate-950">

    <main class="flex-grow flex items-center justify-center p-4 md:p-8">
        <div class="w-full max-w-3xl bg-slate-900/50 backdrop-blur-md border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Terminal Header -->
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                    <span class="ml-2 font-mono text-xs text-slate-400 font-medium">laravel-artisan-migration@console</span>
                </div>
                <div class="flex items-center gap-1.5 px-2.5 py-1 bg-slate-800 rounded-md border border-slate-700">
                    <span class="w-2 h-2 rounded-full {{ $authorized ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                    <span class="text-[10px] font-mono uppercase tracking-wider text-slate-300">
                        {{ $authorized ? 'Authorized' : 'Locked' }}
                    </span>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-6 md:p-8">
                
                @if(!$authorized)
                    <!-- Authorization Prompt -->
                    <div class="text-center max-w-md mx-auto py-8">
                        <div class="w-16 h-16 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-100 mb-2">Security Authorization Required</h2>
                        <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                            Please provide the migration token configured in your application environment variables to access this tool.
                        </p>

                        <form action="{{ route('db.migrate-seed.panel') }}" method="GET" class="space-y-4">
                            <div>
                                <label for="token" class="sr-only">Token Key</label>
                                <input type="password" name="token" id="token" placeholder="Enter MIGRATION_KEY..." 
                                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500 transition-all font-mono text-center text-sm shadow-inner"
                                       required>
                            </div>
                            
                            @if(request()->has('token'))
                                <p class="text-xs text-rose-400 font-medium">❌ Invalid token provided. Please try again.</p>
                            @endif

                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-semibold px-4 py-3 rounded-xl transition-all shadow-lg hover:shadow-teal-500/10 active:scale-[0.98]">
                                Verify Token
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Main Migration Panel -->
                    <div class="space-y-6">
                        
                        <!-- Header and System Specs -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-slate-950/60 p-4 border border-slate-800/80 rounded-xl">
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Environment</span>
                                <span class="text-sm font-semibold text-slate-200">{{ ucfirst(config('app.env')) }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Database Driver</span>
                                <span class="text-sm font-semibold text-teal-400 font-mono">{{ config('database.connections.' . config('database.default') . '.driver') }}</span>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Database Name</span>
                                <span class="text-sm font-semibold text-slate-200 font-mono truncate block">{{ config('database.connections.' . config('database.default') . '.database') }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Host / Port</span>
                                <span class="text-sm font-semibold text-slate-300 font-mono truncate block">{{ config('database.connections.' . config('database.default') . '.host') ?? '127.0.0.1' }} : {{ config('database.connections.' . config('database.default') . '.port') ?? '3306' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Laravel Version</span>
                                <span class="text-sm font-semibold text-slate-300 font-mono">v{{ app()->version() }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">PHP Version</span>
                                <span class="text-sm font-semibold text-slate-300 font-mono">{{ PHP_VERSION }}</span>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="bg-amber-500/10 border border-amber-500/20 text-amber-300 p-4 rounded-xl flex gap-3 text-xs leading-relaxed">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 shrink-0 text-amber-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <div>
                                <span class="font-semibold block mb-0.5">Safety Precaution</span>
                                This action will run <code class="bg-amber-500/20 px-1 py-0.5 rounded font-mono">php artisan migrate --seed</code>. It will execute any outstanding migrations and run database seeders. Please ensure you have a fresh backup of your database before proceeding.
                            </div>
                        </div>

                        <!-- Action Form -->
                        <form action="{{ route('db.migrate-seed.run') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            
                            <button type="submit" 
                                    class="w-full py-4 px-6 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-center rounded-xl shadow-lg shadow-teal-500/10 hover:shadow-teal-400/25 transition-all flex items-center justify-center gap-2 group active:scale-[0.99] cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:rotate-12">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.64 8.38m7.11 3.41a14.96 14.96 0 0 1-6.21-6.17m4.4-4.41a14.96 14.96 0 0 1-6.21 6.17m6.21-6.17a14.96 14.96 0 0 0-4.4 4.41M13 19.5v-3.75M9.64 8.38a14.96 14.96 0 0 0-6.21 6.17M9.64 8.38H5.25m4.39 0V3.75m0 12.03V15h-4.8" />
                                </svg>
                                Execute Migration and Seeding
                            </button>
                        </form>

                        <!-- Terminal Output (Visible when flashed/returned output) -->
                        @if(session('status') || session('error'))
                            <div class="space-y-2">
                                <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold block">Console Output</span>
                                <div class="bg-slate-950 p-5 rounded-xl border border-slate-800 font-mono text-xs overflow-x-auto shadow-inner leading-relaxed max-h-[300px]">
                                    @if(session('status') === 'success')
                                        <div class="text-emerald-400 font-bold mb-3">✓ Command completed successfully!</div>
                                        <pre class="text-slate-300 whitespace-pre-wrap">{{ session('output') }}</pre>
                                    @else
                                        <div class="text-rose-400 font-bold mb-3">❌ Command execution failed!</div>
                                        <div class="text-rose-300 font-semibold mb-2">Error: {{ session('message') }}</div>
                                        @if(session('output'))
                                            <pre class="text-slate-400 whitespace-pre-wrap mt-2 p-3 bg-rose-950/20 border border-rose-900/30 rounded">{{ session('output') }}</pre>
                                        @endif
                                        @if(session('error_details'))
                                            <pre class="text-rose-400 whitespace-pre-wrap mt-2 p-3 bg-rose-950/40 border border-rose-900/50 rounded">{{ session('error_details') }}</pre>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endif

                    </div>
                @endif

            </div>
            
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full text-center py-6 text-xs text-slate-500 border-t border-slate-900 bg-slate-950/30">
        <p>&copy; {{ date('Y') }} Rame Rotan Migration Panel. Secured via Environment Token.</p>
    </footer>

</body>
</html>
