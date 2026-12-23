<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — ICT System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8' },
                        dark: { 800: '#1e293b', 900: '#0f172a' }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- TomSelect for Searchable Dropdowns -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    @vite(['resources/css/app.css'])
</head>
<body class="h-full antialiased text-gray-900 font-sans">
    
    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden bg-gray-50">
        
        <!-- Mobile sidebar backdrop -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" @click="sidebarOpen = false"></div>
            <div class="relative flex max-w-xs w-full flex-1 flex-col bg-dark-900 border-r border-dark-800">
                <div class="flex h-16 shrink-0 items-center px-6 border-b border-dark-800">
                    <span class="text-2xl font-bold text-white">ICT<span class="text-brand-500">System</span></span>
                </div>
                <div class="flex flex-1 flex-col overflow-y-auto pt-5 pb-4">
                    <nav class="flex-1 px-3 space-y-1">
                        @include('layouts.sidebar-links')
                    </nav>
                </div>
            </div>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 z-30">
            <div class="flex flex-col flex-grow bg-dark-900 pt-5 overflow-y-auto">
                <div class="flex items-center flex-shrink-0 px-6 mb-6">
                    <span class="text-2xl font-bold text-white">ICT<span class="text-brand-500">System</span></span>
                </div>
                <div class="flex flex-col flex-1">
                    <nav class="flex-1 px-3 space-y-1">
                        @include('layouts.sidebar-links')
                    </nav>
                </div>
                <!-- Sidebar Footer User Info -->
                <div class="flex-shrink-0 p-4 border-t border-dark-800 bg-dark-800/50">
                    <div class="flex items-center gap-3 w-full px-2 py-2">
                        <div class="h-9 w-9 rounded-full bg-brand-600 flex items-center justify-center text-white font-bold shadow-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="text-left flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex flex-col flex-1 w-full md:pl-64">
            
            <!-- Top Header -->
            @include('layouts.header')

            <!-- Main Scrollable Body -->
            <main class="flex-1 overflow-y-auto">
                <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    
                    @if(session('success'))
                        <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-sm animate-fade-in">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-4 rounded-xl shadow-sm animate-fade-in">
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
@stack('scripts')
</body>
</html>
