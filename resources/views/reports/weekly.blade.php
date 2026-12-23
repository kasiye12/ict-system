
@extends('layouts.app')

@section('title', 'Weekly Work Report')
@section('header', 'ICT Weekly Work Report')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fade-in">

    <!-- Date Picker & Actions -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-wrap justify-between items-center gap-4 print:hidden">
        <form method="GET" action="{{ route('reports.weekly') }}" class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-700">Select Week:</label>
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="rounded-md border-gray-300 shadow-sm text-sm focus:border-brand-500 focus:ring-brand-500">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition">Load Week</button>
        </form>
        
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-700 transition flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / Save PDF
            </button>
        </div>
    </div>

    <!-- Printable Report Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 sm:p-12 print:shadow-none print:border-none print:p-0">
        
        <!-- Document Header -->
        <div class="text-center border-b-2 border-gray-900 pb-6 mb-8">
            <img src="{{ asset(\App\Models\Setting::get('company_logo', 'images/tnt-logo.jpg')) }}" alt="TNT Logo" class="h-20 mx-auto mb-2">
            <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-wide">ICT Department Weekly Work Report</h1>
            <p class="text-sm font-medium text-gray-600 mt-2">{{ \App\Models\Setting::get('company_name', 'TNT Construction & Trading PLC') }} — Site ICT Operations</p>
            <div class="mt-4 inline-block bg-gray-100 px-4 py-1.5 rounded-full text-sm font-bold text-gray-800">
                Week: {{ $startDate->format('d M, Y') }} to {{ $endDate->format('d M, Y') }}
            </div>
        </div>

        <!-- 1. Executive Summary (KPIs) -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                1. Executive Summary & KPIs
            </h2>
            <div class="grid grid-cols-3 gap-4">
                <div class="border border-gray-200 rounded-lg p-4 text-center bg-gray-50">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Task Completion Rate</div>
                    <div class="text-2xl font-bold text-brand-600 mt-1">{{ $taskCompletionRate }}%</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $completedActivities->count() }} of {{ $totalTasks }} tasks</div>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 text-center bg-gray-50">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Ticket Resolution Rate</div>
                    <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $ticketResolutionRate }}%</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $resolvedTickets->count() }} of {{ $totalTickets }} tickets</div>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 text-center bg-gray-50">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Low Stock Alerts</div>
                    <div class="text-2xl font-bold text-red-600 mt-1">{{ $lowStock->count() }}</div>
                    <div class="text-xs text-gray-400 mt-1">Items below minimum</div>
                </div>
            </div>
        </div>

        <!-- 2. Technical Activities -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                2. Technical Activities & Work Plans
            </h2>
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-xs font-bold text-gray-700 uppercase">
                        <th class="p-3 border border-gray-300">Activity Description</th>
                        <th class="p-3 border border-gray-300 w-32">Category</th>
                        <th class="p-3 border border-gray-300 w-32">Status</th>
                        <th class="p-3 border border-gray-300 w-24 text-center">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td class="p-3 border border-gray-300">{{ $activity->title }}</td>
                        <td class="p-3 border border-gray-300 text-gray-600">{{ $activity->category->name }}</td>
                        <td class="p-3 border border-gray-300">
                            <span class="font-medium {{ $activity->status === 'completed' ? 'text-green-600' : 'text-orange-600' }}">
                                {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
                            </span>
                        </td>
                        <td class="p-3 border border-gray-300 text-center font-bold">{{ $activity->progress_pct }}%</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-4 border border-gray-300 text-center text-gray-500 italic">No activities recorded for this week.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 3. Asset Maintenance & Repairs -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/></svg>
                3. Asset Maintenance & Repairs
            </h2>
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-xs font-bold text-gray-700 uppercase">
                        <th class="p-3 border border-gray-300">Asset / Equipment</th>
                        <th class="p-3 border border-gray-300">Problem Reported</th>
                        <th class="p-3 border border-gray-300 w-32">Status</th>
                        <th class="p-3 border border-gray-300 w-24 text-right">Cost (ETB)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenance as $job)
                    <tr>
                        <td class="p-3 border border-gray-300 font-medium">{{ $job->asset->name }}</td>
                        <td class="p-3 border border-gray-300 text-gray-600">{{ $job->problem }}</td>
                        <td class="p-3 border border-gray-300">
                            <span class="font-medium {{ in_array($job->status, ['completed','verified']) ? 'text-green-600' : 'text-orange-600' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td class="p-3 border border-gray-300 text-right">{{ number_format($job->totalCost(), 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-4 border border-gray-300 text-center text-gray-500 italic">No maintenance requests this week.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 4. Helpdesk Support -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                4. Helpdesk Support & Incidents
            </h2>
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-xs font-bold text-gray-700 uppercase">
                        <th class="p-3 border border-gray-300 w-24">Ticket #</th>
                        <th class="p-3 border border-gray-300">Issue Description</th>
                        <th class="p-3 border border-gray-300 w-32">Requester</th>
                        <th class="p-3 border border-gray-300 w-24">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td class="p-3 border border-gray-300 font-mono text-xs">{{ $ticket->ticket_no }}</td>
                        <td class="p-3 border border-gray-300">{{ Str::limit($ticket->description, 60) }}</td>
                        <td class="p-3 border border-gray-300 text-gray-600">{{ $ticket->requester->name }}</td>
                        <td class="p-3 border border-gray-300">
                            <span class="font-medium {{ in_array($ticket->status, ['resolved','closed']) ? 'text-green-600' : 'text-orange-600' }}">
                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-4 border border-gray-300 text-center text-gray-500 italic">No helpdesk tickets this week.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        
        <!-- ERP Support -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                5. ERP System Support & Incidents
            </h2>
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-xs font-bold text-gray-700 uppercase">
                        <th class="p-3 border border-gray-300 w-32">Date</th>
                        <th class="p-3 border border-gray-300 w-32">Module</th>
                        <th class="p-3 border border-gray-300">Issue Description</th>
                        <th class="p-3 border border-gray-300 w-48">Solution / Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($erpIncidents as $incident)
                    <tr>
                        <td class="p-3 border border-gray-300 text-gray-700">{{ $incident->reported_at->format('d M, Y') }}</td>
                        <td class="p-3 border border-gray-300 font-medium text-gray-900">{{ $incident->module }}</td>
                        <td class="p-3 border border-gray-300 text-gray-600">{{ $incident->description }}</td>
                        <td class="p-3 border border-gray-300">
                            <span class="font-medium {{ in_array($incident->status, ['resolved','closed']) ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $incident->solution ? Str::limit($incident->solution, 40) : ucfirst($incident->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-4 border border-gray-300 text-center text-gray-500 italic">No ERP incidents reported this week.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Next Week Action Plan -->
        <div class="mb-12">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                5. Next Week Action Plan
            </h2>
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-xs font-bold text-gray-700 uppercase">
                        <th class="p-3 border border-gray-300">Pending / Planned Activity</th>
                        <th class="p-3 border border-gray-300 w-32">Target Date</th>
                        <th class="p-3 border border-gray-300 w-40">Assigned To</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingActivities as $pending)
                    <tr>
                        <td class="p-3 border border-gray-300">{{ $pending->title }}</td>
                        <td class="p-3 border border-gray-300">{{ $pending->deadline ? $pending->deadline->format('d M, Y') : 'TBD' }}</td>
                        <td class="p-3 border border-gray-300">{{ $pending->assignee->name ?? 'Unassigned' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-4 border border-gray-300 text-center text-gray-500 italic">No pending activities carried over.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signatures -->
        <div class="grid grid-cols-2 gap-12 mt-16 pt-8 border-t border-gray-300">
            <div>
                <p class="text-sm font-bold text-gray-900 mb-12">Prepared By (ICT Officer):</p>
                <div class="border-b border-gray-400 w-full mb-1"></div>
                <p class="text-xs text-gray-500">Signature & Date</p>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900 mb-12">Approved By (ICT Manager):</p>
                <div class="border-b border-gray-400 w-full mb-1"></div>
                <p class="text-xs text-gray-500">Signature & Date</p>
            </div>
        </div>

    </div>
</div>

<!-- Print Styles -->
<style>
    @media print {
        body { background: white; }
        nav, header, .print\:hidden { display: none !important; }
        main { padding: 0 !important; max-width: 100% !important; }
        .bg-white { box-shadow: none !important; border: none !important; }
    }
</style>
@endsection