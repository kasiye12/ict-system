<header class="sticky top-0 z-30 flex h-[76px] items-center gap-3 border-b border-slate-200/80 bg-white/90 px-4 shadow-sm shadow-slate-200/30 backdrop-blur-xl sm:px-6 lg:px-8">
    <button type="button" class="rounded-xl border border-slate-200 p-2.5 text-slate-600 hover:bg-slate-50 md:hidden" @click="sidebarOpen = true" aria-label="Open navigation">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="min-w-0 flex-1">
        <p class="text-[10px] font-bold uppercase tracking-[.2em] text-blue-600">Company ICT / Operations</p>
        <h1 class="truncate text-base font-bold tracking-tight text-slate-900 sm:text-lg">@yield('header', 'Infrastructure overview')</h1>
    </div>
    <div class="relative hidden w-full max-w-sm sm:block" x-data="globalSearch()" @click.away="open = false">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-4-4"/></svg>
        <input type="search" x-model="query" @focus="open = true" @keydown.escape="open = false" placeholder="Search tickets, assets, people..." class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-10 text-xs text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
        <span x-show="loading" class="absolute right-3 top-3 text-[10px] text-slate-400" style="display:none">Searching…</span>
        <div x-cloak x-show="open && results.length" x-transition class="absolute right-0 z-50 mt-2 max-h-80 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl">
            <template x-for="res in results" :key="res.url"><a :href="res.url" class="block rounded-lg px-3 py-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700" x-text="res.title"></a></template>
        </div>
        <div x-cloak x-show="open && query.length >= 2 && !loading && results.length === 0" class="absolute right-0 z-50 mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-500 shadow-xl">No matching records found.</div>
    </div>
    <div class="relative" x-data="notifications()" @click.away="open = false">
        <button type="button" @click="open = !open" class="relative rounded-xl border border-slate-200 p-2.5 text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700" aria-label="Notifications">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
            <span x-show="count > 0" x-cloak class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[9px] font-bold text-white ring-2 ring-white" x-text="count > 99 ? '99+' : count"></span>
        </button>
        <button type="button" @click.stop="toggleSound()" class="ml-1 rounded-xl border border-slate-200 p-2.5 text-slate-500 hover:bg-slate-50" :aria-label="soundEnabled ? 'Disable notification sound' : 'Enable notification sound'" :title="soundEnabled ? 'Notification sound enabled' : 'Enable notification sound'">
            <span x-text="soundEnabled ? '🔊' : '🔇'"></span>
        </button>
        <div x-cloak x-show="open" x-transition class="absolute right-0 z-50 mt-3 w-[min(21rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-4 py-3"><div><p class="text-sm font-bold text-slate-900">Notifications</p><p class="text-[11px] text-slate-500" x-text="count + ' unread'">0 unread</p></div><button type="button" @click="markAllAsRead()" class="text-[11px] font-semibold text-blue-600 hover:text-blue-800">Mark all read</button></div>
            <div class="max-h-80 overflow-y-auto">
                <template x-for="item in list" :key="item.id"><button type="button" @click="markAsRead(item.id, item.url || '#')" class="flex w-full items-start gap-3 border-b border-slate-100 px-4 py-3 text-left transition hover:bg-blue-50/70" :class="item.unread ? 'bg-blue-50/50' : 'bg-white'">
                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full" :class="item.type === 'ticket_assigned' ? 'bg-violet-100 text-violet-700' : (item.type === 'ticket_status' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700')">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v9a2.5 2.5 0 0 1-2.5 2.5H10l-5 4v-4.5a2.5 2.5 0 0 1-1-2z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center justify-between gap-2"><span class="text-xs font-bold text-slate-800" x-text="item.title"></span><span x-show="item.unread" class="h-2 w-2 shrink-0 rounded-full bg-blue-600"></span></span>
                        <span class="mt-1 block line-clamp-2 text-[11px] leading-4 text-slate-600" x-text="item.message"></span>
                        <span class="mt-1 block text-[10px] text-slate-400" x-text="item.time"></span>
                    </span>
                </button></template>
                <div x-show="list.length === 0" class="px-4 py-8 text-center"><div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">✓</div><p class="text-xs font-semibold text-slate-700">You're all caught up</p><p class="mt-1 text-[11px] text-slate-400">New service updates will appear here.</p></div>
            </div>
            <a href="{{ route('notifications.all') }}" class="block border-t border-slate-100 bg-slate-50 px-4 py-3 text-center text-[11px] font-bold text-blue-600 hover:bg-blue-50">View notification center</a>
        </div>
    </div>
    <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
    <div class="relative" x-data="{open:false}" @click.away="open=false">
        <button type="button" @click="open=!open" class="flex items-center gap-2 rounded-xl p-1.5 pr-2 transition hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-sm font-bold text-white shadow-md shadow-blue-500/20">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</span>
            <span class="hidden max-w-28 text-left sm:block"><span class="block truncate text-xs font-bold text-slate-800">{{ auth()->user()->name ?? 'User' }}</span><span class="block text-[10px] text-slate-400">Signed in</span></span>
            <svg class="hidden h-3.5 w-3.5 text-slate-400 sm:block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
        </button>
        <div x-cloak x-show="open" x-transition class="absolute right-0 z-50 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl">
            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">My profile</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-rose-600 hover:bg-rose-50">Sign out</button></form>
        </div>
    </div>
    <div class="pointer-events-none fixed right-4 top-20 z-[100] flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-3" aria-live="polite" aria-atomic="false">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.visible" x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-x-8" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="translate-x-8 opacity-0"
                 class="pointer-events-auto overflow-hidden rounded-2xl border border-slate-200/80 bg-white/95 shadow-2xl shadow-slate-900/15 backdrop-blur-xl">
                <div class="flex items-start gap-3 p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/25">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v9a2.5 2.5 0 0 1-2.5 2.5H10l-5 4v-4.5a2.5 2.5 0 0 1-1-2z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2"><span class="text-[10px] font-extrabold uppercase tracking-[.16em] text-blue-600">New notification</span><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span></div>
                        <p class="mt-1 text-sm font-bold text-slate-900" x-text="toast.title"></p>
                        <p class="mt-1 line-clamp-3 text-xs leading-5 text-slate-600" x-text="toast.message"></p>
                        <div class="mt-3 flex items-center justify-between gap-3"><span class="text-[10px] font-medium text-slate-400" x-text="toast.time || 'Just now'"></span><button type="button" @click="openToast(toast)" class="rounded-lg bg-blue-600 px-3 py-1.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-blue-700">View details</button></div>
                    </div>
                    <button type="button" @click="dismissToast(toast.id)" class="-mr-1 -mt-1 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Dismiss notification">✕</button>
                </div>
                <div class="h-1 bg-slate-100"><div class="h-full origin-left animate-[notificationProgress_6s_linear_forwards] bg-gradient-to-r from-blue-500 to-indigo-500"></div></div>
            </div>
        </template>
    </div>
</header>
<style>
@keyframes notificationProgress { from { transform: scaleX(1); } to { transform: scaleX(0); } }
@media (prefers-reduced-motion: reduce) { .animate-\[notificationProgress_6s_linear_forwards\] { animation: none !important; } }
</style>
<script>
function globalSearch(){return{query:'',results:[],open:false,loading:false,timer:null,init(){this.$watch('query',value=>{clearTimeout(this.timer);if(value.trim().length<2){this.results=[];return;}this.loading=true;this.timer=setTimeout(()=>fetch(`{{ route('global.search') }}?q=${encodeURIComponent(value)}`,{headers:{'Accept':'application/json'}}).then(r=>r.ok?r.json():[]).then(data=>{this.results=Array.isArray(data)?data:[];this.open=true;}).catch(()=>{this.results=[];}).finally(()=>this.loading=false),300);});}}}
function notifications(){return{
    open:false,
    count:{{ auth()->user()->unreadNotifications()->count() }},
    list:[],
    toasts:[],
    soundEnabled:localStorage.getItem('ictops_notification_sound')==='on',
    knownIds:null,
    audioContext:null,
    interval:null,
    init(){this.fetchNotifications();this.interval=setInterval(()=>this.fetchNotifications(),5000);window.addEventListener('beforeunload',()=>clearInterval(this.interval));},
    toggleSound(){
        this.soundEnabled=!this.soundEnabled;
        localStorage.setItem('ictops_notification_sound',this.soundEnabled?'on':'off');
        if(this.soundEnabled){
            const AudioCtx=window.AudioContext||window.webkitAudioContext;
            if(AudioCtx){this.audioContext=this.audioContext||new AudioCtx();this.audioContext.resume().then(()=>this.playSound());}
        }
    },
    playSound(){
        if(!this.soundEnabled)return;
        const AudioCtx=window.AudioContext||window.webkitAudioContext;
        if(!AudioCtx)return;
        this.audioContext=this.audioContext||new AudioCtx();
        if(this.audioContext.state==='suspended')return;
        const now=this.audioContext.currentTime;
        [880,1174].forEach((frequency,index)=>{
            const oscillator=this.audioContext.createOscillator();
            const gain=this.audioContext.createGain();
            oscillator.type='sine';oscillator.frequency.setValueAtTime(frequency,now+index*0.12);
            gain.gain.setValueAtTime(0.0001,now+index*0.12);
            gain.gain.exponentialRampToValueAtTime(0.12,now+index*0.12+0.025);
            gain.gain.exponentialRampToValueAtTime(0.0001,now+index*0.12+0.24);
            oscillator.connect(gain);gain.connect(this.audioContext.destination);
            oscillator.start(now+index*0.12);oscillator.stop(now+index*0.12+0.26);
        });
    },
    showToast(item){
        const id=String(item.id);
        if(this.toasts.some(toast=>toast.id===id))return;
        const toast={id,title:item.title||'System notification',message:item.message||'You have a new update.',url:item.url||'#',time:item.time||'Just now',visible:true};
        this.toasts.unshift(toast);this.toasts=this.toasts.slice(0,4);
        setTimeout(()=>this.dismissToast(id),6000);
    },
    dismissToast(id){const toast=this.toasts.find(item=>item.id===String(id));if(toast)toast.visible=false;setTimeout(()=>{this.toasts=this.toasts.filter(item=>item.visible);},250);},
    openToast(toast){this.markAsRead(toast.id,toast.url);this.dismissToast(toast.id);},
    fetchNotifications(){
        fetch("{{ route('notifications.index') }}",{headers:{'Accept':'application/json'}})
        .then(r=>r.ok?r.json():null).then(data=>{
            if(!data)return;
            const incoming=data.notifications??[];
            const ids=incoming.map(item=>String(item.id));
            if(this.knownIds!==null){
                const fresh=incoming.filter(item=>!this.knownIds.includes(String(item.id)));
                if(fresh.length){this.playSound();fresh.slice().reverse().forEach(item=>this.showToast(item));}
            }
            this.knownIds=ids;
            this.count=data.count??0;this.list=incoming;
        }).catch(()=>{});
    },
    markAsRead(id,url){fetch(`/notifications/${id}/read`,{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}}).finally(()=>{this.fetchNotifications();if(url&&url!=='#')window.location.href=url;});},
    markAllAsRead(){fetch("{{ route('notifications.markAll') }}",{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}}).finally(()=>this.fetchNotifications());}
}}
</script>
