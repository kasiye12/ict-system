@extends('layouts.app')
@section('title', 'Edit Asset')
@section('header', 'Edit Asset: ' . $asset->asset_code)

@section('content')
<div class="max-w-4xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('assets.update', $asset) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf @method('PUT')
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><label class="label-text">Asset Code</label><input name="asset_code" value="{{ old('asset_code', $asset->asset_code) }}" required class="input-field"></div>
                <div class="md:col-span-2"><label class="label-text">Name</label><input name="name" value="{{ old('name', $asset->name) }}" required class="input-field"></div>
                <div>
                    <label class="label-text">Category</label>
                    <select name="asset_category_id" required class="input-field">
                        @foreach($categories as $c)<option value="{{ $c->id }}" @selected($asset->asset_category_id==$c->id)>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="label-text">Brand</label><input name="brand" value="{{ old('brand', $asset->brand) }}" class="input-field"></div>
                <div><label class="label-text">Model</label><input name="model" value="{{ old('model', $asset->model) }}" class="input-field"></div>
                <div><label class="label-text">Serial No</label><input name="serial_no" value="{{ old('serial_no', $asset->serial_no) }}" class="input-field"></div>
                <div><label class="label-text">Purchase Date</label><input type="date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}" class="input-field"></div>
                <div><label class="label-text">Purchase Cost</label><input type="number" step="0.01" name="purchase_cost" value="{{ old('purchase_cost', $asset->purchase_cost) }}" class="input-field"></div>
                <div><label class="label-text">Warranty End</label><input type="date" name="warranty_end" value="{{ old('warranty_end', $asset->warranty_end?->format('Y-m-d')) }}" class="input-field"></div>
                <div>
                    <label class="label-text">Custodian</label>
                    <select name="custodian_id" class="input-field">
                        <option value="">Unassigned</option>
                        @foreach($users as $u)<option value="{{ $u->id }}" @selected($asset->custodian_id==$u->id)>{{ $u->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Department</label>
                    <select name="department_id" class="input-field">
                        <option value="">None</option>
                        @foreach($departments as $d)<option value="{{ $d->id }}" @selected($asset->department_id==$d->id)>{{ $d->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Location</label>
                    <select name="location_id" class="input-field">
                        <option value="">None</option>
                        @foreach($locations as $l)<option value="{{ $l->id }}" @selected($asset->location_id==$l->id)>{{ $l->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Condition</label>
                    <select name="condition" required class="input-field">
                        @foreach(['new','good','fair','poor','damaged'] as $c)<option value="{{ $c }}" @selected($asset->condition===$c)>{{ ucfirst($c) }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Status</label>
                    <select name="status" required class="input-field">
                        @foreach(['in_service','under_maintenance','damaged','disposed'] as $s)<option value="{{ $s }}" @selected($asset->status===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('assets.show', $asset) }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm text-white bg-brand-600 rounded-lg hover:bg-brand-700">Save Changes</button>
        </div>
    </form>
</div>
@endsection
