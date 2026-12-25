@php
    $menuGroups = [
        'Service desk' => [
            ['route'=>'dashboard','label'=>'Overview','icon'=>'M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3V10.5Z'],
            ['route'=>'tickets.index','label'=>'Helpdesk & tickets','icon'=>'M4 5h16v11H8l-4 4V5Z'],
            ['route'=>'workplans.index','label'=>'Work plans','icon'=>'M8 4h8M8 8h8M8 12h5M5 3h14v18H5z'],
            ['route'=>'field.create','label'=>'Field service activity','icon'=>'M14.7 6.3 17.7 9.3M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z'],
        ],
        'Infrastructure & assets' => [
            ['route'=>'assets.index','label'=>'ICT asset register','icon'=>'M3 5h18v12H3zM8 21h8M12 17v4'],
            ['route'=>'inventory.index','label'=>'Inventory & stock','icon'=>'m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3Zm0 9 9-4.5M12 12v9m0-9L3 7.5'],
            ['route'=>'maintenance.index','label'=>'Maintenance','icon'=>'M14 7a5 5 0 0 0-6.8 6.8L3 18l3 3 4.2-4.2A5 5 0 0 0 17 10l-3 3-3-3 3-3Z'],
            ['route'=>'procurement.index','label'=>'Procurement','icon'=>'M3 4h2l2 11h11l3-8H6M9 19h.01M17 19h.01'],
        ],
        'Technology platforms' => [
            ['route'=>'printers.index','label'=>'Printers & copiers','icon'=>'M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v7H6z'],
            ['route'=>'cctv.index','label'=>'CCTV & surveillance','icon'=>'M3 8h12v9H3zM15 11l6-3v9l-6-3M7 12h.01'],
            ['route'=>'erp.index','label'=>'ERP applications','icon'=>'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ],
        'Governance & insights' => [
            ['route'=>'reports.index','label'=>'Reports & analytics','icon'=>'M4 19V5m0 14h16M8 16v-5m4 5V7m4 9V3'],
            ['route'=>'reports.daily','label'=>'Daily ICT reports','icon'=>'M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13H3V6a2 2 0 0 1 2-2Z'],
            ['route'=>'budgets.index','label'=>'ICT budgets','icon'=>'M12 2v20m5-16H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
            ['route'=>'users.index','label'=>'Users & access','icon'=>'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1a4 4 0 0 0 0-7m4 18v-2a4 4 0 0 0-3-3.87'],
            ['route'=>'audit.index','label'=>'Audit trail','icon'=>'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01'],
            ['route'=>'master.index','label'=>'Master data','icon'=>'M4 5c0-1.1 3.6-2 8-2s8 .9 8 2-3.6 2-8 2-8-.9-8-2Zm0 0v14c0 1.1 3.6 2 8 2s8-.9 8-2V5M4 12c0 1.1 3.6 2 8 2s8-.9 8-2'],
            ['route'=>'settings.index','label'=>'System settings','icon'=>'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0-5v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64'],
        ],
    ];
    $menuPermissions = [
        'dashboard'=>'dashboard.view','tickets.index'=>'helpdesk.view','workplans.index'=>'work_plans.view','field.create'=>'maintenance.create',
        'assets.index'=>'assets.view','maintenance.index'=>'maintenance.view','inventory.index'=>'inventory.view','procurement.index'=>'procurement.view',
        'printers.index'=>'assets.view','cctv.index'=>'cctv.view','erp.index'=>'erp.view','reports.index'=>'reports.view','budgets.index'=>'budgets.view',
        'reports.daily'=>'reports.view','users.index'=>'users.view','audit.index'=>'audit.view','master.index'=>'settings.edit','settings.index'=>'settings.view',
    ];
@endphp
<div class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[.2em] text-slate-500">Navigation</div>
@foreach($menuGroups as $group => $items)
    @php
        $visibleItems = collect($items)->filter(function ($item) use ($menuPermissions) {
            $permission = $menuPermissions[$item['route']] ?? null;
            return $permission && auth()->user()?->can($permission) && \Illuminate\Support\Facades\Route::has($item['route']);
        });
    @endphp
    @if($visibleItems->isNotEmpty())
        <section class="mb-6">
            <h2 class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[.17em] text-slate-500">{{ $group }}</h2>
            <div class="space-y-1">
                @foreach($visibleItems as $item)
                    @php $active = request()->routeIs($item['route']) || (str_contains($item['route'], '.') && request()->routeIs(explode('.', $item['route'])[0].'.*')); @endphp
                    <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                       @class(['group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition-all duration-150', 'bg-blue-50 text-blue-700' => $active, 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !$active])
                       @if($active) aria-current="page" @endif>
                        <span @class(['flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition', 'bg-blue-100 text-blue-700' => $active, 'bg-slate-100 text-slate-500 group-hover:bg-slate-200 group-hover:text-slate-700' => !$active])>
                            <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $item['icon'] }}"/></svg>
                        </span>
                        <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                        @if($active)<span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>@endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endforeach
