@extends('layouts.app')
@section('title', 'Asset Details')
@section('header', 'Asset: ' . $asset->asset_code)

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fade-in">
    
    <!-- Top Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900">{{ $asset->name }}</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $asset->status === 'disposed' ? 'bg-red-100 text-red-800' : 'bg-brand-100 text-brand-800' }}">
                    {{ ucwords(str_replace('_', ' ', $asset->status)) }}
                </span>
            </div>
            <div class="mt-1 text-sm text-gray-500 font-mono">{{ $asset->asset_code }}</div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('assets.edit', $asset) }}" class="px-4 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700">Edit Asset</a>
            <a href="{{ route('assets.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Back to List</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Specs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:col-span-2">
            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Hardware Specifications</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-6">
                <div><dt class="text-sm font-medium text-gray-500">Category</dt><dd class="mt-1 text-sm text-gray-900">{{ $asset->category->name }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Serial Number</dt><dd class="mt-1 text-sm text-gray-900 font-mono">{{ $asset->serial_no ?: 'N/A' }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Current Custodian</dt><dd class="mt-1 text-sm font-bold text-brand-600">{{ $asset->custodian->name ?? 'Unassigned (Store)' }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-500">Current Location</dt><dd class="mt-1 text-sm text-gray-900">{{ $asset->location->name ?? 'Central Store' }}</dd></div>
            </dl>
        </div>

        <!-- Transfer Form -->
        @if($asset->status !== 'disposed')
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Transfer Asset</h3>
            <form method="POST" action="{{ route('assets.transfer', $asset) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label-text">New Custodian (User)</label>
                    <select name="to_user_id" class="input-field text-sm">
                        <option value="">-- Keep Unassigned --</option>
                        @foreach(App\Models\User::orderBy('name')->get() as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">New Location</label>
                    <select name="to_location" class="input-field text-sm">
                        <option value="">-- Keep Current --</option>
                        @foreach(App\Models\Location::orderBy('name')->get() as $loc)
                            <option value="{{ $loc->name }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Transfer Date</label>
                    <input type="date" name="transfer_date" value="{{ now()->format('Y-m-d') }}" required class="input-field text-sm">
                </div>
                <div>
                    <label class="label-text">Reason</label>
                    <input name="reason" required class="input-field text-sm" placeholder="e.g. New employee assignment">
                </div>
                <button type="submit" class="btn-primary text-sm py-2">Record Transfer</button>
            </form>
        </div>
        @endif
    </div>

    <!-- COMPUTER SPECIFICATIONS (Only shows for Computers) -->
    @if(in_array($asset->category->name, ['Computers', 'Laptops', 'Desktops']) || $asset->computerSpec)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Computer Configuration</h3>
        <form method="POST" action="{{ route('assets.computer-spec', $asset) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div><label class="text-xs text-gray-600">Processor</label><input name="processor" value="{{ $asset->computerSpec->processor ?? '' }}" class="input-field text-sm" placeholder="e.g. Intel Core i7"></div>
            <div><label class="text-xs text-gray-600">RAM Size</label><input name="ram_size" value="{{ $asset->computerSpec->ram_size ?? '' }}" class="input-field text-sm" placeholder="e.g. 16GB DDR4"></div>
            <div><label class="text-xs text-gray-600">Storage</label><input name="storage_size" value="{{ $asset->computerSpec->storage_size ?? '' }}" class="input-field text-sm" placeholder="e.g. 512GB SSD"></div>
            <div><label class="text-xs text-gray-600">OS</label><input name="operating_system" value="{{ $asset->computerSpec->operating_system ?? '' }}" class="input-field text-sm" placeholder="e.g. Windows 11 Pro"></div>
            <div><label class="text-xs text-gray-600">IP Address</label><input name="ip_address" value="{{ $asset->computerSpec->ip_address ?? '' }}" class="input-field text-sm" placeholder="e.g. 192.168.1.50"></div>
            <div><label class="text-xs text-gray-600">MAC Address</label><input name="mac_address" value="{{ $asset->computerSpec->mac_address ?? '' }}" class="input-field text-sm"></div>
            <div><label class="text-xs text-gray-600">Hostname</label><input name="hostname" value="{{ $asset->computerSpec->hostname ?? '' }}" class="input-field text-sm"></div>
            <div class="flex items-end"><button class="btn-primary text-sm py-2">Save Specs</button></div>
        </form>
    </div>
    @endif

    <!-- Disposal Section -->
    @if($asset->status !== 'disposed')
    <div class="bg-red-50 rounded-xl shadow-sm border border-red-200 p-6">
        <h3 class="text-lg font-medium text-red-900 border-b border-red-200 pb-2 mb-4">Dispose / Write-off Asset</h3>
        <form method="POST" action="{{ route('assets.dispose', $asset) }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end" onsubmit="return confirm('Are you sure? This action is permanent.')">
            @csrf
            <div class="md:col-span-1"><label class="label-text text-red-800">Date</label><input type="date" name="disposal_date" value="{{ now()->format('Y-m-d') }}" required class="input-field text-sm border-red-300"></div>
            <div class="md:col-span-1"><label class="label-text text-red-800">Method</label>
                <select name="method" class="input-field text-sm border-red-300">
                    <option value="scrapped">Scrapped</option>
                    <option value="sold">Sold</option>
                    <option value="donated">Donated</option>
                    <option value="stolen">Stolen/Lost</option>
                </select>
            </div>
            <div class="md:col-span-1"><label class="label-text text-red-800">Residual Value</label><input type="number" step="0.01" name="residual_value" value="0" class="input-field text-sm border-red-300"></div>
            <div class="md:col-span-1"><label class="label-text text-red-800">Reason</label><input name="reason" required class="input-field text-sm border-red-300" placeholder="e.g. Motherboard burnt"></div>
            <div class="md:col-span-1"><button type="submit" class="w-full bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-red-700">Dispose Asset</button></div>
        </form>
    </div>
    @endif

    <!-- Transfer History -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Transfer & Assignment History</h3>
        </div>
        <ul class="divide-y divide-gray-100">
            @forelse($asset->transfers->sortByDesc('transfer_date') as $transfer)
                <li class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-medium text-gray-900">
                            Moved from <span class="text-gray-500">{{ $transfer->fromUser->name ?? 'Store' }}</span> 
                            to <span class="text-brand-600 font-bold">{{ $transfer->toUser->name ?? $transfer->to_location }}</span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">Reason: {{ $transfer->reason }}</div>
                    </div>
                    <div class="text-sm text-gray-500 whitespace-nowrap">{{ $transfer->transfer_date->format('M d, Y') }}</div>
                </li>
            @empty
                <li class="px-6 py-8 text-center text-sm text-gray-500">No transfer history for this asset.</li>
            @endforelse
        </ul>
    </div>

</div>
@endsection
