@extends('layouts.app')
@section('title', 'Report Details')
@section('header', ucfirst($report->type) . ' Report: ' . $report->report_no)

@section('content')
<div class="max-w-7xl mx-auto space-y-6 animate-fade-in">
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">TNT Construction & Trading PLC</h2>
            <p class="text-sm text-gray-500 mt-1">{{ ucfirst($report->type) }} Report | {{ $report->period_start->format('M d, Y') }} - {{ $report->period_end->format('M d, Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('reports.pdf', $report) }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">Export PDF</a>
            @if($report->status !== 'approved')
            <form method="POST" action="{{ route('reports.approve', $report) }}">@csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700">Approve</button>
            </form>
            @endif
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($report->snapshot_json as $key => $m)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
            <div class="text-2xl font-bold mt-1 {{ $m['value'] === null ? 'text-gray-400 text-lg' : 'text-brand-600' }}">{{ $m['value'] === null ? 'No Data' : number_format($m['value'], 2) }}</div>
        </div>
        @endforeach
    </div>

    <!-- Technician Performance: ten report columns -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h3 class="font-bold text-lg">Technician Performance & Workload ({{ $technicianSummary->count() }})</h3>
            <p class="text-xs text-gray-500 mt-1">{{ $report->technician?->name ? 'Filtered technician: '.$report->technician->name : 'All assigned technicians' }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gray-50"><tr>
                    @foreach(['Technician','Tickets Assigned','Tickets Resolved','Tickets Open','Work Orders','Maintenance Completed','Activities Assigned','Activities Completed','Downtime (min)','Maintenance Cost (ETB)'] as $heading)
                        <th class="px-3 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">{{ $heading }}</th>
                    @endforeach
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($technicianSummary as $row)
                    <tr>
                        <td class="px-3 py-3 font-semibold whitespace-nowrap">{{ $row->technician }}</td>
                        <td class="px-3 py-3">{{ $row->tickets_assigned }}</td><td class="px-3 py-3">{{ $row->tickets_resolved }}</td><td class="px-3 py-3">{{ $row->tickets_open }}</td>
                        <td class="px-3 py-3">{{ $row->work_orders }}</td><td class="px-3 py-3">{{ $row->maintenance_completed }}</td><td class="px-3 py-3">{{ $row->activities_assigned }}</td><td class="px-3 py-3">{{ $row->activities_completed }}</td><td class="px-3 py-3">{{ number_format($row->downtime_minutes) }}</td><td class="px-3 py-3">{{ number_format($row->maintenance_cost, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="px-4 py-6 text-center text-gray-500">No technician work was assigned during this reporting period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ERP Incidents -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100"><h3 class="font-bold text-lg">ERP Support & Incidents ({{ $erpIncidents->count() }})</h3></div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Dept</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Module</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Issue</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Solution</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($erpIncidents as $inc)
                <tr><td class="px-6 py-4 text-sm">{{ $inc->department->name ?? '-' }}</td><td class="px-6 py-4 text-sm font-medium">{{ $inc->module }}</td><td class="px-6 py-4 text-sm text-gray-600">{{ $inc->description }}</td><td class="px-6 py-4 text-sm">{{ $inc->solution ?? $inc->status }}</td></tr>
                @empty
                <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No ERP incidents.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Department Activities -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100"><h3 class="font-bold text-lg">Department Activities ({{ $activities->count() }})</h3></div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Activity</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Category</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Assignee</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Progress</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($activities as $act)
                <tr><td class="px-6 py-4 text-sm font-medium">{{ $act->title }}</td><td class="px-6 py-4 text-sm">{{ $act->category->name }}</td><td class="px-6 py-4 text-sm">{{ $act->assignee->name ?? 'Unassigned' }}</td><td class="px-6 py-4 text-sm font-bold text-brand-600">{{ $act->progress_pct }}%</td></tr>
                @empty
                <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No activities logged in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
