@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'TNT Construction ICT Dashboard')

@section('content')
<!-- ApexCharts Script -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!-- Auto-refresh logic -->
<script>
    // Refresh the page every 60 seconds to get fresh KPIs
    setTimeout(function(){
        window.location.reload(1);
    }, 60000);
</script>

<div class="space-y-6 animate-fade-in">

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 p-6 shadow-lg shadow-blue-500/30 text-white">
            <p class="text-sm font-medium text-blue-100 uppercase tracking-wider">Total ICT Assets</p>
            <p class="mt-2 text-4xl font-bold">{{ $totalAssets ?? 0 }}</p>
        </div>
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 p-6 shadow-lg shadow-emerald-500/30 text-white">
            <p class="text-sm font-medium text-emerald-100 uppercase tracking-wider">Active Tickets</p>
            <p class="mt-2 text-4xl font-bold">{{ $openTickets ?? 0 }}</p>
        </div>
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-rose-500 to-rose-700 p-6 shadow-lg shadow-rose-500/30 text-white">
            <p class="text-sm font-medium text-rose-100 uppercase tracking-wider">Low Stock Alerts</p>
            <p class="mt-2 text-4xl font-bold">{{ $lowStockCount ?? 0 }}</p>
        </div>
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 p-6 shadow-lg shadow-orange-500/30 text-white">
            <p class="text-sm font-medium text-orange-100 uppercase tracking-wider">Avg Resolution Time</p>
            <p class="mt-2 text-4xl font-bold">{{ round($kpis['avg_resolution_time']['value'] ?? 0) }} <span class="text-lg">min</span></p>
        </div>
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-yellow-400 to-orange-500 p-6 shadow-lg shadow-orange-500/30 text-white">
            <p class="text-sm font-medium text-yellow-100 uppercase tracking-wider">Avg Helpdesk Rating</p>
            <p class="mt-2 text-4xl font-bold">{{ number_format($avgRating ?? 0, 1) }} <span class="text-lg">/ 5.0</span></p>
        </div>
    </div>

    <!-- Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">6-Month Helpdesk Performance Trend</h3>
        <div id="trendChart"></div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Asset Operational Status</h3>
            <div id="assetChart"></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Helpdesk Ticket Overview</h3>
            <div id="ticketChart"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Trend Line Chart
        var trendOptions = {
            series: [
                { name: 'Tickets Received', data: @json($trendReceived) },
                { name: 'Tickets Resolved', data: @json($trendResolved) }
            ],
            chart: { type: 'line', height: 300, toolbar: { show: false }, zoom: { enabled: false } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#ef4444', '#10b981'],
            xaxis: { categories: @json($trendMonths) },
            markers: { size: 4 }
        };
        new ApexCharts(document.querySelector("#trendChart"), trendOptions).render();

        // 2. Asset Donut Chart
        var assetOptions = {
            series: @json(array_values($chartAssetStatus)),
            labels: @json(array_keys($chartAssetStatus)),
            chart: { type: 'donut', height: 320 },
            colors: ['#10b981', '#f59e0b', '#ef4444', '#6b7280'],
            legend: { position: 'bottom' },
            plotOptions: { pie: { donut: { size: '65%' } } }
        };
        new ApexCharts(document.querySelector("#assetChart"), assetOptions).render();

        // 3. Ticket Bar Chart
        var ticketOptions = {
            series: [{ name: 'Tickets', data: @json(array_values($chartTicketStatus)) }],
            chart: { type: 'bar', height: 320, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 4, horizontal: false, columnWidth: '50%' } },
            dataLabels: { enabled: false },
            xaxis: { categories: @json(array_keys($chartTicketStatus)) },
            colors: ['#3b82f6']
        };
        new ApexCharts(document.querySelector("#ticketChart"), ticketOptions).render();
    });
</script>
@endsection
