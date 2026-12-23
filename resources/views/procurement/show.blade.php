@extends('layouts.app')
@section('title', 'PO Details')
@section('header', 'Purchase Order: ' . $procurement->po_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
    
    <!-- Action Bar -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <span class="text-sm text-gray-500">Status:</span>
            <span class="font-bold text-lg text-brand-600 uppercase ml-2">{{ $procurement->status }}</span>
        </div>
        <div class="flex gap-2">
            @if($procurement->status === 'draft')
                <form method="POST" action="{{ route('procurement.approve', $procurement) }}">@csrf
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Approve PO</button>
                </form>
            @endif
            @if($procurement->status === 'approved')
                <form method="POST" action="{{ route('procurement.order', $procurement) }}">@csrf
                    <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm">Mark as Ordered</button>
                </form>
            @endif
            @if($procurement->status === 'ordered')
                <form method="POST" action="{{ route('procurement.receive', $procurement) }}" onsubmit="return confirm('Confirm you have received all goods? This will update inventory stock.')">@csrf
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm">Receive Goods</button>
                </form>
            @endif
        </div>
    </div>

    <!-- PO Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 grid grid-cols-2 gap-4">
            <div><div class="text-xs text-gray-500 uppercase">Supplier</div><div class="font-medium">{{ $procurement->supplier->name }}</div></div>
            <div><div class="text-xs text-gray-500 uppercase">Project Site</div><div class="font-medium">{{ $procurement->project->name ?? 'Head Office' }}</div></div>
            <div><div class="text-xs text-gray-500 uppercase">Requested By</div><div class="font-medium">{{ $procurement->requester->name }}</div></div>
            <div><div class="text-xs text-gray-500 uppercase">Expected Delivery</div><div class="font-medium">{{ $procurement->expected_delivery?->format('M d, Y') ?? 'TBD' }}</div></div>
        </div>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Item Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500">Type</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500">Qty</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500">Unit Price</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($procurement->items as $item)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $item->item_name }}</td>
                    <td class="px-6 py-4 text-sm capitalize">{{ $item->type }}</td>
                    <td class="px-6 py-4 text-right">{{ $item->quantity }}</td>
                    <td class="px-6 py-4 text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="px-6 py-4 text-right font-bold">{{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-right font-bold text-gray-700">Grand Total:</td>
                    <td class="px-6 py-4 text-right font-bold text-brand-600 text-lg">{{ number_format($procurement->total_amount, 2) }} ETB</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
