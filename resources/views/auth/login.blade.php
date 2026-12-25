<x-guest-layout>
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-100 px-4 py-8 sm:px-6">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_rgba(37,99,235,.10),_transparent_42%),radial-gradient(ellipse_at_bottom_right,_rgba(79,70,229,.08),_transparent_38%)]"></div>
        <div class="relative grid w-full max-w-6xl overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_24px_80px_-28px_rgba(15,23,42,.25)] lg:min-h-[680px] lg:grid-cols-[1.02fr_.98fr]">
            <section class="relative hidden flex-col justify-between overflow-hidden bg-slate-950 p-10 text-white lg:flex xl:p-14">
                <div class="absolute inset-0 opacity-20" style="background-image:linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);background-size:36px 36px"></div>
                <div class="absolute -right-24 top-20 h-80 w-80 rounded-full bg-blue-600/30 blur-3xl"></div>
                <div class="relative z-10 flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 shadow-lg shadow-blue-950/40">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m4 7.5 8-4.5 8 4.5v9L12 21l-8-4.5v-9Zm0 0 8 4.5 8-4.5M12 12v9"/></svg>
                    </div>
                    <div><div class="text-xl font-extrabold tracking-tight">ICT<span class="text-blue-400">OPS</span></div><div class="text-[10px] font-semibold uppercase tracking-[.22em] text-slate-400">Infrastructure control</div></div>
                </div>
                <div class="relative z-10 max-w-lg py-12">
                    <p class="mb-4 text-xs font-bold uppercase tracking-[.22em] text-blue-300">One workspace. Clear operations.</p>
                    <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Your ICT operations, <span class="text-blue-300">under control.</span></h1>
                    <p class="mt-6 max-w-md text-base leading-7 text-slate-300">Manage service requests, infrastructure, assets, maintenance and reporting in one secure workspace.</p>
                    <div class="mt-9 grid grid-cols-2 gap-3 text-sm text-slate-200">
                        @foreach(['Service desk','Asset management','Work planning','Reports & analytics'] as $feature)
                            <div class="flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-3"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-500/20 text-xs text-blue-300">✓</span>{{ $feature }}</div>
                        @endforeach
                    </div>
                </div>
                <p class="relative z-10 text-xs text-slate-500">© {{ date('Y') }} ICT Operations · Secure company workspace</p>
            </section>

            <section class="flex items-center justify-center px-6 py-10 sm:px-10 lg:px-12 xl:px-16">
                <div class="w-full max-w-md">
                    <div class="mb-9 flex items-center gap-3 lg:hidden">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m4 7.5 8-4.5 8 4.5v9L12 21l-8-4.5v-9Zm0 0 8 4.5 8-4.5M12 12v9"/></svg></div>
                        <div><div class="text-lg font-extrabold text-slate-900">ICT<span class="text-blue-600">OPS</span></div><div class="text-[10px] font-semibold uppercase tracking-[.2em] text-slate-500">Infrastructure control</div></div>
                    </div>
                    <div class="mb-8">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[.18em] text-blue-600">Welcome to ICTOPS</p>
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900">Sign in to continue</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Use your company account to access your workspace.</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                            <p class="font-semibold">We couldn't sign you in.</p>
                            <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Work email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@company.com" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 @enderror">
                            @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3"><label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                                @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Forgot password?</a>@endif
                            </div>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-12 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('password') border-rose-400 @enderror">
                                <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 hover:text-slate-700" aria-label="Show password"><svg id="eye-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                            </div>
                            @error('password')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <label for="remember_me" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600"><input id="remember_me" type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">Keep me signed in</label>
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-500/20">Sign in <span aria-hidden="true">→</span></button>
                    </form>
                    <div class="mt-8 border-t border-slate-100 pt-5 text-center"><p class="text-xs text-slate-400">Authorized users only · Your session is protected</p></div>
                </div>
            </section>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const button = document.getElementById('toggle-password');
            const password = document.getElementById('password');
            if (!button || !password) return;
            button.addEventListener('click', () => {
                const show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        }, { once: true });
    </script>
</x-guest-layout>
