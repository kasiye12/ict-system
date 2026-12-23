<header class="sticky top-0 z-40 flex w-full bg-white/90 backdrop-blur-md border-b border-gray-200 items-center gap-x-4 px-4 sm:gap-x-6 sm:px-6 lg:px-8 h-16">
    
    <!-- Mobile Menu Button -->
    <button type="button" class="-m-2.5 p-2.5 text-gray-700 md:hidden" @click="sidebarOpen = true">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
    </button>

    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6 justify-between items-center" x-data="globalSearch()">
        
        <!-- Page Title -->
        <div class="hidden sm:block">
            <h1 class="text-lg font-semibold text-gray-900">@yield('header', 'Dashboard')</h1>
        </div>
        
        <div class="flex items-center gap-x-4 lg:gap-x-6">
            
            <!-- GLOBAL SEARCH -->
            <div class="hidden sm:block relative" @click.away="open = false">
                <div class="relative">
                    <input type="search" x-model="query" @focus="open = true" @keydown.escape="open = false"
                           placeholder="Search assets, tickets..." 
                           class="w-64 md:w-80 rounded-full border-0 bg-gray-100 py-2 pl-10 pr-4 text-sm text-gray-900 placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-brand-600 transition-all focus:bg-white">
                    <svg class="pointer-events-none absolute inset-y-0 left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <div x-show="open && results.length > 0" x-transition.opacity class="absolute mt-2 w-96 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50 max-h-96 overflow-y-auto" style="display:none;">
                    <template x-for="res in results" :key="res.url">
                        <a :href="res.url" class="flex items-center gap-3 px-4 py-3 hover:bg-brand-50 border-b border-gray-50 transition">
                            <div class="text-sm font-medium text-gray-900" x-text="res.title"></div>
                        </a>
                    </template>
                </div>
            </div>

            <!-- REAL-TIME NOTIFICATIONS -->
            <div class="relative" x-data="notifications()" @click.away="open = false">
                <audio id="notif-sound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>
                
                <button @click="open = !open" class="relative p-2 text-gray-500 hover:text-gray-700 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    
                    <!-- Red Badge -->
                    <template x-if="count > 0">
                        <span class="absolute top-1 right-1 flex h-3.5 w-3.5">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-red-500 border-2 border-white items-center justify-center text-[8px] text-white font-bold" x-text="count"></span>
                        </span>
                    </template>
                </button>
                
                <!-- Professional Notification Dropdown -->
                <div x-show="open" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 z-50 overflow-hidden" style="display:none;">
                    <!-- Dropdown Header -->
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/80 flex justify-between items-center">
                        <h4 class="text-sm font-bold text-gray-900">Notifications</h4>
                        <template x-if="count > 0">
                            <button @click="markAllAsRead()" class="text-xs font-semibold text-brand-600 hover:text-brand-800 transition">Mark all read</button>
                        </template>
                    </div>
                    
                    <!-- Notification List -->
                    <div class="max-h-80 overflow-y-auto">
                        <template x-for="notif in list" :key="notif.id">
                            <div @click="markAsRead(notif.id, notif.url)" class="cursor-pointer flex gap-3 px-4 py-4 hover:bg-brand-50/50 border-b border-gray-50 transition group relative">
                                <!-- Colored Icon based on type -->
                                <div class="flex-shrink-0 h-9 w-9 rounded-full flex items-center justify-center mt-0.5" 
                                     :class="notif.type === 'warning' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600'">
                                    <template x-if="notif.type === 'warning'">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </template>
                                    <template x-if="notif.type !== 'warning'">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </template>
                                </div>
                                
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start">
                                        <p class="text-sm font-bold text-gray-900 truncate pr-2" x-text="notif.title"></p>
                                        <span class="text-[10px] text-gray-400 whitespace-nowrap mt-0.5" x-text="notif.time"></span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2" x-text="notif.message"></p>
                                </div>
                                
                                <!-- Unread Indicator -->
                                <div class="absolute left-1 top-1/2 -translate-y-1/2 h-1.5 w-1.5 rounded-full bg-brand-500 opacity-0 group-hover:opacity-100 transition"></div>
                            </div>
                        </template>
                        
                        <!-- Empty State -->
                        <template x-if="list.length === 0">
                            <div class="px-4 py-10 text-center">
                                <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                </div>
                                <p class="text-sm font-medium text-gray-900">All caught up!</p>
                                <p class="text-xs text-gray-500 mt-1">You have no new notifications.</p>
                            </div>
                        </template>
                    </div>
                    <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 text-center">
                        <a href="{{ route('notifications.all') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">View All Notifications</a>
                    </div>
                </div>
            </div>

            <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200" aria-hidden="true"></div>

            <!-- Profile Dropdown -->
            <div class="relative group">
                <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                    <div class="h-8 w-8 rounded-full bg-brand-600 flex items-center justify-center text-white font-bold shadow-sm">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span class="hidden sm:block">{{ auth()->user()->name }}</span>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 hidden group-hover:block z-50 py-1">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Profile</a>
                    <div class="border-t border-gray-100 my-1"></div>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Real-Time Toast Container -->
<div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none"></div>

<form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>

<script>
    // Global Search
    function globalSearch() {
        return {
            query: '', results: [], open: false, loading: false, timer: null,
            init() {
                this.$watch('query', value => {
                    clearTimeout(this.timer);
                    if (value.length < 2) { this.results = []; return; }
                    this.loading = true;
                    this.timer = setTimeout(() => {
                        fetch(`{{ route('global.search') }}?q=${value}`)
                            .then(res => res.json())
                            .then(data => { this.results = data; this.open = true; this.loading = false; });
                    }, 300);
                });
            }
        }
    }

    // Real-time Notifications
    function notifications() {
        return {
            open: false,
            count: {{ auth()->user()->unreadNotifications->count() }},
            list: [],
            prevCount: {{ auth()->user()->unreadNotifications->count() }},
            
            init() {
                this.fetchNotifications();
                setInterval(() => this.fetchNotifications(), 30000);
                
                document.addEventListener("click", function() {
                    let audio = document.getElementById("notif-sound");
                    audio.play().then(() => audio.pause()).catch(e => {});
                }, { once: true });
            },
            
            fetchNotifications() {
                fetch("{{ route('notifications.index') }}")
                    .then(res => res.json())
                    .then(data => {
                        this.count = data.count;
                        this.list = data.notifications;
                        
                        if (this.count > this.prevCount) {
                            let audio = document.getElementById("notif-sound");
                            audio.volume = 0.5;
                            audio.play().catch(e => console.log("Audio blocked"));
                            
                            if (data.notifications.length > 0) {
                                let latest = data.notifications[0];
                                showToast(latest.title, latest.message, latest.url);
                            }
                        }
                        this.prevCount = this.count;
                    });
            },
            
            markAsRead(id, url) {
                fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
                }).then(() => {
                    this.fetchNotifications();
                    if (url !== '#') window.location.href = url;
                });
            },

            markAllAsRead() {
                fetch(`{{ route('notifications.markAll') }}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
                }).then(() => {
                    this.fetchNotifications();
                });
            }
        }
    }

    // Global Toast
    function showToast(title, message, url) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto bg-white border-l-4 border-brand-500 shadow-xl rounded-lg p-4 w-80 transform transition-all duration-300 translate-x-full opacity-0';
        
        toast.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-brand-100 flex items-center justify-center">
                    <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900">\${title}</p>
                    <p class="text-xs text-gray-500 mt-0.5">\${message}</p>
                    <a href="\${url}" class="text-xs font-semibold text-brand-600 hover:text-brand-800 mt-2 inline-block">View Details &rarr;</a>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
        `;
        
        container.appendChild(toast);
        setTimeout(() => toast.classList.remove('translate-x-full', 'opacity-0'), 100);
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 8000);
    }
</script>
