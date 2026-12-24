@extends('layouts.app')
@section('title', 'Infrastructure Overview')
@section('header', 'ICT Infrastructure Overview')

@section('content')
<div class="space-y-6">
    <section class="relative isolate overflow-hidden rounded-[26px] bg-[#101f3d] px-6 py-7 text-white shadow-xl shadow-slate-900/10 sm:px-8 lg:px-10">
        <div class="absolute -right-16 -top-28 h-80 w-80 rounded-full border border-blue-300/10"></div>
        <div class="absolute -right-4 -top-16 h-56 w-56 rounded-full border border-blue-300/10"></div>
        <div class="absolute -bottom-24 right-1/3 h-64 w-64 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[.18em] text-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> ICT operations workspace</div>
                <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Technology that keeps every site moving.</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">A consolidated view of company ICT assets, service requests, maintenance and operational performance.</p>
            </div>
            <div class="shrink-0 rounded-2xl border border-white/10 bg-white/[.06] px-4 py-3 backdrop-blur">
                <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-slate-400">Reporting period</p>
                <p class="mt-1 text-sm font-bold text-white">{{ $periodStart->format('d M Y') }} — {{ $periodEnd->format('d M Y') }}</p>
                <p class="mt-1 text-[11px] text-slate-300">{{ $isIctWide ? 'Company-wide ICT view' : 'Department view: '.$departmentName }}</p>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Dashboard overview</h3>
            <p class="mt-1 text-xs text-slate-500">{{ $isIctWide ? 'All departments and company ICT operations' : 'Only assets, tickets and operational indicators for your department' }}</p>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
            <label for="period" class="text-xs font-semibold text-slate-600">View:</label>
            <select id="period" name="period" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-sm font-semibold text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                <option value="daily" @selected($period === 'daily')>Daily</option>
                <option value="weekly" @selected($period === 'weekly')>Weekly</option>
                <option value="monthly" @selected($period === 'monthly')>Monthly</option>
                <option value="yearly" @selected($period === 'yearly')>Yearly</option>
            </select>
        </form>
    </section>

    @php $outsourcing = $kpis['outsourced_maintenance_cost'] ?? []; @endphp
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div><h3 class="text-sm font-bold text-slate-900">Outsourced maintenance & cost control</h3>
                <p class="mt-1 text-xs text-slate-500">{{ $outsourcing['records'] ?? 0 }} requests in the selected reporting period</p></div>
            <a href="{{ route('outsourced-maintenance.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Manage outsourced services →</a>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach([['Approved',$outsourcing['approved'] ?? 0],['Actual cost',$outsourcing['value'] ?? 0],['Paid',$outsourcing['paid'] ?? 0],['Outstanding',$outsourcing['outstanding'] ?? 0]] as [$label,$amount])
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 text-lg font-bold text-slate-900">{{ number_format((float)$amount,2) }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @php
            $metrics = [
                ['label'=>'Registered ICT assets','value'=>number_format($totalAssets ?? 0),'note'=>'Assets in the register','icon'=>'▣','tone'=>'blue'],
                ['label'=>'Active service tickets','value'=>number_format($openTickets ?? 0),'note'=>'Open, assigned or in progress','icon'=>'◷','tone'=>'emerald'],
                ['label'=>'Low stock alerts','value'=>$lowStockCount === null ? '—' : number_format($lowStockCount),'note'=>$lowStockCount === null ? 'Centrally managed by ICT' : 'Items at or below minimum','icon'=>'△','tone'=>'amber'],
                ['label'=>'Average resolution','value'=>number_format($kpis["avg_resolution_time"]["value"] ?? 0,0).' min','note'=>'Average ticket resolution time','icon'=>'◴','tone'=>'violet'],
                ['label'=>'Service satisfaction','value'=>number_format($avgRating ?? 0,1).' / 5','note'=>'Average helpdesk rating','icon'=>'☆','tone'=>'rose'],
            ];
        @endphp
        @foreach($metrics as $metric)
            <article class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-200/60">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0"><p class="text-xs font-semibold text-slate-500">{{ $metric['label'] }}</p><p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">{{ $metric['value'] }}</p></div>
                    <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-lg font-bold', 'bg-blue-50 text-blue-600'=>$metric['tone']==='blue','bg-emerald-50 text-emerald-600'=>$metric['tone']==='emerald','bg-amber-50 text-amber-600'=>$metric['tone']==='amber','bg-violet-50 text-violet-600'=>$metric['tone']==='violet','bg-rose-50 text-rose-600'=>$metric['tone']==='rose'])>{{ $metric['icon'] }}</span>
                </div>
                <p class="mt-3 border-t border-slate-100 pt-3 text-[10px] text-slate-400">{{ $metric['note'] }}</p>
            </article>
        @endforeach
    </section>

    @php
        $quickLinks = [
            ['permission'=>'helpdesk.create','route'=>'tickets.create','label'=>'Create service ticket','desc'=>'Report an ICT issue','icon'=>'＋'],
            ['permission'=>'assets.create','route'=>'assets.create','label'=>'Register an asset','desc'=>'Add a company device','icon'=>'▣'],
            ['permission'=>'maintenance.view','route'=>'maintenance.index','label'=>'Maintenance plan','desc'=>'Review maintenance work','icon'=>'⚙'],
            ['permission'=>'reports.view','route'=>'reports.index','label'=>'Open report center','desc'=>'Explore ICT performance','icon'=>'▤'],
        ];
        $visibleQuickLinks = collect($quickLinks)->filter(fn($link) => auth()->user()?->can($link['permission']) && \Illuminate\Support\Facades\Route::has($link['route']));
    @endphp
    @if($visibleQuickLinks->isNotEmpty())
    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($visibleQuickLinks as $link)
            <a href="{{ route($link['route']) }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm transition hover:border-blue-200 hover:bg-blue-50/40 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">{{ $link['icon'] }}</span>
                <span class="min-w-0 flex-1"><span class="block truncate text-xs font-bold text-slate-800">{{ $link['label'] }}</span><span class="mt-1 block truncate text-[10px] text-slate-400">{{ $link['desc'] }}</span></span>
                <span class="text-slate-300">→</span>
            </a>
        @endforeach
    </section>
    @endif

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-5">
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm xl:col-span-3">
            <div class="mb-5 flex flex-wrap items-start justify-between gap-3"><div><h3 class="text-sm font-extrabold text-slate-900">Service desk performance</h3><p class="mt-1 text-[11px] text-slate-400">Tickets received and resolved for the selected period</p></div><span class="rounded-lg bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">{{ strtoupper($period) }}</span></div>
            <div id="trendChart" class="min-h-[270px]"></div>
        </article>
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm xl:col-span-2">
            <div class="mb-3"><h3 class="text-sm font-extrabold text-slate-900">Asset lifecycle status</h3><p class="mt-1 text-[11px] text-slate-400">Current status of registered ICT assets</p></div>
            <div id="assetChart" class="min-h-[270px]"></div>
        </article>
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between"><div><h3 class="text-sm font-extrabold text-slate-900">Ticket workload</h3><p class="mt-1 text-[11px] text-slate-400">Distribution by current ticket status</p></div><span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-500">HELPDESK</span></div>
            <div id="ticketChart" class="min-h-[260px]"></div>
        </article>
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="mb-4"><h3 class="text-sm font-extrabold text-slate-900">Infrastructure by location</h3><p class="mt-1 text-[11px] text-slate-400">Top sites by registered asset count</p></div>
            @if(collect($siteLabels ?? [])->isNotEmpty())
                <div class="space-y-4">
                    @php $maxSiteAssets = max(1, (int) collect($siteData ?? [])->max()); @endphp
                    @foreach($siteLabels as $index => $site)
                        @php $count = (int) ($siteData[$index] ?? 0); $width = max(3, (int) round(($count / $maxSiteAssets) * 100)); @endphp
                        <div><div class="mb-1.5 flex items-center justify-between gap-3"><span class="truncate text-xs font-semibold text-slate-700">{{ $site }}</span><span class="text-xs font-bold tabular-nums text-slate-900">{{ number_format($count) }}</span></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500" style="width: {{ $width }}%"></div></div></div>
                    @endforeach
                </div>
            @else
                <div class="flex min-h-[220px] flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 text-center"><span class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl text-slate-400 shadow-sm">⌖</span><p class="text-xs font-semibold text-slate-600">No location data available</p><p class="mt-1 max-w-xs text-[11px] leading-5 text-slate-400">Add locations and assign assets to see infrastructure distribution across company sites.</p></div>
            @endif
        </article>
    </section>
    <p class="text-center text-[10px] text-slate-400">Dashboard figures are based on records currently available to the system.</p>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;
    const common = {fontFamily:'Inter, sans-serif', foreColor:'#94a3b8'};
    const trend = document.querySelector('#trendChart');
    if (trend) new ApexCharts(trend, {
        series:[{name:'Received',data:@json($trendReceived ?? [])},{name:'Resolved',data:@json($trendResolved ?? [])}],
        chart:{type:'area',height:270,toolbar:{show:false},zoom:{enabled:false},fontFamily:common.fontFamily},
        colors:['#3b82f6','#10b981'],dataLabels:{enabled:false},stroke:{curve:'smooth',width:2.5},
        fill:{type:'gradient',gradient:{shadeIntensity:1,opacityFrom:.22,opacityTo:.02,stops:[0,90,100]}},
        grid:{borderColor:'#eef2f7',strokeDashArray:4},xaxis:{categories:@json($trendMonths ?? []),axisBorder:{show:false},axisTicks:{show:false}},
        yaxis:{min:0,forceNiceScale:true},legend:{position:'top',horizontalAlign:'right',fontSize:'11px'},tooltip:{shared:true,intersect:false}
    }).render();
    const asset = document.querySelector('#assetChart');
    if (asset) new ApexCharts(asset, {
        series:@json(array_values($chartAssetStatus ?? [])),labels:@json(array_keys($chartAssetStatus ?? [])),
        chart:{type:'donut',height:270,fontFamily:common.fontFamily},colors:['#10b981','#f59e0b','#ef4444','#94a3b8'],
        dataLabels:{enabled:false},stroke:{width:3,colors:['#fff']},legend:{position:'bottom',fontSize:'11px',markers:{radius:8}},
        plotOptions:{pie:{donut:{size:'72%',labels:{show:true,total:{show:true,label:'Total assets',fontSize:'11px',color:'#94a3b8',formatter:function(w){return w.globals.seriesTotals.reduce((a,b)=>a+b,0)}}}}}},
        responsive:[{breakpoint:480,options:{chart:{height:250},legend:{fontSize:'10px'}}}]
    }).render();
    const ticket = document.querySelector('#ticketChart');
    if (ticket) new ApexCharts(ticket, {
        series:[{name:'Tickets',data:@json(array_values($chartTicketStatus ?? []))}],
        chart:{type:'bar',height:260,toolbar:{show:false},fontFamily:common.fontFamily},colors:['#4f75e8'],
        plotOptions:{bar:{borderRadius:6,columnWidth:'42%',distributed:true}},dataLabels:{enabled:false},
        xaxis:{categories:@json(array_keys($chartTicketStatus ?? [])),axisBorder:{show:false},axisTicks:{show:false}},
        yaxis:{min:0,forceNiceScale:true},grid:{borderColor:'#eef2f7',strokeDashArray:4},legend:{show:false}
    }).render();
});
</script>
@endpush
