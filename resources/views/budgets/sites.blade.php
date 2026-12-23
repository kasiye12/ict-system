@extends('layouts.app')
@section('title', 'Site Cost Allocation')
@section('header', 'ICT Cost Allocation by Project Site')

@section('content')
<div class="space-y-6 animate-fade-in max-w-4xl mx-auto">
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Spending by Site ({{ $year }})</h3>
                <p class="text-sm text-gray-500">Total ICT Expenditures grouped by construction project.</p>
            </div>
            <a href="{{ route('budgets.index') }}" class="text-sm text-brand-600 hover:underline">← Back to Budgets</a>
        </div>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Project Site</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Total Spent (ETB)</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">% of Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($projects as $proj)
                    @php 
                        $spent = $proj->expenditures_sum_amount ?? 0;
                        $pct = ($totalSpent + $unallocated) > 0 ? round(($spent / ($totalSpent + $unallocated)) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $proj->name }}
                            <div class="text-xs text-gray-400 font-normal">{{ $proj->site_location }}</div>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-900">{{ number_format($spent, 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center gap-2">
                                <span class="text-sm font-medium">{{ $pct }}%</span>
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-brand-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                
                <!-- Unallocated / Head Office -->
                <tr class="bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-700">
                        Head Office / General Operations
                        <div class="text-xs text-gray-400 font-normal">Not tied to a specific site</div>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-gray-700">{{ number_format($unallocated, 2) }}</td>
                    <td class="px-6 py-4 text-center">
                        @php $unallocPct = ($totalSpent + $unallocated) > 0 ? round(($unallocated / ($totalSpent + $unallocated)) * 100, 1) : 0; @endphp
                        <span class="text-sm font-medium text-gray-600">{{ $unallocPct }}%</span>
                    </td>
                </tr>
            </tbody>
            <tfoot class="bg-gray-100 font-bold border-t-2 border-gray-300">
                <tr>
                    <td class="px-6 py-4 text-gray-900">Total ICT Spending</td>
                    <td class="px-6 py-4 text-right text-brand-700 text-lg">{{ number_format($totalSpent + $unallocated, 2) }} ETB</td>
                    <td class="px-6 py-4 text-center">100%</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
