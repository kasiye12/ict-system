@extends('layouts.app')

@section('title', 'ERP Support Report')
@section('header', 'ERP Support Measurement Report')

@section('content')
<div class="space-y-6 animate-fade-in">

    <!-- Date Filter Header -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 print:hidden">
        <form method="GET" action="{{ route('erp.report') }}" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <button type="submit" class="bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-700 transition">Generate Report</button>
            
            <div class="ml-auto">
                <a href="{{ route('erp.index') }}" class="text-sm text-gray-500 hover:text-gray-800">← Back to Incidents</a>
            </div>
        </form>
    </div>

    <!-- Report Paper Layout -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden print:shadow-none print:border-none">
        
        <!-- Report Title Area -->
        <div class="text-center py-8 border-b border-gray-200">
            <!-- Logo -->
            <img src="{{ asset(\App\Models\Setting::get('company_logo', 'images/tnt-logo.jpg')) }}" alt="TNT Logo" class="h-16 mx-auto mb-4 object-contain">
            
            <h2 class="text-2xl font-bold text-gray-900 uppercase tracking-wide">FULL ERP MANAGER REPORT</h2>
            <p class="text-sm text-gray-500 mt-1">{{ \App\Models\Setting::get('company_name', 'TNT Construction & Trading PLC') }} — ICT Department</p>
            <p class="text-sm font-medium text-gray-700 mt-2">
                Period: {{ $startDate->format('d M, Y') }} to {{ $endDate->format('d M, Y') }}
            </p>
        </div>

        <!-- The Table -->
        <div class="overflow-x-auto p-4">
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800 w-12 text-center">No.</th>
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800 w-28">Date</th>
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800">Department</th>
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800 w-32">Module</th>
                        <th class="border border-gray-400 px-4 py-3 text-center text-sm font-bold text-gray-800 w-16">Qty</th>
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800">Description</th>
                        <th class="border border-gray-400 px-4 py-3 text-left text-sm font-bold text-gray-800 w-1/4">Issue / Solution</th>
                        <th class="border border-gray-400 px-4 py-3 text-center text-sm font-bold text-gray-800 w-20">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $index => $incident)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700 text-center">{{ $index + 1 }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700">{{ $incident->reported_at->format('d/m/Y') }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm font-medium text-gray-900">{{ $incident->department->name ?? 'N/A' }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm font-medium text-gray-900">{{ $incident->module }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700 text-center">{{ $incident->quantity ?? 1 }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700">{{ $incident->description }}</td>
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700">
                            @if($incident->solution)
                                <span class="text-green-700 font-medium">Solution:</span> {{ $incident->solution }}
                            @else
                                <span class="text-red-500 italic">Pending Solution</span>
                            @endif
                        </td>
                        <td class="border border-gray-400 px-4 py-3 text-sm text-gray-700 text-center">
                            {{ $incident->resolved_at ? $incident->resolved_at->format('H:i') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="border border-gray-400 px-4 py-8 text-center text-gray-500">
                            No ERP support issues found for this period.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signatures -->
        <div class="grid grid-cols-2 gap-8 p-8 mt-4 border-t border-gray-200">
            <div>
                <p class="text-sm font-bold text-gray-900 mb-12">Prepared By:</p>
                <div class="border-b border-gray-400 w-48"></div>
                <p class="text-xs text-gray-500 mt-1">ICT Officer Signature</p>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900 mb-12">Approved By:</p>
                <div class="border-b border-gray-400 w-48"></div>
                <p class="text-xs text-gray-500 mt-1">ICT Manager Signature</p>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white; }
        nav, header, .print\:hidden { display: none !important; }
        main { padding: 0 !important; max-width: 100% !important; }
        .bg-white { box-shadow: none !important; border: none !important; }
    }
</style>
@endsection
