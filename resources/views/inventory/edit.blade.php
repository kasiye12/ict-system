@extends('layouts.app')
@section('title', 'Edit Item')
@section('header', 'Edit Inventory Item')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('inventory.update', $inventory) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf @method('PUT')
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="label-text">Item Code</label><input name="item_code" value="{{ old('item_code', $inventory->item_code) }}" required class="input-field"></div>
                <div><label class="label-text">Item Name</label><input name="name" value="{{ old('name', $inventory->name) }}" required class="input-field"></div>
                <div>
                    <label class="label-text">Category</label>
                    <select name="inventory_category_id" required class="input-field">
                        @foreach($categories as $c)<option value="{{ $c->id }}" @selected($inventory->inventory_category_id==$c->id)>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="label-text">Unit</label><input name="unit" value="{{ old('unit', $inventory->unit) }}" required class="input-field"></div>
                <div><label class="label-text">Min Stock</label><input type="number" name="min_stock" value="{{ old('min_stock', $inventory->min_stock) }}" required class="input-field"></div>
                <div><label class="label-text">Unit Cost</label><input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost', $inventory->unit_cost) }}" required class="input-field"></div>
                <div class="md:col-span-2"><label class="label-text">Storage Location</label><input name="storage_location" value="{{ old('storage_location', $inventory->storage_location) }}" class="input-field"></div>
            </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('inventory.show', $inventory) }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm text-white bg-brand-600 rounded-lg">Update Item</button>
        </div>
    </form>
</div>
@endsection
