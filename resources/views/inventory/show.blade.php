@extends('layouts.app')

@section('title', 'Item Details')
@section('header', 'Inventory: ' . $inventory->item_code)

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fade-in">
    
    <!-- Top Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-500">On Hand</div>
                <div class="text-2xl font-bold text-gray-900">{{ $inventory->qty_on_hand }} <span class="text-sm font-normal text-gray-500">{{ $inventory->unit }}</span></div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full {{ $inventory->isLowStock() ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }} flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-500">Min Level</div>
                <div class="text-2xl font-bold {{ $inventory->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">{{ $inventory->min_stock }}</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-500">Unit Cost</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($inventory->unit_cost, 2) }} <span class="text-sm font-normal text-gray-500">ETB</span></div>
            </div>
        </div>
    </div>

    <!-- Adjustment Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Record Stock Movement</h3>
                <p class="text-sm text-gray-500 mt-1">All movements are immutable and recorded in the ledger.</p>
            </div>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('inventory.adjust', $inventory) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                @csrf
                <div>
                    <label class="label-text">Direction</label>
                    <select name="direction" class="input-field">
                        <option value="in">Stock In (Receipt/Return)</option>
                        <option value="out">Stock Out (Issue/Loss)</option>
                    </select>
                </div>
                <div>
                    <label class="label-text">Quantity</label>
                    <input type="number" name="quantity" min="1" value="1" required class="input-field">
                </div>
                <div>
                    <label class="label-text">Reason</label>
                    <input name="reason" required class="input-field" placeholder="e.g. Issued to Tech, Purchase receipt">
                </div>
                <div>
                    <button type="submit" class="btn-primary h-[46px]">Record Movement</button>
                </div>
            </form>
            @if($errors->has('stock'))
                <div class="mt-3 text-sm text-red-600 bg-red-50 p-3 rounded-lg">{{ $errors->first('stock') }}</div>
            @endif
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Transaction Ledger</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Txn No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Qty</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Balance</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User / Reason</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $txn)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-500">{{ $txn->txn_no }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $txn->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $txn->direction === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucwords(str_replace('_', ' ', $txn->type)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold {{ $txn->direction === 'in' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $txn->direction === 'in' ? '+' : '-' }}{{ $txn->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">{{ $txn->balance_after }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $txn->user->name ?? 'System' }}</div>
                            <div class="text-xs text-gray-500">{{ $txn->reason ?? $txn->destination ?? '-' }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No transactions recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
