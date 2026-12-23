@extends('layouts.app')
@section('title', 'Log Field Repair')
@section('header', 'Log Field Repair / Maintenance')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in" x-data="fieldRepair()">
    <form method="POST" action="{{ route('field.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        <div class="p-6 sm:p-8 space-y-6">
            @if($errors->any())
                <div class="p-4 bg-red-50 text-red-700 rounded-lg text-sm">{{ $errors->first() }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Asset -->
                <div>
                    <label class="label-text">Select Asset <span class="text-red-500">*</span></label>
                    <select name="asset_id" required class="input-field">
                        <option value="">Search by name...</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->asset_code }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Department (NEW) -->
                <div>
                    <label class="label-text">Department (From Master Data)</label>
                    <select name="department_id" class="input-field">
                        <option value="">Select Department...</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Location (NEW) -->
                <div>
                    <label class="label-text">Project Site / Location (From Master Data)</label>
                    <select name="location_id" class="input-field">
                        <option value="">Select Site...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Type -->
                <div>
                    <label class="label-text">Maintenance Type <span class="text-red-500">*</span></label>
                    <select name="type" required class="input-field">
                        <option value="corrective">Corrective (Breakdown)</option>
                        <option value="preventive">Preventive (Routine)</option>
                    </select>
                </div>

                <!-- Downtime -->
                <div>
                    <label class="label-text">Downtime (Minutes)</label>
                    <input type="number" name="downtime_minutes" value="0" required class="input-field">
                </div>
            </div>

            <div>
                <label class="label-text">Problem Reported <span class="text-red-500">*</span></label>
                <textarea name="problem" rows="2" required class="input-field" placeholder="e.g. Laptop screen flickering..."></textarea>
            </div>

            <div>
                <label class="label-text">Work Performed <span class="text-red-500">*</span></label>
                <textarea name="work_performed" rows="2" required class="input-field" placeholder="e.g. Replaced damaged RAM stick..."></textarea>
            </div>

            <div class="border-t border-gray-100 pt-6 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-900">Spare Parts Used</h3>
                    <button type="button" @click="addPart()" class="text-sm font-medium text-brand-600 hover:text-brand-800">+ Add Part</button>
                </div>
                <template x-for="(part, index) in parts" :key="index">
                    <div class="grid grid-cols-12 gap-3 mb-3 items-end">
                        <div class="col-span-8">
                            <label class="text-xs text-gray-500">Part</label>
                            <select :name="`parts[${index}][inventory_item_id]`" x-model="part.item_id" required class="input-field text-sm py-2">
                                <option value="">Select Part...</option>
                                @foreach($inventory as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }} (Stock: {{ $item->qty_on_hand }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500">Qty</label>
                            <input type="number" :name="`parts[${index}][quantity]`" x-model="part.qty" min="1" required class="input-field text-sm py-2">
                        </div>
                        <div class="col-span-2 text-right">
                            <button type="button" @click="removePart(index)" class="text-red-500 text-sm py-2">Remove</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm text-white bg-brand-600 rounded-lg hover:bg-brand-700">Submit Repair</button>
        </div>
    </form>
</div>

<script>
function fieldRepair() {
    return {
        parts: [],
        addPart() { this.parts.push({ item_id: '', qty: 1 }); },
        removePart(index) { this.parts.splice(index, 1); }
    }
}
</script>
@endsection
