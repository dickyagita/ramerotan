<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Optimize Clear Tool</title>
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
<body class="h-full flex flex-col justify-between font-sans antialiased selection:bg-cyan-500 selection:text-slate-950">

    <main class="flex-grow flex items-center justify-center p-4 md:p-8">
        <div class="w-full max-w-3xl bg-slate-900/50 backdrop-blur-md border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Terminal Header -->
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                    <span class="ml-2 font-mono text-xs text-slate-400 font-medium">laravel-artisan-optimize-clear@console</span>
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

                        <form action="{{ route('optimize.clear.panel') }}" method="GET" class="space-y-4">
                            <div>
                                <label for="token" class="sr-only">Token Key</label>
                                <input type="password" name="token" id="token" placeholder="Enter MIGRATION_KEY..." 
                                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all font-mono text-center text-sm shadow-inner"
                                       required>
                            </div>
                            
                            @if(request()->has('token'))
                                <p class="text-xs text-rose-400 font-medium">❌ Invalid token provided. Please try again.</p>
                            @endif

                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 text-slate-950 font-semibold px-4 py-3 rounded-xl transition-all shadow-lg hover:shadow-cyan-500/10 active:scale-[0.98]">
                                Verify Token
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Main Optimize Clear Panel -->
                    <div class="space-y-6">
                        
                        <!-- Header and System Specs -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-slate-950/60 p-4 border border-slate-800/80 rounded-xl">
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Environment</span>
                                <span class="text-sm font-semibold text-slate-200">{{ ucfirst(config('app.env')) }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">App URL</span>
                                <span class="text-sm font-semibold text-cyan-400 font-mono">{{ config('app.url') }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block uppercase tracking-wider font-semibold">Laravel Version</span>
                                <span class="text-sm font-semibold text-slate-300 font-mono">v{{ app()->version() }}</span>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 p-4 rounded-xl flex gap-3 text-xs leading-relaxed">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 shrink-0 text-cyan-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                            </svg>
                            <div>
                                <span class="font-semibold block mb-0.5">Information</span>
                                Click below to execute both <code class="bg-cyan-500/20 px-1 py-0.5 rounded font-mono text-cyan-200">php artisan optimize:clear</code> and <code class="bg-cyan-500/20 px-1 py-0.5 rounded font-mono text-cyan-200">php artisan filament:optimize-clear</code>.
                            </div>
                        </div>

                        <!-- Action Form -->
                        <form action="{{ route('optimize.clear.run') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            
                            <button type="submit" 
                                    class="w-full py-4 px-6 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 text-slate-950 font-bold text-center rounded-xl shadow-lg shadow-cyan-500/10 hover:shadow-cyan-400/25 transition-all flex items-center justify-center gap-2 group active:scale-[0.99] cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:rotate-180 duration-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                Run Optimize & Filament Clear
                            </button>
                        </form>

                        <!-- Terminal Output (Visible when flashed/returned output) -->
                        @if(session('status') || session('error'))
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between text-[10px] text-slate-400 uppercase tracking-wider font-semibold">
                                    <span>Console Output</span>
                                    @if(session('command'))
                                        <span class="font-mono text-cyan-400 lowercase font-normal">{{ session('command') }}</span>
                                    @endif
                                </div>
                                <div class="bg-slate-950 p-5 rounded-xl border border-slate-800 font-mono text-xs overflow-x-auto shadow-inner leading-relaxed max-h-[300px]">
                                    @if(session('status') === 'success')
                                        <div class="text-emerald-400 font-bold mb-3">✓ Commands executed successfully!</div>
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
        <p>&copy; {{ date('Y') }} Rame Rotan Cache Optimization Panel. Secured via Environment Token.</p>
    </footer>

</body>
</html>
