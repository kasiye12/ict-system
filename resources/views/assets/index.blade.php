@extends('layouts.app')
@section('title', 'Assets')
@section('header', 'ICT Assets Register')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <form class="flex flex-wrap gap-2 w-full max-w-3xl">
            <input name="q" value="{{ request('q') }}" placeholder="Search code, name, serial..." class="flex-1 min-w-[200px] rounded-lg border-gray-300 text-sm">
            <select name="category" class="rounded-lg border-gray-300 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category')==$cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border-gray-300 text-sm">
                <option value="">All Statuses</option>
                @foreach(['in_service','under_maintenance','damaged','disposed'] as $s)
                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
        </form>
        
        <a href="{{ route('assets.create') }}" class="btn-primary w-auto px-6 py-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Asset
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Asset</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Custodian / Site</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($assets as $a)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">{{ $a->asset_code }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $a->name }}</div>
                            <div class="text-xs text-gray-500">{{ $a->brand }} {{ $a->model }} @if($a->serial_no) · SN: {{ $a->serial_no }} @endif</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $a->category->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $a->custodian->name ?? 'Unassigned' }}</div>
                            <div class="text-xs text-gray-500">{{ $a->location->name ?? 'Store' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $colors = ['in_service'=>'bg-green-100 text-green-800','under_maintenance'=>'bg-yellow-100 text-yellow-800','damaged'=>'bg-red-100 text-red-800','disposed'=>'bg-gray-100 text-gray-800'];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$a->status] ?? 'bg-gray-100' }}">
                                {{ ucwords(str_replace('_', ' ', $a->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('assets.show', $a) }}" class="text-brand-600 hover:text-brand-900">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No assets found. Register your first TNT Construction asset above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($assets->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $assets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
