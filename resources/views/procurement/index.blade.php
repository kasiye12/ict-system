@extends('layouts.app')
@section('title', 'Purchase Orders')
@section('header', 'Procurement & Purchase Orders')

@section('content')
<div class="space-y-6 animate-fade-in">
    <div class="flex justify-between items-center">
        <p class="text-sm text-gray-500">Request, approve, and receive ICT equipment from suppliers.</p>
        <a href="{{ route('procurement.create') }}" class="btn-primary w-auto px-6 py-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Create PO
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">PO Number</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Supplier</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Project Site</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Total (ETB)</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($orders as $po)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono font-medium">{{ $po->po_number }}</td>
                    <td class="px-6 py-4 text-sm">{{ $po->supplier->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $po->project->name ?? 'Head Office' }}</td>
                    <td class="px-6 py-4 text-right font-bold text-gray-900">{{ number_format($po->total_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        @php
                            $colors = ['draft' => 'bg-gray-100 text-gray-800', 'approved' => 'bg-blue-100 text-blue-800', 'ordered' => 'bg-yellow-100 text-yellow-800', 'received' => 'bg-green-100 text-green-800', 'cancelled' => 'bg-red-100 text-red-800'];
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$po->status] ?? '' }}">{{ ucfirst($po->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-right"><a href="{{ route('procurement.show', $po) }}" class="text-brand-600 hover:underline">Manage</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No purchase orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
