<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f4f7fb]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ICT Infrastructure') — ICT Operations</title>
    <meta name="theme-color" content="#0b1730">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-full bg-[radial-gradient(ellipse_at_top,_#eaf1ff_0%,_#f4f7fb_42%,_#f8fafc_100%)] font-sans text-slate-800 antialiased">
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm md:hidden" @click="sidebarOpen = false" x-transition.opacity></div>

    <aside class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col border-r border-white/10 bg-[#0b1730] text-slate-200 shadow-2xl transition-transform duration-300 md:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
        <div class="flex h-[78px] items-center gap-3 border-b border-white/10 px-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-600 shadow-lg shadow-blue-900/40">
                <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z M4 7.5l8 4.5 8-4.5M12 12v9M8 5.2l8 4.6"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-lg font-extrabold tracking-tight text-white">ICT<span class="text-blue-400">OPS</span></div>
                <div class="text-[10px] font-semibold uppercase tracking-[.2em] text-slate-400">Infrastructure control</div>
            </div>
            <button class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/10 md:hidden" @click="sidebarOpen = false" aria-label="Close navigation">✕</button>
        </div>
        <div class="mx-4 mt-5 rounded-2xl border border-blue-400/20 bg-gradient-to-br from-blue-500/15 to-indigo-500/5 px-4 py-3">
            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[.18em] text-blue-300"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_10px_#34d399]"></span> Operations workspace</div>
            <p class="mt-1 text-xs leading-5 text-slate-300">Company technology, sites and service delivery</p>
        </div>
        <nav class="mt-5 flex-1 overflow-y-auto px-3 pb-5">
            @include('layouts.sidebar-links')
        </nav>
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/[0.06] p-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-sm font-bold text-white">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email ?? '' }}</p>
                </div>
                <span class="h-2 w-2 rounded-full bg-emerald-400" title="Signed in"></span>
            </div>
        </div>
    </aside>

    <div class="min-h-screen md:pl-[272px]">
        @include('layouts.header')
        <main class="min-h-[calc(100vh-76px)] px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
            <div class="mx-auto w-full max-w-[1600px]">
                @if(session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm" role="status">
                        <span class="mt-0.5 text-lg">✓</span><span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4 text-sm text-rose-800 shadow-sm" role="alert">
                        <p class="mb-2 font-semibold">Please review the following:</p>
                        <ul class="list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
        <footer class="border-t border-slate-200/80 px-6 py-4 text-center text-[11px] text-slate-400">ICT Infrastructure & Service Management <span class="mx-1">·</span> Secure company workspace</footer>
    </div>
</div>
@stack('scripts')
<script>
    // Make every native select searchable, including project, department,
    // location, employee, technician and dynamically-added Alpine selects.
    (function () {
        function enhanceSelect(select) {
            if (!(select instanceof HTMLSelectElement) || select.tomselect || select.dataset.noSearch === 'true') return;
            if (typeof window.TomSelect !== 'function') return;

            new window.TomSelect(select, {
                create: false,
                allowEmptyOption: true,
                maxOptions: 500,
                closeAfterSelect: !select.multiple,
                plugins: select.multiple ? ['remove_button', 'clear_button'] : ['clear_button'],
                placeholder: select.getAttribute('placeholder') || 'Type to search...',
                searchField: ['text'],
                render: {
                    no_results: function () { return '<div class="no-results p-3 text-sm text-slate-500">No matching options found</div>'; }
                }
            });
        }

        function enhanceAll(root) {
            if (root.matches && root.matches('select')) enhanceSelect(root);
            if (root.querySelectorAll) root.querySelectorAll('select').forEach(enhanceSelect);
        }

        function start() {
            enhanceAll(document);
            const observer = new MutationObserver(records => {
                records.forEach(record => record.addedNodes.forEach(node => {
                    if (node.nodeType === Node.ELEMENT_NODE) enhanceAll(node);
                }));
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
        else start();
    })();
</script>
</body>
</html>
