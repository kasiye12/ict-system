@extends('layouts.app')
@section('title', 'Register Asset')
@section('header', 'Register New ICT Asset')

@section('content')
<div class="max-w-5xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('assets.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-8">
            
            @if($errors->any())
                <div class="p-4 bg-red-50 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <!-- SECTION 1: Hardware -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">1. Hardware Identification</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="label-text">Asset Code <span class="text-red-500">*</span></label>
                        <input name="asset_code" value="{{ old('asset_code', 'TNT-' . date('Y') . '-') }}" required class="input-field" placeholder="e.g. TNT-PC-0001">
                    </div>
                    <div>
                        <label class="label-text">Asset Name <span class="text-red-500">*</span></label>
                        <input name="name" value="{{ old('name') }}" required class="input-field" placeholder="e.g. Dell Latitude 3420">
                    </div>
                    <div>
                        <label class="label-text">Category (From Master Data) <span class="text-red-500">*</span></label>
                        <select name="asset_category_id" required class="input-field">
                            <option value="">Select Category...</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('asset_category_id')==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Brand</label>
                        <input name="brand" value="{{ old('brand') }}" class="input-field" placeholder="e.g. Dell, HP, Cisco">
                    </div>
                    <div>
                        <label class="label-text">Model</label>
                        <input name="model" value="{{ old('model') }}" class="input-field" placeholder="e.g. Latitude 3420">
                    </div>
                    <div>
                        <label class="label-text">Serial Number</label>
                        <input name="serial_no" value="{{ old('serial_no') }}" class="input-field" placeholder="Manufacturer Serial">
                    </div>
                    <div class="md:col-span-3">
                        <label class="label-text">Technical Specifications</label>
                        <textarea name="specifications" rows="2" class="input-field" placeholder="e.g. Core i7, 16GB RAM, 512GB SSD...">{{ old('specifications') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Financials -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">2. Purchase & Financials</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="label-text">Purchase Date</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date') }}" class="input-field">
                    </div>
                    <div>
                        <label class="label-text">Purchase Cost (ETB)</label>
                        <input type="number" step="0.01" name="purchase_cost" value="{{ old('purchase_cost', '0.00') }}" class="input-field">
                    </div>
                    <div>
                        <label class="label-text">Supplier</label>
                        <select name="supplier_id" class="input-field">
                            <option value="">Select Supplier...</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Invoice / PO Ref</label>
                        <input name="purchase_reference" value="{{ old('purchase_reference') }}" class="input-field" placeholder="e.g. PO-2026-0001">
                    </div>
                    <div>
                        <label class="label-text">Warranty End</label>
                        <input type="date" name="warranty_end" value="{{ old('warranty_end') }}" class="input-field">
                    </div>
                    <div>
                        <label class="label-text">Installation Date</label>
                        <input type="date" name="installation_date" value="{{ old('installation_date') }}" class="input-field">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Assignment (ALL FROM MASTER DATA) -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">3. Assignment & Location (Official TNT Sites)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="label-text">Custodian (User)</label>
                        <select name="custodian_id" class="input-field">
                            <option value="">Unassigned (Store)</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" @selected(old('custodian_id')==$u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Department (From Master Data)</label>
                        <select name="department_id" class="input-field">
                            <option value="">Select Department...</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}" @selected(old('department_id')==$d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Project Site / Location (From Master Data)</label>
                        <select name="location_id" class="input-field">
                            <option value="">Select Site...</option>
                            @foreach($locations as $l)
                                <option value="{{ $l->id }}" @selected(old('location_id')==$l->id)>{{ $l->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Status -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">4. Condition & Maintenance</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="label-text">Condition <span class="text-red-500">*</span></label>
                        <select name="condition" required class="input-field">
                            @foreach(['new' => 'New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor', 'damaged' => 'Damaged'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('condition')===$val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Operational Status <span class="text-red-500">*</span></label>
                        <select name="status" required class="input-field">
                            @foreach(['in_service' => 'In Service', 'under_maintenance' => 'Under Maintenance', 'damaged' => 'Damaged', 'disposed' => 'Disposed'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('status')===$val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Last Maintenance</label>
                        <input type="date" name="last_maintenance_date" value="{{ old('last_maintenance_date') }}" class="input-field">
                    </div>
                    <div>
                        <label class="label-text">PM Interval (Days) <span class="text-red-500">*</span></label>
                        <input type="number" name="maintenance_interval_days" value="{{ old('maintenance_interval_days', 180) }}" required class="input-field">
                    </div>
                </div>
            </div>

        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('assets.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700">Register Asset</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize searchable dropdown for Project Site / Location
        new TomSelect('select[name="location_id"]', {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Type to search for a TNT project site...",
            render: {
                option: function(data, escape) {
                    return '<div>' + escape(data.text) + '</div>';
                }
            }
        });

        // Initialize searchable dropdown for Custodian (User)
        new TomSelect('select[name="custodian_id"]', {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Type to search for a user..."
        });

        // Initialize searchable dropdown for Supplier
        new TomSelect('select[name="supplier_id"]', {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Type to search for a supplier..."
        });
    });
</script>
@endpush
