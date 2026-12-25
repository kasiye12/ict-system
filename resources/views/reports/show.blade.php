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
            <a href="{{ route('reports.excel', $report) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">Export Excel</a>
            @if($report->status !== 'approved')
            <form method="POST" action="{{ route('reports.approve', $report) }}">@csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700">Approve</button>
            </form>
            @endif
        </div>
    </div>

    <!-- Executive management brief -->
    <section class="rounded-xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-6 shadow-sm">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-blue-700">Management brief</p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">Executive Report Summary</h3>
                <p class="mt-2 max-w-4xl text-sm leading-6 text-slate-600">{{ $executiveSummary['period_observation'] }}</p>
            </div>
            <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">{{ ucfirst($report->status) }}</span>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
            @foreach([
                ['Helpdesk tickets', $executiveSummary['tickets_total'], $executiveSummary['tickets_resolved'].' resolved'],
                ['Open tickets', $executiveSummary['tickets_open'], 'Awaiting resolution'],
                ['Maintenance', $executiveSummary['maintenance_total'], $executiveSummary['maintenance_completed'].' completed'],
                ['Field service', $executiveSummary['field_service_total'], $executiveSummary['field_service_completed'].' completed'],
                ['Activities', $executiveSummary['activities_total'], $executiveSummary['activities_completed'].' completed'],
                ['ICT expenditure', number_format($executiveSummary['expenditure_total'], 2).' ETB', 'Recorded in period'],
                ['New assets', $executiveSummary['assets_registered'], 'Registered in period'],
                ['ERP incidents', $executiveSummary['erp_incidents'], 'Recorded in period'],
            ] as [$label, $value, $detail])
                <div class="rounded-lg border border-slate-100 bg-white p-3">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                    <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $value }}</p>
                    <p class="mt-1 text-[11px] text-slate-500">{{ $detail }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-500">This summary reflects records captured in the system for the selected reporting period; it does not independently assess service quality or unrecorded work.</p>
    </section>

    <!-- KPIs -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($report->snapshot_json as $key => $m)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="text-xs font-semibold text-gray-500 uppercase">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
            <div class="text-2xl font-bold mt-1 {{ $m['value'] === null ? 'text-gray-400 text-lg' : 'text-brand-600' }}">{{ $m['value'] === null ? 'No Data' : number_format($m['value'], 2) }}</div>
        </div>
        @endforeach
    </div>

    <!-- Helpdesk ticket details with assigned technician -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h3 class="font-bold text-lg">Helpdesk Tickets ({{ $tickets->count() }})</h3>
            <p class="mt-1 text-xs text-gray-500">Ticket ownership, requester, priority, status and resolution for this reporting period.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50"><tr>
                    @foreach(['Ticket No','Reported','Requester','Department','Issue Description','Root Cause','Solution / Resolution','Assigned Technician','Priority','Status'] as $heading)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 whitespace-nowrap">{{ $heading }}</th>
                    @endforeach
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tickets as $ticket)
                    <tr>
                        <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ $ticket->ticket_no }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $ticket->reported_at?->format('Y-m-d') ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $ticket->requester?->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $ticket->department?->name ?? '—' }}</td>
                        <td class="px-4 py-3 min-w-48">{{ $ticket->description ?? '—' }}</td>
                        <td class="px-4 py-3 min-w-40">{{ $ticket->root_cause ?? '—' }}</td>
                        <td class="px-4 py-3 min-w-40">{{ $ticket->resolution ?? '—' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-3 capitalize">{{ $ticket->priority }}</td>
                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $ticket->status) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="px-4 py-8 text-center text-sm text-gray-500">No helpdesk tickets were recorded during this reporting period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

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

    <!-- Field Service Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h3 class="font-bold text-lg">Field Service Activity ({{ $fieldServiceActivities->count() }})</h3>
            <p class="mt-1 text-xs text-gray-500">Corrective and preventive field work recorded from the Field Service Activity form.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Work Order</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Asset</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Issue / Problem</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Solution / Work performed</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Technician</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Downtime</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($fieldServiceActivities as $fieldActivity)
                    <tr>
                        <td class="px-4 py-3 text-sm font-semibold">{{ $fieldActivity->wo_number }}</td>
                        <td class="px-4 py-3 text-sm">{{ $fieldActivity->asset?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm"><span class="capitalize">{{ $fieldActivity->type }}</span><p class="mt-1 text-xs text-gray-500">{{ $fieldActivity->problem }}</p></td>
                        <td class="px-4 py-3 text-sm">{{ $fieldActivity->work_performed ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm">{{ $fieldActivity->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-3 text-sm">{{ number_format($fieldActivity->downtime_minutes) }} min</td>
                        <td class="px-4 py-3 text-sm"><span class="capitalize">{{ str_replace('_', ' ', $fieldActivity->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No field service activities were recorded during this reporting period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Department Activities -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100"><h3 class="font-bold text-lg">Department Activities ({{ $activities->count() }})</h3></div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Activity</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Category</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Assignee</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Progress</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($activities as $act)
                <tr><td class="px-6 py-4 text-sm font-medium">{{ $act->title }}</td><td class="px-6 py-4 text-sm">{{ $act->category?->name ?? '—' }}</td><td class="px-6 py-4 text-sm">{{ $act->assignee->name ?? 'Unassigned' }}</td><td class="px-6 py-4 text-sm font-bold text-brand-600">{{ $act->progress_pct }}%</td></tr>
                @empty
                <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No activities logged in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
