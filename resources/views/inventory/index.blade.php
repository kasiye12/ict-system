@extends('layouts.app')

@section('title', 'Inventory')
@section('header', 'ICT Inventory & Consumables')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <form class="flex gap-2 w-full max-w-lg">
            <input name="q" value="{{ request('q') }}" placeholder="Search item code or name..." 
                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 text-sm">
            <label class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm text-gray-700 cursor-pointer hover:bg-gray-50">
                <input type="checkbox" name="low" value="1" @checked(request('low')) class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                Low Stock Only
            </label>
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition">Filter</button>
        </form>
        
        <a href="{{ route('inventory.create') }}" class="btn-primary w-auto px-6 py-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Item
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Item Code</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">On Hand</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Min Level</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit Cost</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50 transition {{ $item->isLowStock() ? 'bg-red-50/50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">{{ $item->item_code }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                            <div class="text-xs text-gray-500">{{ $item->category->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="text-lg font-bold {{ $item->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $item->qty_on_hand }}
                            </span>
                            <span class="text-xs text-gray-500 ml-1">{{ $item->unit }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">{{ $item->min_stock }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">{{ number_format($item->unit_cost, 2) }} ETB</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('inventory.show', $item) }}" class="text-brand-600 hover:text-brand-900">Manage</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No inventory items</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by adding a new item.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
