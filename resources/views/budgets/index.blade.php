@extends('layouts.app')
@section('title', 'Budgets')
@section('header', 'ICT Budget & Site Allocation')

@section('content')
<div class="space-y-6 animate-fade-in">

    <div class="flex justify-between items-center">
        <form class="flex gap-2">
            <select name="year" onchange="this.form.submit()" class="rounded-lg border-gray-300 shadow-sm text-sm">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" @selected($year == $y)>Fiscal Year {{ $y }}</option>
                @endfor
            </select>
        </form>
        <a href="{{ route('budgets.sites') }}" class="btn-primary w-auto px-6 py-2">
            View Site Cost Allocation
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500">Total Allocated</div>
            <div class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalAllocated, 2) }} ETB</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500">Total Spent</div>
            <div class="text-3xl font-bold text-red-600 mt-1">{{ number_format($totalSpent, 2) }} ETB</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500">Utilization</div>
            <div class="text-3xl font-bold text-brand-600 mt-1">{{ $utilization }}%</div>
            <div class="w-full bg-gray-200 rounded-full h-2 mt-3">
                <div class="bg-brand-600 h-2 rounded-full" style="width: {{ min($utilization, 100) }}%"></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Add Budget Category</h3>
        <form method="POST" action="{{ route('budgets.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div><label class="label-text">Year</label><input type="number" name="fiscal_year" value="{{ $year }}" required class="input-field"></div>
            <div><label class="label-text">Category</label><input name="category" required class="input-field" placeholder="e.g. Equipment"></div>
            <div><label class="label-text">Allocated (ETB)</label><input type="number" step="0.01" name="allocated_amount" required class="input-field"></div>
            <div><label class="label-text">Notes</label><input name="description" class="input-field"></div>
            <div><button class="btn-primary h-[46px]">Add Budget</button></div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Allocated</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Spent</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Remaining</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($budgets as $budget)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $budget->category }}</td>
                    <td class="px-6 py-4 text-right">{{ number_format($budget->allocated_amount, 2) }}</td>
                    <td class="px-6 py-4 text-right text-red-600 font-medium">{{ number_format($budget->totalSpent(), 2) }}</td>
                    <td class="px-6 py-4 text-right text-green-600 font-medium">{{ number_format($budget->remaining(), 2) }}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="document.getElementById('expenditure-{{ $budget->id }}').classList.toggle('hidden')" class="text-brand-600 hover:text-brand-900 text-sm font-medium">Log Expense</button>
                    </td>
                </tr>
                <tr id="expenditure-{{ $budget->id }}" class="hidden bg-blue-50/50">
                    <td colspan="5" class="px-6 py-4">
                        <form method="POST" action="{{ route('budgets.expenditure', $budget) }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                            @csrf
                            <div><label class="text-xs text-gray-600">Category</label><input name="category" required value="{{ $budget->category }}" class="input-field text-sm py-2"></div>
                            <div><label class="text-xs text-gray-600">Site / Project</label>
                                <select name="project_id" class="input-field text-sm py-2">
                                    <option value="">Head Office / General</option>
                                    @foreach($projects as $proj)
                                        <option value="{{ $proj->id }}">{{ $proj->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div><label class="text-xs text-gray-600">Amount (ETB)</label><input type="number" step="0.01" name="amount" required class="input-field text-sm py-2"></div>
                            <div><label class="text-xs text-gray-600">Date</label><input type="date" name="expense_date" required value="{{ now()->format('Y-m-d') }}" class="input-field text-sm py-2"></div>
                            <div><label class="text-xs text-gray-600">Description</label><input name="description" required class="input-field text-sm py-2" placeholder="Reason"></div>
                            <div><button class="btn-primary h-[38px] text-sm">Save Expense</button></div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
