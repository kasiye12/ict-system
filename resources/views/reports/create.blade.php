@extends('layouts.app')

@section('title', 'Generate Report')
@section('header', 'Generate New Report')

@section('content')
<div class="max-w-2xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('reports.generate') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-6">
            <div>
                <label class="label-text">Report Type <span class="text-red-500">*</span></label>
                <select name="type" required class="input-field">
                    <option value="weekly">Weekly Report</option>
                    <option value="monthly">Monthly Report</option>
                    <option value="quarterly">Quarterly Report</option>
                    <option value="yearly">Yearly Report</option>
                </select>
                <p class="mt-2 text-xs text-gray-500">The system will calculate KPIs, activities, maintenance, and inventory data based on the selected dates.</p>
            </div>

            <div x-data="{ open: false, search: '', selectedId: '', options: @js($technicians->map(fn($u) => ['id' => $u->id, 'label' => $u->name . ' — ' . $u->email])->values()) }" class="relative">
                <label class="label-text">Technician / Assigned ICT Staff</label>
                <input type="hidden" name="technician_id" :value="selectedId">
                <div class="relative">
                    <input type="search" x-model="search" @focus="open = true" @click="open = true" @keydown.escape="open = false"
                        placeholder="Search technician by name or email (all technicians if blank)"
                        autocomplete="off" class="input-field w-full" aria-label="Search technician">
                    <button type="button" @click="open = !open" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500" aria-label="Toggle technician list">⌄</button>
                </div>
                <div x-show="open" @click.outside="open = false" x-transition class="absolute z-30 mt-1 w-full max-h-56 overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg" style="display:none">
                    <button type="button" @click="selectedId = ''; search = ''; open = false" class="block w-full px-3 py-2 text-left text-sm hover:bg-gray-50">All technicians</button>
                    <template x-for="option in options.filter(item => item.label.toLowerCase().includes(search.toLowerCase()))" :key="option.id">
                        <button type="button" @click="selectedId = option.id; search = option.label; open = false" class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50" x-text="option.label"></button>
                    </template>
                    <p x-show="options.filter(item => item.label.toLowerCase().includes(search.toLowerCase())).length === 0" class="px-3 py-2 text-sm text-gray-500">No matching technician.</p>
                </div>
                <p class="mt-1 text-xs text-gray-500">Leave blank to include every technician. Selecting a technician filters helpdesk tickets, maintenance work orders and activities.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="label-text">Period Start <span class="text-red-500">*</span></label>
                    <input type="date" name="period_start" required class="input-field" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="label-text">Period End <span class="text-red-500">*</span></label>
                    <input type="date" name="period_end" required class="input-field" value="{{ now()->endOfMonth()->format('Y-m-d') }}">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('reports.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20">Generate Data</button>
        </div>
    </form>
</div>
@endsection
