@extends('layouts.app')
@section('title', 'Preventive Maintenance')
@section('header', 'Preventive Maintenance Dashboard')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fade-in">
    <div class="flex justify-end"><a href="{{ route('outsourced-maintenance.index') }}" class="btn-primary">Outsourced Maintenance & Cost Management</a></div>
    
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-xl shadow-sm flex items-center gap-3">
        <svg class="h-6 w-6 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div>
            <h3 class="text-sm font-bold text-yellow-800">Attention Required</h3>
            <p class="text-sm text-yellow-700">You have <strong>{{ $dueAssets->count() }}</strong> assets that are due or overdue for preventive maintenance.</p>
        </div>
    </div>

    @if($dueAssets->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Asset</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Custodian / Site</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Last PM Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Overdue By</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($dueAssets as $asset)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">{{ $asset->name }}</div>
                        <div class="text-xs text-gray-500 font-mono">{{ $asset->asset_code }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="text-gray-900">{{ $asset->custodian->name ?? 'Unassigned' }}</div>
                        <div class="text-xs text-gray-500">{{ $asset->location->name ?? 'Store' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $asset->last_maintenance_date ? $asset->last_maintenance_date->format('M d, Y') : 'Never' }}
                    </td>
                    <td class="px-6 py-4">
                        @php $days = abs($asset->daysUntilMaintenance()); @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $days > 30 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $days }} days
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="document.getElementById('log-{{ $asset->id }}').classList.toggle('hidden')" class="text-brand-600 hover:text-brand-900 font-medium text-sm">Log PM</button>
                    </td>
                </tr>
                <tr id="log-{{ $asset->id }}" class="hidden bg-blue-50/50">
                    <td colspan="5" class="px-6 py-4">
                        <form method="POST" action="{{ route('maintenance.log', $asset) }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                            @csrf
                            <div><label class="text-xs text-gray-600">Date Performed</label><input type="date" name="maintenance_date" value="{{ now()->format('Y-m-d') }}" required class="input-field text-sm py-2"></div>
                            <div><label class="text-xs text-gray-600">Reset Interval (Days)</label><input type="number" name="reset_interval" value="{{ $asset->maintenance_interval_days }}" required class="input-field text-sm py-2"></div>
                            <div class="md:col-span-2"><label class="text-xs text-gray-600">Work Notes</label><input name="notes" class="input-field text-sm py-2" placeholder="e.g. Cleaned fans, replaced thermal paste"></div>
                            <div><button class="btn-primary h-[38px] text-sm">Complete PM</button></div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="h-16 w-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900">All Caught Up!</h3>
        <p class="text-gray-500 mt-2">No assets are currently due for preventive maintenance.</p>
    </div>
    @endif
</div>
@endsection
