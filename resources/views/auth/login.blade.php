<x-guest-layout>
    <div class="min-h-screen w-full flex bg-gray-50 animate-fade-in">

        {{-- ============ LEFT: BRANDING PANEL ============ --}}
        <div class="relative hidden lg:flex lg:w-1/2 xl:w-[55%] overflow-hidden
                    bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950
                    bg-[length:300%_300%] animate-gradient">

            {{-- Decorative blobs --}}
            <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-brand-500/30 blur-3xl animate-float"></div>
            <div class="absolute -bottom-32 -right-16 h-[28rem] w-[28rem] rounded-full bg-blue-400/20 blur-3xl animate-float" style="animation-delay: -3s;"></div>
            <div class="absolute top-1/3 right-1/4 h-40 w-40 rounded-full bg-cyan-300/20 blur-2xl animate-float" style="animation-delay: -1.5s;"></div>

            {{-- Grid pattern overlay --}}
            <div class="absolute inset-0 opacity-[0.08]"
                 style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 40px 40px;"></div>

            {{-- Content --}}
            <div class="relative z-10 flex flex-col justify-between p-12 xl:p-16 w-full">

                {{-- Logo --}}
                <div>
                    <x-logo size="lg" variant="light" />
                </div>

                {{-- Hero text --}}
                <div class="max-w-lg space-y-6">
                    <h1 class="text-4xl xl:text-5xl font-extrabold text-white leading-tight tracking-tight">
                        Manage your ICT<br>
                        <span class="bg-gradient-to-r from-cyan-300 via-sky-200 to-white bg-clip-text text-transparent">
                            with confidence.
                        </span>
                    </h1>
                    <p class="text-lg text-blue-100/90 leading-relaxed">
                        A centralized platform for planning, reporting, assets, inventory, maintenance
                        and procurement — everything your ICT department needs.
                    </p>

                    {{-- Feature chips --}}
                    <div class="flex flex-wrap gap-2 pt-2">
                        @foreach(['Work Plans', 'Assets', 'Inventory', 'Maintenance', 'Reports', 'Helpdesk'] as $f)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 backdrop-blur-sm
                                         px-3 py-1.5 text-xs font-medium text-white ring-1 ring-white/20">
                                <svg class="h-3 w-3 text-cyan-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 111.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd" />
                                </svg>
                                {{ $f }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Footer --}}
                <div class="text-xs text-blue-200/70">
                    © {{ date('Y') }} Construction Co. Ltd · All rights reserved
                </div>
            </div>
        </div>

        {{-- ============ RIGHT: LOGIN FORM ============ --}}
        <div class="flex w-full lg:w-1/2 xl:w-[45%] items-center justify-center px-6 py-10 sm:px-10 lg:px-12">
            <div class="w-full max-w-md animate-slide-up">

                {{-- Mobile logo --}}
                <div class="mb-10 flex justify-center lg:hidden">
                    <x-logo size="lg" />
                </div>

                {{-- Heading --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Welcome back</h2>
                    <p class="mt-2 text-sm text-gray-500">Sign in to your account to continue.</p>
                </div>

                {{-- Session status --}}
                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700 flex items-start gap-2">
                        <svg class="h-4 w-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="label-text">Email address</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username"
                                   placeholder="you@company.com"
                                   class="input-field pl-11 @error('email') input-field-error @enderror" />
                        </div>
                        @error('email')
                            <p class="error-text">
                                <svg class="h-3.5 w-3.5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="label-text mb-0">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-brand-600 hover:text-brand-700 hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" type="password" name="password"
                                   required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="input-field pl-11 pr-11 @error('password') input-field-error @enderror" />
                            <button type="button" id="toggle-password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 transition"
                                    aria-label="Toggle password visibility">
                                <svg id="eye-open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="error-text">
                                <svg class="h-3.5 w-3.5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                        <label for="remember_me" class="ml-2 text-sm text-gray-600 select-none cursor-pointer">
                            Keep me signed in
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary">
                        <span>Sign in</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>

                {{-- Footer --}}
                <p class="mt-8 text-center text-xs text-gray-400">
                    Protected by enterprise-grade security · v1.0.0
                </p>
            </div>
        </div>
    </div>

    {{-- Password toggle JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const open = document.getElementById('eye-open');
            const closed = document.getElementById('eye-closed');
            if (!btn) return;
            btn.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                open.classList.toggle('hidden', show);
                closed.classList.toggle('hidden', !show);
            });
        });
    </script>
</x-guest-layout>
