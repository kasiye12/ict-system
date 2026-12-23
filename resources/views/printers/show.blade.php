@extends('layouts.app')
@section('title', 'Printer Details')
@section('header', $printer->brand . ' ' . $printer->model)

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fade-in">
    <!-- Log Transaction Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Record Consumable / Service</h3>
            <p class="text-sm text-gray-500">Automatically deducts from inventory and logs the cost.</p>
        </div>
        <form method="POST" action="{{ route('printers.transactions', $printer) }}" class="p-6 grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
            @csrf
            <div class="md:col-span-1">
                <label class="label-text">Action</label>
                <select name="type" class="input-field">
                    <option value="refill">Refill</option>
                    <option value="replace">Replace Cartridge</option>
                    <option value="service">Service</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="label-text">Consumable (from Inventory)</label>
                <select name="inventory_item_id" class="input-field">
                    <option value="">-- None (Service only) --</option>
                    @foreach($inventoryItems as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->qty_on_hand }} in stock)</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1">
                <label class="label-text">Quantity</label>
                <input type="number" name="quantity" value="1" min="1" class="input-field">
            </div>
            <div class="md:col-span-1">
                <label class="label-text">Counter Reading</label>
                <input type="number" name="counter_reading" class="input-field" placeholder="Optional">
            </div>
            <div class="md:col-span-1">
                <button type="submit" class="btn-primary h-[46px]">Log</button>
            </div>
        </form>
        @if($errors->any())
            <div class="px-6 pb-4 text-sm text-red-600">{{ $errors->first() }}</div>
        @endif
    </div>

    <!-- History -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Transaction History</h3>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Item Used</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Cost</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tech</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($printer->transactions as $txn)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $txn->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-0.5 rounded text-xs font-medium {{ $txn->type === 'refill' ? 'bg-blue-100 text-blue-800' : ($txn->type === 'replace' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($txn->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $txn->item->name ?? 'N/A' }} (x{{ $txn->quantity }})</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">{{ number_format($txn->cost ?? 0, 2) }} ETB</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $txn->technician->name ?? 'System' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No transactions recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
