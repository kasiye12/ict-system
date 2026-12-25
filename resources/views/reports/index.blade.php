@extends('layouts.app')
@section('title', 'Report Center')
@section('header', 'ICT Business Intelligence & Reports')

@section('content')
<div class="space-y-8 animate-fade-in max-w-6xl mx-auto">
    @can('maintenance.create')
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div><h2 class="text-sm font-semibold text-slate-900">Field Service Activity</h2><p class="mt-1 text-xs text-slate-500">Record corrective and preventive field work, then view it in generated reports.</p></div>
        <a href="{{ route('field.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Log field service activity</a>
    </div>
    @endcan
    
    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Weekly -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="h-10 w-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Weekly Work Report</h3>
                <p class="text-sm text-gray-500 mt-1">Printable A4 report for site operations.</p>
            </div>
            <a href="{{ route('reports.weekly') }}" class="mt-6 text-sm font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1">Generate Report &rarr;</a>
        </div>

        <!-- Card 2: Monthly -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="h-10 w-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Monthly Analytics</h3>
                <p class="text-sm text-gray-500 mt-1">Executive KPI snapshot and PDF export.</p>
            </div>
            <a href="{{ route('reports.create') }}" class="mt-6 text-sm font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1">Generate Report &rarr;</a>
        </div>

        <!-- Card 3: ERP Manager Report -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="h-10 w-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">ERP Manager Report</h3>
                <p class="text-sm text-gray-500 mt-1">Detailed ERP issues and solutions timeline.</p>
            </div>
            <a href="{{ route('erp.report') }}" class="mt-6 text-sm font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1">Generate Report &rarr;</a>
        </div>

        <!-- Card 4: Site Allocation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="h-10 w-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Site Cost Allocation</h3>
                <p class="text-sm text-gray-500 mt-1">ICT spending by Bole, Adama, and Head Office.</p>
            </div>
            <a href="{{ route('budgets.sites') }}" class="mt-6 text-sm font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1">View Allocation &rarr;</a>
        </div>
    </div>

    <!-- Historical Reports Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Generated Reports History</h3>
            <p class="text-sm text-gray-500">All approved and draft reports saved in the system.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Report No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Period</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Technician</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Exports</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono font-medium text-gray-900">{{ $report->report_no }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">{{ ucfirst($report->type) }}</span></td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $report->period_start->format('M d, Y') }} - {{ $report->period_end->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $report->technician->name ?? 'All technicians' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $report->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ ucfirst($report->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('reports.show', $report) }}" class="text-brand-600 hover:text-brand-900 font-medium text-sm mr-3">View</a>
                            <a href="{{ route('reports.pdf', $report) }}" class="text-red-600 hover:text-red-900 font-medium text-sm">PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No reports generated yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
