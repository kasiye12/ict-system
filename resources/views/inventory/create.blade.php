@extends('layouts.app')

@section('title', 'New Inventory Item')
@section('header', 'Add Inventory Item')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('inventory.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="label-text">Item Code <span class="text-red-500">*</span></label>
                    <input name="item_code" value="{{ old('item_code') }}" required class="input-field" placeholder="e.g. RAM-8GB-001">
                    @error('item_code') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-text">Item Name <span class="text-red-500">*</span></label>
                    <input name="name" value="{{ old('name') }}" required class="input-field" placeholder="e.g. 8GB DDR4 RAM">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="label-text">Category <span class="text-red-500">*</span></label>
                    <select name="inventory_category_id" required class="input-field">
                        <option value="">Select Category...</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('inventory_category_id')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('inventory_category_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-text">Unit of Measure <span class="text-red-500">*</span></label>
                    <input name="unit" value="{{ old('unit', 'pcs') }}" required class="input-field" placeholder="e.g. pcs, box, roll">
                    @error('unit') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label-text">Minimum Stock Level <span class="text-red-500">*</span></label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 0) }}" required class="input-field">
                    @error('min_stock') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-text">Unit Cost (ETB) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost', '0.00') }}" required class="input-field">
                    @error('unit_cost') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="label-text">Storage Location</label>
                    <input name="storage_location" value="{{ old('storage_location') }}" class="input-field" placeholder="e.g. Store Room A, Shelf 3">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('inventory.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20">Create Item</button>
        </div>
    </form>
</div>
@endsection
